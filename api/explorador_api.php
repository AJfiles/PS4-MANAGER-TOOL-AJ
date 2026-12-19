<?php
ob_start();
register_shutdown_function(static function (): void {
    $error = error_get_last();
    if (!$error || !in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) return;
    error_log('[explorador_api] Fatal: ' . ($error['message'] ?? 'unknown'));
    while (ob_get_level() > 0) @ob_end_clean();
    if (!headers_sent()) { http_response_code(500); header('Content-Type: application/json; charset=utf-8'); }
    echo json_encode(['status'=>'error','message'=>'Error interno del Explorador FTP. Revisa el registro del servidor y vuelve a intentar.'], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
});
require_once __DIR__ . '/request_guard.php';
require_once __DIR__ . '/ftp_compat.php';
/**
 * ====================================================================
 * PS4 Manager Tools V3.0 🚀 - API: MOTOR DEL EXPLORADOR Y DESCOMPRESIÓN
 * Mantenido por AJ · Basado en proyecto original de SeBaS · RUTA: api/explorador_api.php
 * ====================================================================
 */
error_reporting(0);
ini_set('display_errors', 0);
set_time_limit(0);

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$toBytes = static function (string $value): int { $value=trim($value); if ($value==='') return 0; $unit=strtolower(substr($value,-1)); $number=(float)$value; return (int)($number*match($unit){'g'=>1073741824,'m'=>1048576,'k'=>1024,default=>1}); };
if ($action === 'upload_limits') {
    $upload=$toBytes((string)ini_get('upload_max_filesize')); $post=$toBytes((string)ini_get('post_max_size'));
    $safe=max(262144,min(8*1048576,$upload>0?$upload-262144:1572864,$post>0?$post-1048576:1572864));
    echo json_encode(['status'=>'success','chunk_size'=>$safe]); exit;
}
$host_ip = $_POST['host_ip'] ?? $_GET['host_ip'] ?? '';
$port = 2121;

if (!in_array($action, ['descargar_directo', 'download_file'], true)) header('Content-Type: application/json; charset=utf-8');

if (!$host_ip) {
    echo json_encode(['status' => 'error', 'message' => 'Falta la IP de la consola.']);
    exit;
}

// ... (resto del código igual, ya tiene tamaño)

// =======================================================
// FUNCIÓN AUXILIAR: COMANDOS FTP PUROS
// =======================================================
function enviar_comando_raw_ftp($host, $port, $comandos) {
    if(function_exists('ftp_connect')){foreach((array)$comandos as $command)if(ghm_ftp_command($host,(int)$port,(string)$command)===false)return false;return true;}
    $ch = curl_init("ftp://$host:$port/");
    $res = false;
    if ($ch) {
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_QUOTE, $comandos);
        $res = curl_exec($ch);
        curl_close($ch);
    }
    return $res;
}

function ruta_ftp_segura($path) {
    $path = str_replace('\\', '/', trim((string)$path));
    if ($path === '' || $path[0] !== '/' || str_contains($path, "\0") || preg_match('/[\r\n]/', $path)) return false;
    $parts = explode('/', $path);
    foreach ($parts as $part) if ($part === '.' || $part === '..') return false;
    return '/' . implode('/', array_filter($parts, fn($part) => $part !== ''));
}
function asegurar_directorios_ftp(string $host, int $port, string $directory): bool {
    $safe = ruta_ftp_segura($directory);
    if ($safe === false) return false;
    $current = '';
    foreach (array_filter(explode('/', $safe), static fn($part) => $part !== '') as $part) {
        $current .= '/' . $part;
        if (ghm_ftp_list($host, $port, $current, 8) !== false) continue;
        if (ghm_ftp_mkdir($host, $port, $current) !== false) continue;
        if (ghm_ftp_list($host, $port, $current, 8) === false) return false;
    }
    return true;
}
function archivo_texto_permitido($path) {
    return (bool)preg_match('/\.(ini|cfg|conf|json|xml|txt|log|csv|yml|yaml|properties)$/i', (string)$path);
}
function url_ftp_archivo($host, $port, $path) {
    return "ftp://$host:$port" . implode('/', array_map('rawurlencode', explode('/', $path)));
}

