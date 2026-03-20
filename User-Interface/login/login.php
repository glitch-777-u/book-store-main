<?php 
session_start();
?>

<html>
<head>
<title>Login Admin</title>
<link rel="stylesheet" type="text/css" href="../../css/styleLogin.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Load jQuery before your script to avoid reference errors -->
<script src='https://code.jquery.com/jquery-2.1.3.min.js'></script>
<script type="text/javascript" src="login.js"></script> 
</head>
<body>
<div class="error">
    <?php 
    // Show any server-side error messages set in the session
    if (!empty($_SESSION['errorUser'])) {
        echo htmlspecialchars($_SESSION['errorUser'], ENT_QUOTES, 'UTF-8');
        unset($_SESSION['errorUser']);
    }
    // Optionally, show any success messages
    if (!empty($_SESSION['success'])) {
        echo htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8');
        unset($_SESSION['success']);
    }
    ?>
    <div id="p"></div>
    <div id="p1"></div>
    <div id="p2"></div>
</div>

    <div class="loginbox">
    <img src="../../pic/avatar.png" class="avatar">
        <h1>Welcome</h1>
        <form name="myForm1" onsubmit="return LoginvalidateForm()" action="insert.php"  method="post" >

            <p>Email</p>
            <input type="text" name="email"  id="mailid" placeholder="Enter Email" />
			
            <p>Password</p>
            <input type="password" name="password" id="passwordKey" placeholder="Enter Password" />
			
            <input type="submit" name="submit" value="submit"  />
			<a href="register.php">Don't have an account?</a>
        </form>
    </div>

</body>
</html>