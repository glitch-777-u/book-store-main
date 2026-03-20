<?php
// includes/bootstrap.php

// Start at the current directory (includes/) and walk up looking for /database/connection.php
$dir = __DIR__;
$tried = [];

for ($i = 0; $i < 6; $i++) {
    $candidate = $dir . '/database/connection.php';
    $tried[] = $candidate;
    if (file_exists($candidate)) {
        require_once $candidate;
        return;
    }
    $dir = dirname($dir);
}

// If not found, throw an exception with all paths tried.
throw new RuntimeException(
    'Unable to locate database/connection.php. Tried: ' . implode(' | ', $tried)
);
