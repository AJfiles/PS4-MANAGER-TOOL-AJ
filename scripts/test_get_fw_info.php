<?php
$conn = @ftp_connect("192.168.20.39", 2121, 3);
if ($conn && @ftp_login($conn, "anonymous", "anonymous")) {
    $temp = tempnam(sys_get_temp_dir(), "fw_");
    if (@ftp_get($conn, $temp, "/system_data/priv/mms/target_firmware.bin", FTP_BINARY)) {
        $data = file_get_contents($temp);
        echo "target_firmware.bin: " . bin2hex(substr($data, 0, 16)) . "\n";
    }
    // Also check GoldHEN version from /data/GoldHEN/
    $list = @ftp_nlist($conn, "/data/GoldHEN");
    echo "GoldHEN files:\n";
    print_r($list);

    // Check plugins.ini or config.ini
    if (@ftp_get($conn, $temp, "/data/GoldHEN/config.ini", FTP_BINARY)) {
        echo "config.ini:\n" . file_get_contents($temp) . "\n";
    }
    @unlink($temp);
    @ftp_close($conn);
}
