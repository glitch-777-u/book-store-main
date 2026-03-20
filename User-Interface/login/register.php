<?php
session_start();
if(isset($_SESSION['CustId'])) {
    header('Location: ../profile.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
     $passwordRaw = $_POST['password'];
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/', $passwordRaw)) {
        $error = "Password must contain at least one uppercase letter, one lowercase letter, and one number.";
    } else {
    try {
        $db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8', 'root', '');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $phone = htmlspecialchars($_POST['phone']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $db->prepare("INSERT INTO customers (Name, Email, Phone, Password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $password]);

        $_SESSION['CustId'] = $db->lastInsertId();
        header('Location: ../profile.php');
        exit;
    } catch(PDOException $e) {
        $error = "Registration failed: " . $e->getMessage();
    }
}
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <!-- NEW: External stylesheet to match login.php styling -->
    <link rel="stylesheet" href="../css/auth.css">
</head>
<body class="auth-bg">
<div class="auth-overlay"></div>
<div class="container auth-container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="row justify-content-center w-100">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5">
            <div class="card auth-card">
                <div class="card-header bg-primary text-white">
                    <h3>Register</h3>
                </div>
                <div class="card-body">
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Register</button>
                        <a href="login.php" class="btn btn-link btn-block">Already have an account? Login</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>