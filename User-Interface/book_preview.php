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

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Preview - <?php echo htmlspecialchars($book['Title']); ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo htmlspecialchars($book['Title']); ?></h1>
                <p class="lead">by <?php echo htmlspecialchars($book['Author']); ?></p>
                
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="<?php echo $file_path; ?>"></iframe>
                </div>
                
                <div class="mt-3">
                    <a href="download_book.php?id=<?php echo $book_id; ?>" class="btn btn-success">Download Book</a>
                    <a href="profile.php" class="btn btn-primary">Back to Profile</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
