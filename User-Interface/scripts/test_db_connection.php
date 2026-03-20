<?php
// Temporary diagnostic script. Remove in production.
require_once __DIR__ . '/../config/db.php';

header('Content-Type: text/plain');

$host = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: '127.0.0.1');
$port = (int)(defined('DB_PORT') ? DB_PORT : (getenv('DB_PORT') ?: 3306));

echo "Testing TCP connectivity to $host:$port ..." . PHP_EOL;
$start = microtime(true);
$errno = 0; $errstr = '';
$fp = @fsockopen($host, $port, $errno, $errstr, 3.0);
$elapsed = number_format((microtime(true) - $start), 3);
if ($fp) {
    echo "OK: TCP connection established in {$elapsed}s" . PHP_EOL;
    fclose($fp);
} else {
    echo "ERROR: Cannot open TCP connection ({$errno}) {$errstr} after {$elapsed}s" . PHP_EOL;
}

try {
    $db = db_connect();
    echo "OK: MySQL connection established. Server: " . $db->server_info . PHP_EOL;
    echo "Host info: " . $db->host_info . PHP_EOL;
} catch (Throwable $e) {
    echo "ERROR: MySQL connection failed: " . $e->getMessage() . PHP_EOL;
}