// =======================================================
// MOTOR DE BORRADO RECURSIVO (DEEP DELETE)
// =======================================================
function borrar_recursivo_ftp($host_ip, $port, $path) {
    if(function_exists('ftp_connect')){$rows=ghm_ftp_list($host_ip,(int)$port,$path,20);if($rows===false)return false;foreach($rows as $row){$child=rtrim($path,'/').'/'.$row['name'];if($row['dir']){if(!borrar_recursivo_ftp($host_ip,$port,$child))return false;}elseif(!ghm_ftp_delete($host_ip,(int)$port,$child))return false;}return ghm_ftp_rmdir($host_ip,(int)$port,$path);}
    $ch = curl_init();
    $url_path = implode('/', array_map('rawurlencode', explode('/', trim($path, '/'))));
    curl_setopt($ch, CURLOPT_URL, "ftp://$host_ip:$port/$url_path/");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "LIST");
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    $res = curl_exec($ch);
    curl_close($ch);

    if ($res) {
        $lines = explode("\n", trim($res));
        foreach ($lines as $line) {
            if (empty(trim($line))) continue;
            $parts = preg_split('/\s+/', trim($line), 9);
            if (count($parts) >= 9) {
                $name = trim($parts[8]);
                if ($name === '.' || $name === '..') continue;
                
                $is_dir = (substr($parts[0], 0, 1) === 'd');
                $item_path = rtrim($path, '/') . '/' . $name;
                
                if ($is_dir) {
                    borrar_recursivo_ftp($host_ip, $port, $item_path);
                } else {
                    enviar_comando_raw_ftp($host_ip, $port, ["DELE $item_path"]);
                }
            }
        }
    }
    enviar_comando_raw_ftp($host_ip, $port, ["RMD " . rtrim($path, '/')]);
}

// =======================================================
// ACCIÓN 1: LISTAR DIRECTORIO
// =======================================================
if ($action === 'listar_directorio') {
    $path = $_POST['path'] ?? '/';
    if (substr($path, -1) !== '/') $path .= '/';

    if(function_exists('ftp_connect')){$rows=ghm_ftp_list($host_ip,$port,$path,12);if($rows===false){echo json_encode(['status'=>'error','message'=>'No se pudo leer el directorio por FTP.']);exit;}$carpetas=[];$archivos=[];foreach($rows as $r){$item=['name'=>$r['name'],'size'=>$r['size'],'date'=>$r['date']];if($r['dir'])$carpetas[]=$item;else $archivos[]=$item;}usort($carpetas,fn($a,$b)=>strcasecmp($a['name'],$b['name']));usort($archivos,fn($a,$b)=>strcasecmp($a['name'],$b['name']));echo json_encode(['status'=>'success','current_path'=>$path,'data'=>['carpetas'=>$carpetas,'archivos'=>$archivos]]);exit;}
    $url_path = trim($path, '/');
    $partes = $url_path === '' ? [] : explode('/', $url_path);
    $partes_cod = array_map('rawurlencode', $partes);
    $final_path = implode('/', $partes_cod);
    
    $ftp_url = "ftp://$host_ip:$port/" . ($final_path !== '' ? $final_path . '/' : '');

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $ftp_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "LIST");
    curl_setopt($ch, CURLOPT_TIMEOUT, 8);
    $res = curl_exec($ch);
    curl_close($ch);

    $carpetas = [];
    $archivos = [];

    if ($res) {
        $lines = explode("\n", trim($res));
        foreach ($lines as $line) {
            if (empty(trim($line))) continue;
            $parts = preg_split('/\s+/', trim($line), 9);
            if (count($parts) >= 9) {
                $name = trim($parts[8]);
                if ($name === '.' || $name === '..') continue;

                $is_dir = (substr($parts[0], 0, 1) === 'd');
                $size = (int)$parts[4];
                $date = $parts[5] . ' ' . $parts[6] . ' ' . $parts[7];

                $item = ['name' => $name, 'size' => $size, 'date' => $date];

                if ($is_dir) $carpetas[] = $item;
                else $archivos[] = $item;
            }
        }
        usort($carpetas, function($a, $b){ return strcasecmp($a['name'], $b['name']); });
        usort($archivos, function($a, $b){ return strcasecmp($a['name'], $b['name']); });
    }

    echo json_encode([
        'status' => 'success',
        'current_path' => $path,
        'data' => ['carpetas' => $carpetas, 'archivos' => $archivos]
    ]);
    exit;
}

