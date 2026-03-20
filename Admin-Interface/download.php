<?php
session_start();
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/logger.php';

try {
    // Basic validation
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        throw new Exception('Please login to access your purchases.');
    }

    if (!isset($_GET['book_id']) || !ctype_digit($_GET['book_id'])) {
        throw new Exception('Invalid book request.');
    }

    $bookId = (int)$_GET['book_id'];
    $userId = $_SESSION['user_id'];

    // Check access
    $stmt = $db->prepare("
        SELECT p.book_file 
        FROM product p
        JOIN orders o ON o.product_id = p.id
        WHERE p.id = ? AND o.user_id = ? AND o.status = 'completed'
    ");
    $stmt->execute([$bookId, $userId]);

    if ($stmt->rowCount() === 0) {
        throw new Exception('Access denied or purchase not complete.');
    }

    $book = $stmt->fetch();
    $filePath = realpath($book['book_file']);

    // Validate file path
    $allowedPaths = [
        realpath(__DIR__ . '/../books/'),
        realpath(__DIR__ . '/../previews/')
    ];

    $validPath = false;
    foreach ($allowedPaths as $allowedPath) {
        if (strpos($filePath, $allowedPath) === 0) {
            $validPath = true;
            break;
        }
    }

    if (!$validPath || !file_exists($filePath)) {
        throw new Exception('Book file not found.');
    }

    // Log download attempt
    logEvent("Download attempt - User: $userId, Book ID: $bookId");

    // Set headers
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($filePath));
    
    // Log successful download
    logEvent("Download success - User: $userId, Book ID: $bookId");
    
    readfile($filePath);
    exit;

} catch (Exception $e) {
    // Log download failure
    logEvent("Download failure - User: $userId, Error: " . $e->getMessage());
    
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => $e->getMessage()];
    header('Location: ../index.php');
    exit;
}
