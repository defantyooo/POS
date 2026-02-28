<?php
// raw socket GET to check server response
$host = '127.0.0.1'; $port = 8001;
$fp = @stream_socket_client("tcp://{$host}:{$port}", $errno, $errstr, 3);
if (!$fp) {
    echo "HTTP CONNECT ERROR: ($errno) $errstr\n";
    exit(1);
}
fwrite($fp, "GET / HTTP/1.1\r\nHost: {$host}\r\nConnection: Close\r\n\r\n");
$response = '';
while (!feof($fp)) {
    $response .= fgets($fp, 1024);
}
echo "RAW RESPONSE:\n" . substr($response, 0, 2000) . "\n";
?>