// =======================================================
// ACCIÓN 2: SUBIDA DE ARQUITECTURAS
// =======================================================
if ($action === 'upload_explorer_chunk') {
    $filename = $_POST['filename'] ?? '';
    $target_dir = $_POST['target_dir'] ?? '/';
    $chunk_index = (int)($_POST['chunk_index'] ?? 0);
    $is_folder_zip = ($_POST['is_folder_zip'] ?? '') === 'true';

    if (!$filename || basename(str_replace('\\','/',$filename)) !== $filename || preg_match('/[\x00-\x1F\\\\\/]/',$filename) || !isset($_FILES['file_chunk']) || $_FILES['file_chunk']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400); echo json_encode(['status' => 'error', 'message' => 'Lote incompleto, nombre de archivo inválido o fragmento rechazado por PHP.']);
        exit;
    }

    $target_dir = ruta_ftp_segura($target_dir);
    if ($target_dir === false) { http_response_code(400); echo json_encode(['status'=>'error','message'=>'La carpeta de destino no es una ruta FTP segura.']); exit; }
    $tmp_file = $_FILES['file_chunk']['tmp_name'];
    $remote_path = rtrim($target_dir, '/') . '/' . $filename;
    if ($chunk_index === 0 && !asegurar_directorios_ftp($host_ip, $port, dirname($remote_path))) {
        http_response_code(502); echo json_encode(['status'=>'error','message'=>'No se pudo crear o validar la carpeta remota antes de subir el archivo.']); exit;
    }
    
    if(function_exists('ftp_connect')){$ok=ghm_ftp_put($host_ip,$port,$remote_path,$tmp_file,$chunk_index>0,90);if(!$ok){echo json_encode(['status'=>'error','message'=>'Error al subir fragmento por FTP nativo.']);exit;}if($is_folder_zip&&$_FILES['file_chunk']['size']<(1.5*1024*1024)){enviar_comando_raw_ftp($host_ip,$port,["SITE UNZIP ".rtrim($target_dir,'/').'/'.$filename,"DELE ".rtrim($target_dir,'/').'/'.$filename]);}echo json_encode(['status'=>'success']);exit;}
    $fp = fopen($tmp_file, 'r');
    $ch = curl_init("ftp://$host_ip:$port$remote_path");

    if ($chunk_index > 0) { curl_setopt($ch, CURLOPT_FTPAPPEND, true); }
    curl_setopt($ch, CURLOPT_UPLOAD, 1);
    curl_setopt($ch, CURLOPT_INFILE, $fp);
    curl_setopt($ch, CURLOPT_INFILESIZE, filesize($tmp_file));
    curl_setopt($ch, CURLOPT_FTP_CREATE_MISSING_DIRS, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);

    $res = curl_exec($ch);
    curl_close($ch);
    fclose($fp);

    if (!$res) {
        echo json_encode(['status' => 'error', 'message' => 'Error inyección fragmento.']);
        exit;
    }

    if ($is_folder_zip && $_FILES['file_chunk']['size'] < (1.5 * 1024 * 1024)) {
        $full_zip_path = rtrim($target_dir, '/') . '/' . $filename;
        enviar_comando_raw_ftp($host_ip, $port, [
            "SITE UNZIP " . $full_zip_path,
            "DELE " . $full_zip_path
        ]);
    }

    echo json_encode(['status' => 'success']);
    exit;
}

// =======================================================
// ACCIONES SECUNDARIAS
// =======================================================
if ($action === 'crear_carpeta') {
    $target = ruta_ftp_segura($_POST['target'] ?? '');
    if ($target === false || $target === '/') { http_response_code(400); echo json_encode(['status'=>'error','message'=>'La ruta de la carpeta no es válida.']); exit; }
    $res = function_exists('ftp_connect') ? ghm_ftp_mkdir($host_ip,$port,$target) : enviar_comando_raw_ftp($host_ip, $port, ["MKD $target"]);
    $verified = function_exists('ftp_connect') && ghm_ftp_list($host_ip,$port,$target,8) !== false;
    if ($res === false && !$verified) http_response_code(502);
    echo json_encode(['status' => ($res !== false || $verified) ? 'success' : 'error','message'=>($res !== false || $verified) ? 'Carpeta creada o ya existente.' : 'La PS4 rechazó la creación de la carpeta por FTP.']);
    exit;
}

