<?php
// Centralized DB connection helper with timeout and safe error handling.
// Configure via environment variables if available, or define() constants elsewhere:
//   DB_HOST, DB_PORT, DB_USER, DB_PASS, DB_NAME

declare(strict_types=1);

function db_connect(): mysqli
{
    $host = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: '127.0.0.1');
    $port = (int)(defined('DB_PORT') ? DB_PORT : (getenv('DB_PORT') ?: 3306));
    $user = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: 'root');
    $pass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') ?: '');
    $name = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: '');

    $mysqli = mysqli_init();
    if (!$mysqli) {
        throw new RuntimeException('Database client initialization failed.');
    }

    // Shorter timeout so the page doesn't hang too long on network issues
    $mysqli->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);

    // Suppress native warnings on connect; we’ll convert to a friendly message and log details
    if (@$mysqli->real_connect($host, $user, $pass, $name, $port) === false) {
        $errno = mysqli_connect_errno();
        $err   = mysqli_connect_error();
        error_log("DB connect failed ($errno): $err (host=$host port=$port user=$user db=$name)");
        throw new RuntimeException('Unable to reach the database server. Please try again later.');
    }

    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}
