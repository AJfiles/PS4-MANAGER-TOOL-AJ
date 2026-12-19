<?php
$conn = @ftp_connect("192.168.20.39", 2121, 3);
if ($conn && @ftp_login($conn, "anonymous", "anonymous")) {
    $temp = tempnam(sys_get_temp_dir(), "pini_");
    if (@ftp_get($conn, $temp, "/data/GoldHEN/plugins.ini", FTP_BINARY)) {
        echo "plugins.ini:\n" . file_get_contents($temp) . "\n";
    } else {
        echo "Could not get plugins.ini\n";
    }
    // List /data/GoldHEN/plugins
    $plugins = @ftp_nlist($conn, "/data/GoldHEN/plugins");
    echo "Installed plugins:\n";
    print_r($plugins);
    @unlink($temp);
    @ftp_close($conn);
}