if ($action === 'crear_archivo') {
    $target = ruta_ftp_segura($_POST['target'] ?? '');
    if ($target === false || $target === '/' || basename($target) === '') { http_response_code(400); echo json_encode(['status'=>'error','message'=>'La ruta del archivo no es válida.']); exit; }
    if(function_exists('ftp_connect')){$tmp=tempnam(sys_get_temp_dir(),'ghmf');file_put_contents($tmp,'');$ok=ghm_ftp_put($host_ip,$port,$target,$tmp,false,20);@unlink($tmp);echo json_encode(['status'=>$ok?'success':'error']);exit;}
    $ch = curl_init("ftp://$host_ip:$port$target");
    curl_setopt($ch, CURLOPT_UPLOAD, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "");
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $res = curl_exec($ch);
    curl_close($ch);
    echo json_encode(['status' => $res ? 'success' : 'error']);
    exit;
}

if ($action === 'eliminar') {
    $target = $_POST['target'] ?? '';
    $is_dir = ($_POST['is_dir'] ?? '') === 'true';
    if ($is_dir) {
        borrar_recursivo_ftp($host_ip, $port, $target);
        echo json_encode(['status' => 'success']);
    } else {
        $res = function_exists('ftp_connect') ? ghm_ftp_delete($host_ip,$port,$target) : enviar_comando_raw_ftp($host_ip, $port, ["DELE $target"]);
        echo json_encode(['status' => $res !== false ? 'success' : 'error']);
    }
    exit;
}

if ($action === 'renombrar_mover') {
    $old = $_POST['old_path'] ?? '';
    $new = $_POST['new_path'] ?? '';
    $res = function_exists('ftp_connect') ? ghm_ftp_rename($host_ip,$port,$old,$new) : enviar_comando_raw_ftp($host_ip, $port, ["RNFR $old", "RNTO $new"]);
    echo json_encode(['status' => $res ? 'success' : 'error']);
    exit;
}

// 🔥 FIX: COPIA VIA DESCARGA/SUBIDA PARA PS4 (Evita el SITE CP que no existe)
if ($action === 'copiar') {
    $source = $_POST['source_path'] ?? '';
    $dest = $_POST['dest_path'] ?? '';
    
    try {
        $local_tmp = sys_get_temp_dir() . '/' . uniqid() . '.tmp';
        
        // 1. Descargamos el archivo a Termux
        if(function_exists('ftp_connect')){$ok=ghm_ftp_download($host_ip,$port,$source,$local_tmp,300);if(!$ok||!is_file($local_tmp)||filesize($local_tmp)===0)throw new Exception('No se pudo leer el archivo original por FTP.');$res_up=ghm_ftp_put($host_ip,$port,$dest,$local_tmp,false,300);@unlink($local_tmp);if(!$res_up)throw new Exception('Error al escribir el archivo destino por FTP.');echo json_encode(['status'=>'success']);exit;}
        $fp = fopen($local_tmp, 'w+');
        $source_url = "ftp://$host_ip:$port" . implode('/', array_map('rawurlencode', explode('/', $source)));
        $ch = curl_init($source_url);
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_TIMEOUT, 300);
        $res = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        fclose($fp);

        if (!$res || !file_exists($local_tmp) || filesize($local_tmp) === 0) {
            @unlink($local_tmp);
            throw new Exception("No se pudo leer el archivo original: $err");
        }

        // 2. Lo inyectamos en la nueva ruta
        $fp = fopen($local_tmp, 'r');
        $dest_url = "ftp://$host_ip:$port" . implode('/', array_map('rawurlencode', explode('/', $dest)));
        $ch = curl_init($dest_url);
        curl_setopt($ch, CURLOPT_UPLOAD, 1);
        curl_setopt($ch, CURLOPT_INFILE, $fp);
        curl_setopt($ch, CURLOPT_INFILESIZE, filesize($local_tmp));
        curl_setopt($ch, CURLOPT_FTP_CREATE_MISSING_DIRS, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 300);
        $res_up = curl_exec($ch);
        $err_up = curl_error($ch);
        curl_close($ch);
        fclose($fp);
        
        @unlink($local_tmp); // Limpiamos

        if (!$res_up) throw new Exception("Error al escribir el archivo destino: $err_up");

        echo json_encode(['status' => 'success']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

if ($action === 'read_text_file') {
    $path = ruta_ftp_segura($_POST['path'] ?? '');
    if (!$path || !archivo_texto_permitido($path)) { echo json_encode(['status'=>'error','message'=>'Solo se pueden abrir archivos de texto permitidos.']); exit; }
    if(function_exists('ftp_connect')){$content=ghm_ftp_get($host_ip,$port,$path,30);if($content===false||strlen($content)>1048576){echo json_encode(['status'=>'error','message'=>$content===false?'No se pudo leer el archivo por FTP.':'El editor admite archivos de hasta 1 MB.']);exit;}if(!preg_match('//u',$content)){echo json_encode(['status'=>'error','message'=>'El archivo no parece ser texto UTF-8 editable.']);exit;}echo json_encode(['status'=>'success','content'=>$content]);exit;}
    $ch = curl_init(url_ftp_archivo($host_ip, $port, $path));
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_TIMEOUT=>25, CURLOPT_FAILONERROR=>true]);
    $content = curl_exec($ch); $error = curl_error($ch); curl_close($ch);
    if ($content === false || strlen($content) > 1048576) { echo json_encode(['status'=>'error','message'=>$content === false ? "No se pudo leer el archivo: $error" : 'El editor admite archivos de hasta 1 MB.']); exit; }
    if (!preg_match('//u', $content)) { echo json_encode(['status'=>'error','message'=>'El archivo no parece ser texto UTF-8 editable.']); exit; }
    echo json_encode(['status'=>'success','content'=>$content]); exit;
}

