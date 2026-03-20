<?php
session_start();

// Optionally clear the user's cart on success
try {
    $db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8','root','');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!empty($_SESSION['CustId'])) {
        $cid = $_SESSION['CustId'];
        $stmt = $db->prepare("DELETE FROM cart WHERE Cid = ?");
        $stmt->execute([$cid]);
    }
} catch (Exception $e) {
    // Log error in real app
}

?>
<!DOCTYPE html>
<html>
<head>
  <title>Payment Success</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>
<body class="container py-5">
  <h2 class="text-success">Payment completed</h2>
  <p>Thank you! Your order has been placed. You can view or continue shopping.</p>
  <a class="btn btn-primary" href="../index.php">Continue Shopping</a>
  <a class="btn btn-secondary" href="../profile.php">Go to Profile</a>
</body>
</html>
