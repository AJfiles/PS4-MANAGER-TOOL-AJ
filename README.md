<p align="center">
  <img src="js/icon-512.png" width="176" alt="Icono de PS4 Manager Tools AJ">
</p>

<h1 align="center">🎮 PS4 Manager Tools AJ 4.5.24</h1>
<p align="center"><strong>Tu PS4, administrada desde tu red local.</strong><br>Consulta y organiza tu consola con GoldHEN desde la APK Android o Windows.</p>

<p align="center">
  <a href="https://github.com/AJfiles/PS4-MANAGER-TOOL-AJ/releases/latest"><img alt="Última versión" src="https://img.shields.io/github/v/release/AJfiles/PS4-MANAGER-TOOL-AJ?label=versi%C3%B3n&color=7c3aed"></a>
  <a href="https://github.com/AJfiles/PS4-MANAGER-TOOL-AJ/releases"><img alt="Descargas" src="https://img.shields.io/github/downloads/AJfiles/PS4-MANAGER-TOOL-AJ/total?color=0891b2"></a>
  <img alt="Android y Windows" src="https://img.shields.io/badge/Android%20%7C%20Windows-disponible-16a34a">
  <img alt="Interfaz en español e inglés" src="https://img.shields.io/badge/idiomas-espa%C3%B1ol%20%7C%20ingl%C3%A9s-f59e0b">
</p>

**PS4 Manager Tools AJ** es una caja de herramientas local para consultar y administrar una PS4 con GoldHEN desde tu teléfono o PC. Reúne biblioteca, partidas guardadas, capturas, carpetas XMB, plugins, parches, payloads, ventilador, almacenamiento, transferencias RPI y explorador FTP en una sola interfaz.

La conexión con la consola se realiza por la red local. No necesitas cuenta ni servicio en la nube para usarla; la app consulta GitHub únicamente al comprobar versiones y descargas.

## 🚀 Descarga y empieza

