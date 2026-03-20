<?php
session_start();

if (!isset($_SESSION['CustId'])) {
    header("Location: login/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Invalid book ID");
}

$book_id = $_GET['id'];
$customer_id = $_SESSION['CustId'];

try {
    $db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8','root','');
    
    // Check if the user has purchased this book
    $stmt = $db->prepare("SELECT * FROM transcationbook WHERE Cid = :customer_id AND BookId = :book_id AND OrderStatus = 'Completed'");
    $stmt->execute([':customer_id' => $customer_id, ':book_id' => $book_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        die("You don't have access to this book");
    }

    // Get book details
    $book_stmt = $db->prepare("SELECT * FROM books WHERE BookId = :book_id");
    $book_stmt->execute([':book_id' => $book_id]);
    $book = $book_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$book) {
        die("Book not found");
    }

    $file_path = '../uploads/books/' . $book['FilePath'];

    if (!file_exists($file_path)) {
        die("Book file not found");
    }

    // Set headers for download
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));
    
    // Clear output buffer
    ob_clean();
    flush();
    
    // Read the file and send it to the browser
    readfile($file_path);
    exit;

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
