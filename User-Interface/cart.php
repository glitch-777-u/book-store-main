<!DOCTYPE html>
<html>
<head>
<title>cart Page</title>

<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="../css/stylefooter.css">
<link rel="stylesheet" type="text/css" href="../css/stylecart.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" ></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" ></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>



</head>
<body>


<!---------navigation-------->

<section id="nav-bar">

<nav class="navbar navbar-expand-lg navbar-light">
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
      
	   <li class="nav-item ">
        <a class="nav-link" href="index.php">BOOKS</a>
      </li>
	<li class="nav-item active">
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
</section>
<!---------------------------------------------------------------------------->
<!---------book section-------->
<?php session_start();
if(isset($_SESSION['CustId'])==false) { ?>
    <div class="text-center">
        <h1><a href="login/login.php" style="color:red;"><?php echo "Please Login First"; ?></a></h1>
    </div>
<?php } 
else { 
    unset($_SESSION['cartCount']);

?>

<div class="container">
    <div class="text-center">
        <h2 style="margin-top: 0px; padding-top: 10px; padding-left: 5px; "><b>Update your cart</b></h2>
    </div>
	
<table class="table table-hover ">
 <tr>               
 <td class="col-sm-6 col-md-6">
  <b> Product </b>                
    </td>
	<td><b>Seats</b></td>
	<td><b>Price</b></td>
	<td colspan="2"><b>Total</b></td>
	<td>
	<form action="removeCartQuery.php" method="post">
	<input type="hidden" name="remove_id" value="<?php echo $_SESSION['CustId']; ?>" style="color:black"/>
	<button type="submit" value="submit" class="btn btn-outline-danger" name="removeAll_btn">Clear All</button></form></td>
</tr>
<?php
	try{
		$db= new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8','root','');
		$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

		// First check if image column exists
		$checkImageColumn = $db->query("SHOW COLUMNS FROM product LIKE 'image'");
		$hasImageColumn = ($checkImageColumn->rowCount() > 0);
		
		$cid=$_SESSION['CustId'];
		$subTotal   = 0;
		$quan   = 0;
		$tax        = 10;
		
		// Build query based on whether image column exists
		$query = "SELECT product.id, product.title AS Title, product.price AS price, 
				 product.description AS description";
		
		if ($hasImageColumn) {
			$query .= ", product.image AS image";
		}
		
		$query .= ", product.price*cart.Quantity AS totalAmount,
				  cart.id AS id, cart.Quantity AS Quantity
				  FROM cart LEFT JOIN product ON cart.Pid=product.id WHERE cart.Cid=$cid";
		
		$stmt= $db->query($query);
		
	} catch (PDOException $e) {
        echo '<div class="alert alert-danger">Database Error: ' . $e->getMessage() . '</div>';
        exit;
    }
    
    while($row=$stmt->fetch()){	
		$subTotal += $row['totalAmount'];
		$quan += $row['Quantity'];
?>
<tr>
  <td class="col-sm-8 col-md-6">
	<div class="media">
		<?php if ($hasImageColumn && !empty($row['image'])): ?>
		<a class="thumbnail pull-left" href="#"> <img src="../pic/book/<?php echo $row['image']." " ?>" alt="" style="width:72px; height: 72px;"></a>
		<?php else: ?>
		<a class="thumbnail pull-left" href="#"> <div style="width:72px; height: 72px; background:#eee;"></div></a>
		<?php endif; ?>
		<div style="padding-left: 10px;" class="media-body">
			<h4 class="media-heading"><a href="#"><?php echo $row['Title']." " ?></a></h4>
			<p><?php echo  substr( $row['description'], 0, 60) . '...'; ?></p>
		</div>
	</div>
  </td>
<td><P><?php echo $row['Quantity']?>Pies</p></td>
	<td><?php echo $row['price']." " ?></td>
	<td colspan="2"><?php echo $row['totalAmount'] ?></td>
	<td>
	<form action="removeCartQuery.php" method="post">
        <input type="hidden" name="remove_cid" value="<?php echo $_SESSION['CustId']; ?>" style="color:black"/>
	<input type="hidden" name="remove_id" value="<?php echo $row['id']; ?>" style="color:black"/>
	<button type="submit" value="submit" class="btn btn-danger" name="remove_btn">Remove</button>	</form></td>
</tr>
		<?php } ?>
<tr style="text-align:right;"><td colspan="6"><h5 style="color:red;padding-top:5px;">
  SUBTOTAL :&nbsp;<i class="fa fa-usd" aria-hidden="true"></i><B><?php echo number_format( $subTotal, 2 ); ?></B></h5>
</td></tr>
<tr style="text-align:right;"><td colspan="6"><h5 style="color:red;padding-top:5px;">
  TAXES :&nbsp;<i class="fa fa-usd" aria-hidden="true"></i><B><?php echo number_format( $tax * $quan, 2 ); ?></B></h5>
</td></tr>
<tr style="text-align:right;"><td colspan="6">
  <!-- Show total -->
  <h5 style="color:red;padding-top:5px;">
    TOTAL :&nbsp;<i class="fa fa-usd" aria-hidden="true"></i>
    <b><?php echo number_format($subTotal + ($tax * $quan), 2); ?></b>
  </h5>

  <!-- PayPal Standard sandbox form: use your sandbox business email -->
  <form id="paypal-redirect-form" action="https://www.sandbox.paypal.com/cgi-bin/webscr" method="post">
    <input type="hidden" name="cmd" value="_xclick" />
    <!-- Replace with your sandbox business email from developer.paypal.com -->
    <input type="hidden" name="business" value="sb-75usy47800911@business.example.com" />
    <input type="hidden" name="item_name" value="Book Store Order" />
    <!-- Use dot decimal, no thousands separator -->
    <input type="hidden" name="amount" value="<?php echo number_format($subTotal + ($tax * $quan), 2, '.', ''); ?>" />
    <input type="hidden" name="currency_code" value="USD" />

    <!-- Return/cancel URLs. For local testing, localhost is ok in the browser redirect -->
    <!-- <input type="hidden" name="return" value="http://localhost/Book-Store-main/payment/success.php" />
    <input type="hidden" name="cancel_return" value="http://localhost/Book-Store-main/payment/cancel.php" /> -->

    <!-- Use the dynamically built absolute URLs -->
    <?php
// Build absolute URLs based on current request (works on localhost and remote hosts)
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); // e.g., /Book-Store-main/User-Interface
$returnUrl = $scheme . '://' . $host . $basePath . '/payment/success.php';
$cancelUrl = $scheme . '://' . $host . $basePath . '/payment/cancel.php';
?>
    <input type="hidden" name="return" value="<?php echo htmlspecialchars($returnUrl, ENT_QUOTES); ?>" />
    <input type="hidden" name="cancel_return" value="<?php echo htmlspecialchars($cancelUrl, ENT_QUOTES); ?>" />

    <!-- Optional: IPN requires a public URL (use ngrok if you want to test IPN) -->
    <!-- <input type="hidden" name="notify_url" value="https://YOUR_PUBLIC_DOMAIN/payment/ipn.php" /> -->

    <button class="btn btn-success" type="submit">Purchase</button>
  </form>
</td></tr>
</table>
 <?php  } ?>
</div>
<!----------------------------------footer------------------------------------------->

<div class="footer">
<div class="row" style="width:100%;padding-left:60px;padding-top:30px;padding-bottom:20px;">

<div class="col-md-4"><b><h5><i class="fa fa-paper-plane-o" ></i>&nbsp;Contact Info :</h5></b>
Mobile: 07678065764<br>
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


</body>
</html>