| Plataforma | Descarga o instalación | Inicio rápido |
| --- | --- | --- |
| **📦 Android · APK** | [Descargar APK 4.5.24](https://github.com/AJfiles/PS4-MANAGER-TOOL-AJ/releases/download/v4.5.24/PS4_Manager_Tools_AJ_v4.5.24.APK) | Instálala y abre **PS4 Manager Tools AJ**. No necesitas Termux. |
| **🖥️ Windows · PC** | [Descargar paquete PC 4.5.24](https://github.com/AJfiles/PS4-MANAGER-TOOL-AJ/releases/download/v4.5.24/PS4-Manager-Tools-AJ-PC-v4.5.24.zip) | Descomprime y ejecuta `Iniciar-PS4-Manager-Tool.bat`. |
| **📱 Android · Termux (alternativa heredada)** | [Código de instalación](https://github.com/AJfiles/PS4-MANAGER-TOOL-AJ) | Disponible para instalaciones existentes; el desarrollo y las descargas recomendadas se centran en APK y PC. |

Consulta [todos los Releases](https://github.com/AJfiles/PS4-MANAGER-TOOL-AJ/releases), sus notas de versión y el archivo de hashes SHA-256.

La siguiente versión en preparación es 4.5.24; el APK y el paquete PC se publicarán cuando terminen las pruebas. Para nuevas instalaciones, usa la APK en Android o el paquete PC en Windows disponible en el Release vigente.

### Termux para instalaciones existentes

Instala Termux desde una fuente confiable, ábrelo y pega:

```bash
curl -sL https://raw.githubusercontent.com/AJfiles/PS4-MANAGER-TOOL-AJ/main/goldhen.sh | bash
```

El instalador prepara PHP y las dependencias, crea el acceso `goldhen` y abre el panel local. En instalaciones nuevas, el proyecto se guarda en el espacio de Termux y los archivos de usuario en **Almacenamiento interno/PS4 Manager Tools AJ/user/**. Al actualizar una instalación antigua, conserva sus datos y rutas para evitar pérdidas.

### Instalar el APK

Descarga el APK desde el botón de arriba, instálalo y confirma el permiso de instalación que muestre Android. El nombre de la app en el teléfono es **PS4 Manager Tools AJ**; el título dentro de la aplicación es **PS4 Manager Tools**.

En la APK, abre **Ajustes → Carpeta de exportaciones → Elegir carpeta** y selecciona o crea `PS4 Manager Tools AJ` en el almacenamiento compartido. Las exportaciones compatibles —incluidos los ZIP de respaldo— se guardan allí; Android recuerda el permiso concedido a esta APK. Los archivos internos necesarios para ejecutar el servidor PHP permanecen en el espacio privado de la app. Las APK nuevas se descargan mediante Android y requieren que confirmes su instalación.

### Ejecutar en Windows

Descomprime el ZIP. Aparecerá una carpeta contenedora con dos elementos: la carpeta interna de la aplicación y `Iniciar-PS4-Manager-Tool.bat`. Ejecuta el BAT desde esa carpeta contenedora. Incluye PHP portable y su configuración; no hace falta instalar PHP ni añadirlo al PATH. Mantén abierta la ventana del servidor mientras usas la app. Para actualizar, cierra el servidor y reemplaza la carpeta interna por la del ZIP nuevo; conserva `user/`.

## ✅ Requisitos y conexión

- PS4 con GoldHEN y **Enable FTP Server** activado. El puerto FTP habitual es `2121`; puedes cambiar IP y puerto en la interfaz.
- Teléfono o PC y PS4 en la misma red local. Radar ayuda a encontrar la consola; si el router aísla dispositivos, introduce su IP manualmente.
- Para payloads, activa **Enable BinLoader Server** en GoldHEN y confirma que el archivo corresponde exactamente al firmware. El mensaje de envío confirma transmisión de bytes, no la ejecución del payload.
- Para RPI, abre **Package Installer** en primer plano. RPI funciona desde Termux o PC; la APK usa un servidor local aislado por Android y no lo expone a la PS4.
- En Termux, concede el permiso de almacenamiento cuando se solicite para buscar PKG y otros archivos del teléfono.

## ✨ Herramientas incluidas

| Módulo | Qué permite hacer |
| --- | --- |
| **Radar y conexión** | Buscar la consola en la red local, guardar IP/puerto o conectarse manualmente. |
| **Biblioteca** | Consultar juegos y apps que el FTP puede leer, buscar por título/CUSA, ver metadatos y alternar las vistas. |
| **Organizar Apps** | Revisar perfiles, carpetas y visibilidad XMB; crear/mover apps y guardar cambios con respaldo de `app.db`. |
| **SaveGames** | Ver perfil, CUSA/título y tamaño; crear y descargar ZIP verificados, restaurar un respaldo o borrar con confirmación. |
| **Limpieza** | Encontrar partidas asociadas a títulos que no aparecen instalados en el inventario leído; revisar tamaño y elegir qué borrar. |
| **Almacenamiento** | Inspeccionar tamaños estimados de juegos, actualizaciones, DLC, partidas y capturas; no borra automáticamente. |
| **Capturas** | Explorar, descargar y eliminar imágenes seleccionadas si el servidor FTP permite esas operaciones. |
| **Parches de Juego** | Consultar XML y versiones de parches, revisar estados y editar la activación de parches compatibles. Requiere configurar Game Patch en GoldHEN. |
| **Plugins** | Leer los PRX locales y remotos, diagnosticar `plugins.ini`, respaldarlo, reparar estructura, importar/exportar y asignar plugins por juego. |
| **Payloads** | Explorar payloads del Manager y de la consola, elegir un archivo local y enviarlo por BinLoader. |
| **Ventilador** | Enviar opciones compatibles con firmware incluido tras confirmar el aviso de riesgo y verificar la versión de PS4. |
| **Desactivar actualizaciones Sistema/Apps** | Bloquear o permitir actualizaciones mediante payloads por firmware, con aviso de compatibilidad parcial y confirmación reforzada para habilitarlas. |
| **Transferencias PKG / Archivos** | Subir archivos por FTP o enviar PKG a RPI compatible; revisar velocidad/tiempo en FTP y el registro de RPI. |
| **Explorador FTP** | Navegar, descargar y subir elementos, sujeto a los permisos que conceda el FTP de GoldHEN. |
| **Cambio de carátulas / portada - juegos/apps** | Gestionar recursos y portadas de juegos y aplicaciones, e instalar los archivos de mod compatibles incluidos. |
| **Respaldo** | Exportar y restaurar configuraciones y recursos admitidos por el módulo. |
| **Ajustes** | Elegir idioma, sonido, apariencia, animaciones y vista; consultar y aplicar actualizaciones de la app. |

La lectura depende del firmware y las rutas expuestas por GoldHEN. Si el FTP no permite leer una ubicación, algunos inventarios pueden quedar incompletos; revisa el mensaje del módulo antes de tomar decisiones de borrado o escritura.

## 🔄 Actualizaciones de la aplicación

- **APK Android:** abre `Ajustes → Actualizaciones → Verificar`. Mientras consulta GitHub, el botón muestra una animación. Si Releases contiene una APK más reciente con SHA-256 válido, **Actualizar** descarga el archivo mediante Android. Luego ábrelo desde el gestor de archivos; Android solicita confirmar la instalación. La app no instala APK sin autorización del sistema.
- **Termux:** desde `Ajustes → Actualizaciones`, verifica y aplica los cambios publicados en la rama principal. También puedes volver a ejecutar el comando de instalación.
- **Windows:** verifica desde Ajustes. Cuando haya una versión nueva, descarga el ZIP y extráelo sobre la carpeta actual después de cerrar el servidor. Conserva `user/`.
- **Manual:** descarga la plataforma deseada desde [Releases](https://github.com/AJfiles/PS4-MANAGER-TOOL-AJ/releases/latest). Cada Release publica `SHA256SUMS-<versión>.txt` con los hashes SHA-256 de sus artefactos.

El botón muestra **Consultando GitHub…** mientras busca. El APK necesita que Android confirme la instalación; Windows necesita cerrar el servidor para reemplazar archivos en uso.

## 📂 Dónde se guardan los datos

- **Termux:** archivos y respaldos del Manager en `Almacenamiento interno/PS4 Manager Tools AJ/user/`.
- **APK:** elige o crea `PS4 Manager Tools AJ` en `Ajustes → Carpeta de exportaciones`; las exportaciones compatibles se guardan directamente en esa carpeta. Los archivos de trabajo del servidor permanecen en el almacenamiento privado de la app. Las descargas externas de actualización siguen el selector de Android.
- **Windows:** `user/` dentro de la carpeta descomprimida. Mantén esta carpeta al actualizar.

## 🔐 Datos y privacidad

La conexión con la PS4 permanece en la red local. El actualizador consulta la información pública de GitHub Releases. La app no envía partidas, capturas, IP ni contenido de la PS4 a GitHub. No publiques el servidor de Termux o Windows en Internet ni reenvíes sus puertos al exterior.

## ⚠️ Advertencia legal y de seguridad

El software se proporciona “tal cual”, sin garantías. El mantenedor AJ no se responsabiliza por daños a la consola, pérdida de datos o incumplimiento de términos de servicio. Payloads, cambios en `app.db`, plugins, firmware y borrados pueden causar fallos o pérdida de datos si se usan incorrectamente. Verifica el firmware, conserva respaldos y úsalo bajo tu responsabilidad.

## 🧪 Verificación y desarrollo

En Windows, la auditoría local se ejecuta con:

```powershell
.\scripts\verificar-proyecto.ps1
```

Las pruebas automatizadas comprueban sintaxis, guardas, navegación y lógica local. No sustituyen pruebas en una PS4 para cada firmware ni autorizan a asumir que una acción de escritura fue exitosa.

> **Licencia:** el repositorio todavía no contiene un archivo `LICENSE`. El código puede consultarse públicamente, pero no se debe asumir permiso para redistribuirlo o publicar derivados hasta que el mantenedor añada una licencia explícita.
