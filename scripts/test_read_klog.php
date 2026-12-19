<?php
$s = @fsockopen("192.168.20.39", 3232, $e, $es, 2);
if ($s) {
    stream_set_timeout($s, 2);
    $data = @fread($s, 4096);
    fclose($s);
    echo "KLOG:\n" . $data;
} else {
    echo "Klog not accessible\n";
}
