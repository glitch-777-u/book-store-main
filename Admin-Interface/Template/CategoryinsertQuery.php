<?php
session_start();
require_once __DIR__. '/../connection.php'; // Assuming connection.php contains your PDO connection setup

if(isset($_POST['submit'])) {
    $category_name = trim($_POST['category_name']);
    
    try {
        $stmt = $db->prepare("INSERT INTO category (name) VALUES (:name)");
        $stmt->bindParam(':name', $category_name, PDO::PARAM_STR);
        $stmt->execute();
        
        $_SESSION['success'] = "Category added successfully!";
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) { // Duplicate entry error code
            $_SESSION['error'] = "This category already exists!";
        } else {
            $_SESSION['error'] = "Error occurred: " . $e->getMessage();
        }
    }
    
    header("Location: ../books.php");
    exit();
} else {
    header("Location: ../books.php");
    exit();
}
