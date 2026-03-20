<?php
session_start();

// Try to include a shared connection.php, otherwise fall back to a local PDO connection.
$db = null;
$candidatePaths = [
    dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'connection.php',           // D:\Xampp\htdocs\Book-Store-main\connection.php
    dirname(__DIR__) . DIRECTORY_SEPARATOR . 'connection.php',              // D:\Xampp\htdocs\Book-Store-main\Admin-Interface\connection.php (in case it's there)
    __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'connection.php',
];

foreach ($candidatePaths as $path) {
    if (file_exists($path)) {
        require_once $path;
        break;
    }
}

if (!isset($db) || !($db instanceof PDO)) {
    // Fallback: create PDO directly if connection.php wasn’t found or didn’t set $db
    try {
        $db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8', 'root', '');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Database connection error: ' . $e->getMessage();
        header("Location: ../books.php");
        exit();
    }
}

// ... existing code ...
if (isset($_POST['category_id'])) {
    $category_id = (int)$_POST['category_id'];

    try {
        // If FK exists, optional pre-update to NULL (ON DELETE SET NULL makes this safe anyway)
        $fkExists = $db->query("
            SELECT 1
            FROM information_schema.TABLE_CONSTRAINTS 
            WHERE CONSTRAINT_SCHEMA = DATABASE()
              AND TABLE_NAME = 'product' 
              AND CONSTRAINT_NAME = 'fk_product_category'
        ")->rowCount() > 0;

        if ($fkExists) {
            $stmt = $db->prepare("UPDATE product SET category_id = NULL WHERE category_id = :category_id");
            $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
            $stmt->execute();
        }

        // Delete the category
        $stmt = $db->prepare("DELETE FROM category WHERE id = :category_id");
        $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->execute();

        $_SESSION['success'] = "Category removed successfully!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error occurred: " . $e->getMessage();
    }
}

header("Location: ../books.php");
exit();