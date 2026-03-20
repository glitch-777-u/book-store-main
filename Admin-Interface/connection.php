<?php
// Centralized PDO connection.
// Adjust credentials as needed.
try {
    $db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Fail fast with a clear message in development; consider logging in production.
    die('Database connection failed: ' . $e->getMessage());
}
