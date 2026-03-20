<?php
session_start();
require_once __DIR__ . '/../Admin-Interface/connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

try {
    $stmt = $db->prepare("
        SELECT p.id, p.title, p.image, p.description
        FROM product p
        JOIN orders o ON o.product_id = p.id
        WHERE o.user_id = ? AND o.status = 'completed'
        ORDER BY o.order_date DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $books = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error loading your books: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .book-card {
            transition: transform 0.2s;
            min-height: 400px;
        }
        .book-card:hover {
            transform: scale(1.03);
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .btn-download {
            background-color: #0d6efd;
            color: white;
            position: absolute;
            bottom: 20px;
            width: calc(100% - 30px);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4">My Purchased Books</h1>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if (empty($books)): ?>
            <div class="alert alert-info">You haven't purchased any books yet.</div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php foreach ($books as $book): ?>
                    <div class="col">
                        <div class="card h-100 book-card">
                            <img src="<?= htmlspecialchars($book['image']) ?>" class="card-img-top" alt="Book Cover">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($book['title']) ?></h5>
                                <p class="card-text"><?= substr(htmlspecialchars($book['description']), 0, 100) ?>...</p>
                                <a href="../Admin-Interface/download.php?book_id=<?= $book['id'] ?>" 
                                   class="btn btn-download">
                                    Download Book
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