if ($action === 'write_text_file') {
    $path = ruta_ftp_segura($_POST['path'] ?? ''); $content = (string)($_POST['content'] ?? '');
    if (!$path || !archivo_texto_permitido($path)) { echo json_encode(['status'=>'error','message'=>'Ruta o tipo de archivo no permitido.']); exit; }
    if (strlen($content) > 1048576 || !preg_match('//u', $content)) { echo json_encode(['status'=>'error','message'=>'El contenido debe ser UTF-8 y no superar 1 MB.']); exit; }
    if(function_exists('ftp_connect')){$tmp=tempnam(sys_get_temp_dir(),'ghmt');file_put_contents($tmp,$content);$ok=ghm_ftp_put($host_ip,$port,$path,$tmp,false,60);@unlink($tmp);echo json_encode($ok?['status'=>'success']:['status'=>'error','message'=>'No se pudo guardar por FTP nativo.']);exit;}
    $stream = fopen('php://temp', 'r+'); fwrite($stream, $content); rewind($stream);
    $ch = curl_init(url_ftp_archivo($host_ip, $port, $path));
    curl_setopt_array($ch, [CURLOPT_UPLOAD=>true, CURLOPT_INFILE=>$stream, CURLOPT_INFILESIZE=>strlen($content), CURLOPT_TIMEOUT=>60]);
    $ok = curl_exec($ch); $error = curl_error($ch); curl_close($ch); fclose($stream);
    echo json_encode($ok ? ['status'=>'success'] : ['status'=>'error','message'=>"No se pudo guardar: $error"]); exit;
}

if ($action === 'descargar_directo' || $action === 'download_file') {
    $path = ruta_ftp_segura($_GET['path'] ?? '');
    if (!$path) { http_response_code(400); exit; }
    $filename = str_replace(['"', "\r", "\n"], '', basename($path));
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Type: application/octet-stream');
    header('X-Content-Type-Options: nosniff');
    if(function_exists('ftp_connect')){$tmp=tempnam(sys_get_temp_dir(),'ghmd');if(!ghm_ftp_download($host_ip,$port,$path,$tmp,0)){@unlink($tmp);http_response_code(502);exit;}header('Content-Length: '.filesize($tmp));readfile($tmp);@unlink($tmp);exit;}
    $ch = curl_init(url_ftp_archivo($host_ip, $port, $path));
    curl_setopt($ch, CURLOPT_TIMEOUT, 0);
    curl_exec($ch);
    curl_close($ch);
    exit;
}
?>
