<?php
try {
    $dsn = 'mysql:host=127.0.0.1;port=3306;dbname=pos_db;charset=utf8mb4';
    $pdo = new PDO($dsn, 'root', '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT=>5]);
    echo "DB CONNECT OK\n";
    $row = $pdo->query('SELECT NOW() as now')->fetch(PDO::FETCH_ASSOC);
    echo "NOW: " . ($row['now'] ?? '') . "\n";
} catch (Throwable $e) {
    echo "DB CONNECT ERROR: " . $e->getMessage() . "\n";
}
