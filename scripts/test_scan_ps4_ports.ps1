$ip = '192.168.20.39'
$ports = 9020..9095 + @(21, 2121, 3232, 1337, 28011)
foreach ($p in $ports) {
    $tcp = New-Object System.Net.Sockets.TcpClient
    $connect = $tcp.BeginConnect($ip, $p, $null, $null)
    $wait = $connect.AsyncWaitHandle.WaitOne(300, $false)
    if ($wait -and $tcp.Connected) {
        Write-Host "Port $p is OPEN" -ForegroundColor Green
        try { $tcp.EndConnect($connect) } catch {}
    }
    $tcp.Close()
}
