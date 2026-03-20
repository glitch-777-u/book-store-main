<!DOCTYPE html>
<?php
session_start();?>
<html>
<head>
<title>BookPage</title>


<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" type="text/css" href="../css/stylebookstore.css">
<link rel="stylesheet" type="text/css" href="../css/styleFooter.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">


</head>

<body>

<!---------navigation-------->
<header >
<section id="nav-bar">

<nav class="navbar navbar-expand-lg navbar-light">
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
      
	   <li class="nav-item active">
        <a class="nav-link" href="index.html">BOOKS</a>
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
      
 <li class="nav-item ">
        <a class="nav-link" href="profile.php"><i class="fa fa-user"></i>&nbsp;Profile</a>
      </li>
    </ul>
  </div>
</nav>
.
</section>

<div class="col-md-12">
<div class="title">
<h1>BOOK STORE </h1><br><p>No of books Published &nbsp;
<span class="counter text-center">20</span>&nbsp;+</p>



</div>
</div>
</header>
<!----------------------Menu title--------------->
<div class="container" id="msg-Content">
    <!-- Add category dropdown -->
    <div class="row mb-3">
        <div class="col-md-3">
            <select class="form-control" id="categoryFilter">
                <option value="">Select Category</option>
                <option>Fiction</option>
                <option>Non-Fiction</option>
                <option>Mystery</option>
                <option>Thriller</option>
                <option>Science Fiction</option>
                <option>Fantasy</option>
                <option>Romance</option>
                <option>Historical Fiction</option>
                <option>Horror</option>
                <option>Biography</option>
                <option>Autobiography</option>
                <option>Memoir</option>
                <option>History</option>
                <option>Self-Help</option>
                <option>Children's</option>
                <option>Poetry</option>
                <option>Drama</option>
                <option>Classics</option>
                <option>Adventure</option>
                <option>Crime</option>
                <option>Humor</option>
                <option>Travel</option>
                <option>Cookbooks</option>
                <option>Art</option>
                <option>Philosophy</option>
                <option>Religion</option>
                <option>Science</option>
                <option>Technology</option>
                <option>Business</option>
                <option>Economics</option>
                <option>Psychology</option>
                <option>Health</option>
                <option>Fitness</option>
                <option>Parenting</option>
                <option>Graphic Novels</option>
                <option>Short Stories</option>
                <option>Essays</option>
                <option>True Crime</option>
                <option>Western</option>
                <option>Dystopian</option>
                <option>Paranormal</option>
            </select>
        </div>
    </div>
    <h2 class="t1">New Arrivals</h2>

<!--Menu items-->

<?php

if(isset($_SESSION['LoginError'])){ ?>
<a href="login/login.php" ><div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong><?php echo $_SESSION['LoginError']; ?> </strong> 
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
 </button>
</div></a>
<?php
}
if(isset($_SESSION['cartCount'])){ 
	?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong><?php echo $_SESSION['cartCount'];?> Items Added To Cart Successfully. <a href="cart.php">View Cart</a></strong> 
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
 </button>
</div><?php
}
?>
</div>
<div class="main-container">
<?php
    // Database connection with proper try-catch
    try {
        $db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8','root','');
    } catch(Exception $e) {
        die("Database connection failed: " . $e->getMessage());
    }

    $categoryFilter = isset($_GET['category']) ? $_GET['category'] : '';
    $query = "SELECT * FROM product WHERE display='1'";
    
    // Check if category filter is set
    if (!empty($categoryFilter)) {
        // Check if category column exists in the table
        try {
            $stmt = $db->query("SHOW COLUMNS FROM product LIKE 'category'");
            if ($stmt->rowCount() > 0) {
                $query .= " AND category = :category";
            }
        } catch(PDOException $e) {
            die("Database error checking columns: " . $e->getMessage());
        }
    }

    // Query execution with proper try-catch
    try {
        $stmt = $db->prepare($query);
        if (!empty($categoryFilter)) {
            $stmt->bindParam(':category', $categoryFilter);
        }
        $stmt->execute();
        
        // Continue with the rest of your code only if execution succeeds
        if ($stmt->rowCount() > 0) {
            while($row=$stmt->fetch()){
?>
<div class="">
	<img src="../pic/book/<?php echo $row['image']?>" style="width:100%; height:220px;">
	<h3 style="padding-top:10px;"><b><?php echo $row['title']." " ?></b></h3>
	<p><?= substr($row['description'], 0, 70) . '...'; ?></p>
	<div class="line-flex">
		<h3><b><span style="font-size:18px;"><i class="fa fa-inr"></i><?php echo $row['price']." " ?></span></b></h3>
		<form action="previewbook.php" method="post">
			<input type="hidden" name="insert_id" value="<?php echo $row['id']; ?>" />
			<button type="submit" value="submit" class="btn btn-outline-warning" name="insertCart_btn" style="text-align:center;">
			<i class="fa fa-picture-o"> Preview</i></button>
		</form>
	</div>
	<div class="line-flex">
		<div>
			<form method="post" id="myform" action="insertCart.php">
				<label style="font-size:18px">Qty:&nbsp;</label><input type="number" name="qun" value="1" min="1" max="99"style="width:50%;" >
				<input type="hidden" name="insert_id" value="<?php echo $row['id']; ?>" />
			</div>
			<div>
				<button type="submit" name="submit" value="submit" name="insertCart_btn"  class="btn btn-success" >
				Add <i class="fa fa-shopping-cart" aria-hidden="true"></i></button>
			</form>
		</div>			
	</div>
</div>
<?php 
            } // end while
        } else {
            echo '<div class="alert alert-info">No books found in this category.</div>';
        }
    } catch(PDOException $e) {
        die("Database query failed: " . $e->getMessage());
    }
?>
</div>
<!--------------Footer -------------------->
<div class="footer">

<div class="row" style="width:100%;padding-left:60px;padding-top:30px;padding-bottom:20px;">

<div class="col-md-4"><b><h5><i class="fa fa-paper-plane-o" ></i>&nbsp;Contact Info :</h5></b>
Mobile: +91 7678065764<br>
Email: yogaeducation45@gmail.com<br>
<b>FOR ANY ASSISTANCE</b><br><i class="fa fa-phone"></i>&nbsp;022-6109-4444
<br><br>
</div>
<div class="col-md-4"><h5><b><i class="fa fa-clock-o" ></i>&nbsp;Office Hours </h5></b>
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
<script>
document.getElementById('categoryFilter').addEventListener('change', function() {
    const category = this.value;
    if (category) {
        window.location.href = 'index.php?category=' + encodeURIComponent(category);
    } else {
        window.location.href = 'index.php';
    }
});
</script>
</body>
</body>
</html>