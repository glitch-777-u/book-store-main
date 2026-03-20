<?php
session_start();

try {
    // Database connection
    $db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Validate form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
        // Validate required fields
        $required = ['title', 'price', 'description', 'category'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("$field is required");
            }
        }

        // Validate category
        $categoryId = $_POST['category'];
        $stmtCheck = $db->prepare("SELECT id FROM category WHERE id = ?");
        $stmtCheck->execute([$categoryId]);
        if ($stmtCheck->rowCount() === 0) {
            throw new Exception("Invalid category selected");
        }

        // Handle file uploads
        $uploadDir = '../pic/book/';
        $bookDir = '../books/';
        $previewDir = '../previews/';

        // Create directories if they don't exist
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        if (!is_dir($bookDir)) mkdir($bookDir, 0755, true);
        if (!is_dir($previewDir)) mkdir($previewDir, 0755, true);

        // Validate and move image file
        $photoName = basename($_FILES['photo']['name']);
        $photoPath = $uploadDir . $photoName;
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath)) {
            throw new Exception("Failed to upload image");
        }

        // Validate and move book file
        $bookName = basename($_FILES['book_file']['name']);
        $bookPath = $bookDir . $bookName;
        if (!move_uploaded_file($_FILES['book_file']['tmp_name'], $bookPath)) {
            throw new Exception("Failed to upload book file");
        }

        // Handle optional preview file
        $previewPath = null;
        if (!empty($_FILES['preview_file']['name'])) {
            $previewName = basename($_FILES['preview_file']['name']);
            $previewPath = $previewDir . $previewName;
            if (!move_uploaded_file($_FILES['preview_file']['tmp_name'], $previewPath)) {
                throw new Exception("Failed to upload preview file");
            }
        }
        // Get category name
        $stmtCategory = $db->prepare("SELECT name FROM category WHERE id = ?");
        $stmtCategory->execute([$categoryId]);
        $category = $stmtCategory->fetchColumn();

        // Insert book into database
        $stmt = $db->prepare("INSERT INTO product 
            (title, price, description, image, book_file, preview_file, category_id, category, display) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
        
        $stmt->execute([
            htmlspecialchars($_POST['title']),
            floatval($_POST['price']),
            htmlspecialchars($_POST['description']),
            $photoPath,
            $bookPath,
            $previewPath,
            $categoryId,
            $category
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Book added successfully!'];
    } else {
        throw new Exception("Invalid request");
    }
} catch (Exception $e) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Error: ' . $e->getMessage()];
}

// Redirect back to books page
header('Location: ../books.php');
exit;
?>
 