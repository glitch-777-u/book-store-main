<?php
session_start();
require_once '../../db.php';

if (!isset($_SESSION['name'])) {
    header("Location: ../login/login.php");
    exit();
}

if (isset($_POST['book_id']) && isset($_POST['display_status'])) {
    $book_id = $_POST['book_id'];
    $display_status = $_POST['display_status'];
    
    try {
        $stmt = $db->prepare("UPDATE product SET display = :display_status WHERE id = :book_id");
        $stmt->execute([
            ':display_status' => $display_status,
            ':book_id' => $book_id
        ]);
        
        $_SESSION['flash'] = [
            'type' => 'success',
            'msg' => 'Display status updated successfully!'
        ];
    } catch (PDOException $e) {
        $_SESSION['flash'] = [
            'type' => 'danger',
            'msg' => 'Error updating display status: ' . $e->getMessage()
        ];
    }
}

header("Location: ../books.php");
exit();
?>
