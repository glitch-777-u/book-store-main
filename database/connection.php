<?php
// Centralized database connection file used across the app.

// REPLACED hardcoded credentials with environment-aware config:
$useRemote = isset($_ENV['USE_REMOTE_DB'])
    ? filter_var($_ENV['USE_REMOTE_DB'], FILTER_VALIDATE_BOOLEAN)
    : (isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'unaux.com') !== false);

if ($useRemote) {
    // Remote host credentials (production on unaux)
    $host    = 'sql203.unaux.com';
    $user    = 'unaux_27724825';
    $pass    = '4xb4n30qmj';
    $db_name = 'unaux_27724825_bookstore';
} else {
    // Local development credentials (CHANGE THESE to match your local MySQL)
    $host    = 'localhost';
    $user    = 'root';
    $pass    = '';
    $db_name = 'bookstore';
}

// --- MySQLi connection with shorter connect timeout ---
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $con = mysqli_init();
    $con->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5); // fail faster if unreachable
    $con->real_connect($host, $user, $pass, $db_name);
    $con->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('MySQLi connection error: ' . $e->getMessage() . ' (Hint: If developing locally, remote hosts often block external DB connections. Set USE_REMOTE_DB=false and use a local DB.)');
}

// --- PDO connection with timeout ---
try {
    $db = new PDO(
        "mysql:host={$host};dbname={$db_name};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT            => 5, // fail faster if unreachable
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('PDO connection error: ' . $e->getMessage() . ' (Hint: If developing locally, remote hosts often block external DB connections. Set USE_REMOTE_DB=false and use a local DB.)');
}

// Backward compatibility: expose a $conn alias and a generic db() accessor.
// Choose driver via env DB_DRIVER=pdo|mysqli (default: pdo).
$driver = getenv('DB_DRIVER') ?: 'pdo';
if ($driver === 'mysqli') {
    $conn = $con; // MySQLi object
} else {
    $conn = $db;  // PDO object
}

// Optional generic accessor so you can call db()->prepare(...)
function db() {
    global $conn;
    return $conn;
}

// Optional helpers, so you can call db_mysqli() or db_pdo() from anywhere.
function db_mysqli(): mysqli {
    global $con;
    return $con;
}

function db_pdo(): PDO {
    global $db;
    return $db;
}
