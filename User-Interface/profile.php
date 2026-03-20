<!DOCTYPE html>
<?php
session_start();

// Prevent caching so the profile page can't be shown after logout via the back button
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: 0');

// Normalize login state to a single customer ID
$customerId = $_SESSION['CustId'] ?? ($_SESSION['customer']['id'] ?? $_SESSION['user_id'] ?? null);
$isLoggedIn = !empty($customerId);
?>
<html>
<!-- ... existing head content ... -->

<head>
<title>BookPage</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" type="text/css" href="../css/stylecart.css">
<link rel="stylesheet" type="text/css" href="../css/styleFooter.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">


</head>

<body>

<!-- ... existing navigation section ... -->

<section id="nav-bar">

<nav class="navbar navbar-expand-lg navbar-light">
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
      
	   <li class="nav-item">
        <a class="nav-link" href="index.php">BOOKS</a>
      </li>
	<li class="nav-item">
        <a class="nav-link" href="cart.php"><i class="fa fa-shopping-cart"></i>&nbsp;CART</a>
      </li>
	   <li class="nav-item">
        <a class="nav-link" href="AboutUs.html">ABOUT US</a>
      </li>
	   <li class="nav-item">
        <a class="nav-link" href="Contact.html">CONTACT</a>
      </li>
    <?php if ($isLoggedIn): ?>
        <li class="nav-item active">
            <a class="nav-link" href="profile.php"><i class="fa fa-user"></i>&nbsp;Profile</a>
        </li>
    <?php else: ?>
        <li class="nav-item">
            <a class="nav-link" href="login/login.php"><i class="fa fa-sign-in"></i>&nbsp;Login</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="login/register.php"><i class="fa fa-user-plus"></i>&nbsp;Register</a>
        </li>
    <?php endif; ?>
    </ul>
  </div>
</nav>
</section>

<div class="container-fluid text-right mb-2">
    <?php if ($isLoggedIn): ?>
        <a href="login/logout.php" class="btn btn-danger btn-sm">
            <i class="fa fa-sign-out"></i> Logout
        </a>
    <?php endif; ?>
</div>

<div class="profile-Section" >

<?php
// Use the normalized check
if (!$isLoggedIn) { ?>
<div class="text-center">
   <h1>
       <a href="login/login.php" style="color:red;"><?php echo "Please Login First"; ?></a><br>
       <small>or <a href="login/register.php" style="color:blue;">Register</a></small>
   </h1>
</div>

<?php
} else {
    try{
        $db= new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8','root','');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    }
    catch(Exception $e){

        echo "Error has Occured";
    }
?>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <div class="card border-success">
                <div class="card-header bg-success text-white">
                    <h3>Account Information</h3>
                </div>
                <div class="card-body">
                    <?php
                    try {
                        // Use a prepared statement to safely fetch the user
                        $user_stmt = $db->prepare("SELECT * FROM customers WHERE CustomerID = ?");
                        $user_stmt->execute([$customerId]);
                        $user = $user_stmt->fetch(PDO::FETCH_ASSOC);
                        if(!$user) {
                            throw new Exception("User not found");
                        }
                    } catch(Exception $e) {
                        echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                        exit;
                    }
                    ?>
                    <form>
                        <div class="form-group">
                            <label>Name:</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['Name'] ?? $user['name'] ?? ''); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Email:</label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['Email'] ?? $user['email'] ?? ''); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Phone:</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['Phone'] ?? $user['phone'] ?? ''); ?>" readonly>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3>Your Purchased Books</h3>
                </div>
                <div class="card-body">
                    <?php
                    try {
                        $order_stmt = $db->prepare("SELECT * FROM transcationbook WHERE Cid = ? AND OrderStatus = 'Completed'");
                        $order_stmt->execute([$customerId]);

                        if($order_stmt->rowCount() > 0) {
                            echo '<div class="list-group">';
                            while($order = $order_stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo '<div class="list-group-item">';
                                echo '<div class="d-flex justify-content-between">';
                                echo '<h5>' . htmlspecialchars($order['name'] ?? $order['BookName'] ?? 'Book') . '</h5>';
                                echo '<small class="text-muted">Order #' . htmlspecialchars($order['OrderID']) . '</small>';
                                echo '</div>';
                                
                                echo '<div class="mt-2">';
                                echo '<a href="book_preview.php?id=' . htmlspecialchars($order['BookId']) . '" class="btn btn-sm btn-info mr-2">View Book</a>';
                                echo '<a href="download_book.php?id=' . htmlspecialchars($order['BookId']) . '" class="btn btn-sm btn-success">Download</a>';
                                echo '<a href="invoice.php?preview_id=' . htmlspecialchars($order['OrderID']) . '" class="btn btn-sm btn-primary ml-2">Invoice</a>';
                                echo '</div>';
                                echo '</div>';
                            }
                            echo '</div>';
                        } else {
                            echo '<p class="text-muted">You have not purchased any books yet.</p>';
                        }
                    } catch(Exception $e) {
                        echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>
</div>

<div class="footer">

<div class="row" style="width:100%;padding-left:60px;padding-top:30px;padding-bottom:20px;">

<div class="col-md-4"><b><h5><i class="fa fa-paper-plane-o" ></i>&nbsp;Contact Info :</h5></b>
Mobile: +91 7678065764<br>
Email: yogaeducation45@gmail.com<br>
<b>FOR ANY ASSISTANCE</b><br><i class="fa fa-phone"></i>&nbsp;022-6109-4444
<br><br>
</div>
<div class="col-md-4"><h5><b><i class="fa fa-clock-o" ></i>&nbsp;Office Hours :</h5></b>

</div>
<div class="col-md-4"><b><h5>Social Media</h5></b>
<a href="https://www.facebook.com/profile.php?id=100006130181720" target="_blank" class="linkk" style="font-size:18px;">
<i style="padding-bottom:8px;" class="fa fa-facebook-official linkk" >&nbsp; Facebook</i></a><br>
<a href="https://twitter.com/Abhishe66218733" target="_blank" class="linkk" style="font-size:18px;">
<i style="padding-bottom:8px;"class="fa fa-twitter linkk" >&nbsp; Twitter</i></a><br> 
<a href="https://www.instagram.com/ab_sawant/" target="_blank" class="linkk" style="font-size:18px;">
<i style="padding-bottom:8px;"class="fa fa-instagram linkk"> &nbsp;Instagram</i></a><br>
<a href="https://www.youtube.com/user/beyounick" target="_blank" class="linkk" style="font-size:18px;">
<i style="padding-bottom:8px;"class="fa fa-youtube-play linkk"> &nbsp;YouTube</i></a>
</div>
</div>
<div class="end">
<hr color="white"><p>Copyright <i class="fa fa-at" aria-hidden="true"></i> 2025 All rights reserved</p></div>
</div>

<!------------------------------------>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>
</html>