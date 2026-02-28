<?php
// Try HTTP wrapper
$headers = @get_headers('http://127.0.0.1:8001', 1);
if ($headers === false) {
    echo "get_headers failed\n";
} else {
    echo "HEADERS:\n" . print_r($headers, true) . "\n";
}

// Try raw socket
$errno = 0; $errstr = '';
$fp = @stream_socket_client('tcp://127.0.0.1:8001', $errno, $errstr, 3);
if (!$fp) {
    echo "socket connect failed: ($errno) $errstr\n";
    exit(1);
}
$req = "GET / HTTP/1.1\r\nHost: 127.0.0.1\r\nConnection: Close\r\n\r\n";
fwrite($fp, $req);
$response = '';
while (!feof($fp)) {
    $response .= fgets($fp, 1024);
}
echo "RAW RESPONSE:\n" . substr($response, 0, 1600) . "\n";
fclose($fp);
