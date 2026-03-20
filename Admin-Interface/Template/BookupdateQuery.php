<?php
session_start();
if (!isset($_SESSION['name'])) {
    header('Location: ../login/login.php');
    exit;
}

try {
    $db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'];
        // First get the category name
        $categoryStmt = $db->prepare("SELECT name FROM category WHERE id = ?");
        $categoryStmt->execute([$_POST['category']]);
        $category = $categoryStmt->fetch(PDO::FETCH_ASSOC);   
            
        // Handle file uploads
        $photoPath = null;
        if (!empty($_FILES['photo']['name'])) {
            $photoPath = '../pic/book/' . basename($_FILES['photo']['name']);
            move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath);
        }

        $bookPath = null;
        if (!empty($_FILES['book_file']['name'])) {
            $bookPath = '../books/' . basename($_FILES['book_file']['name']);
            move_uploaded_file($_FILES['book_file']['tmp_name'], $bookPath);
        }

        $previewPath = null;
        if (!empty($_FILES['preview_file']['name'])) {
            $previewPath = '../previews/' . basename($_FILES['preview_file']['name']);
            move_uploaded_file($_FILES['preview_file']['tmp_name'], $previewPath);
        }

        // Build update query
        $sql = "UPDATE product SET 
                title = :title,
                price = :price,
                description = :description,
                category_id = :category_id,
                display = :display";
        
        $params = [
            ':title' => $_POST['title'],
            ':price' => $_POST['price'],
            ':description' => $_POST['description'],
            ':category_id' => $_POST['category'],
            ':display' => $_POST['display'],
            ':id' => $id
        ];

        if ($photoPath) {
            $sql .= ", image = :image";
            $params[':image'] = $photoPath;
        }
        if ($bookPath) {
            $sql .= ", book_file = :book_file";
            $params[':book_file'] = $bookPath;
        }
        if ($previewPath) {
            $sql .= ", preview_file = :preview_file";
            $params[':preview_file'] = $previewPath;
        }

        $sql .= " WHERE id = :id";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Book updated successfully!'];
        header('Location: ../books.php');
        exit;
    }
} catch (Exception $e) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Error updating book: ' . $e->getMessage()];
    header('Location: ../books.php');
    exit;
}
?>
