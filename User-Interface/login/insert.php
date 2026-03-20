<?php
session_start();

// Use absolute path for better reliability
$connectionPathCandidates = [
    __DIR__ . '/../../database/connection.php',   // expected project layout
    __DIR__ . '/../../../database/connection.php',// handles nested Book-Store-main/Book-Store-main
    dirname(__DIR__, 3) . '/database/connection.php', // extra safety
];

$connectionPath = null;
foreach ($connectionPathCandidates as $candidate) {
    if (file_exists($candidate)) {
        $connectionPath = $candidate;
        break;
    }
}

if (!$connectionPath) {
    die('Unable to locate database/connection.php. Tried: ' . implode(' | ', $connectionPathCandidates));
}

require_once $connectionPath;

// Remove duplicate require_once of connection.php
// require_once __DIR__ . '/../../database/connection.php'; // <-- redundant, already included above

require_once __DIR__ . '/../config/db.php';

try {
    $db = db_connect();
} catch (Throwable $e) {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $_SESSION['errorUser'] = 'We cannot reach the database right now. Please try again later.';
    error_log('Insert.php DB connection error: ' . $e->getMessage());
    header('Location: login.php');
    exit;
}

if (isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validate email and password presence
    if (empty($email) || empty($password)) {
        $_SESSION['errorUser'] = "Email and password are required.";
        header("Location: login.php");
        exit();
    }

    // Query database for user
    $sql = "SELECT * FROM customers WHERE email = ?";
    $stmt = db_mysqli()->prepare($sql);
    if (!$stmt) {
        $_SESSION['errorUser'] = "Database error. Please try again later.";
        header("Location: login.php");
        exit();
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Check if password column is hashed or plain text
        // Assuming password is hashed with password_hash()
        if (password_verify($password, $user['password'])) {
            // Strengthen session
            session_regenerate_id(true);

            // Support different DB schemas (id vs CustomerID; Name/Email case)
            $customerId = $user['CustomerID'] ?? $user['id'] ?? $user['Id'] ?? null;
            $customerEmail = $user['Email'] ?? $user['email'] ?? '';
            $customerName = $user['Name'] ?? $user['name'] ?? '';

            // Set session keys used across the app
            $_SESSION['user_id'] = $customerId;           // generic
            $_SESSION['CustId'] = $customerId;            // profile/navbar expects this
            $_SESSION['email']  = $customerEmail;
            $_SESSION['name']   = $customerName;

            // Unified payload and flag
            $_SESSION['customer'] = [
                'id'    => $customerId,
                'email' => $customerEmail,
                'name'  => $customerName,
            ];
            $_SESSION['is_logged_in'] = true;

            // Redirect to User-Interface/index.php (one level up from login/)
            header('Location: ../index.php');
            exit();
        } else {
            $_SESSION['errorUser'] = "Invalid password";
        }
    } else {
        $_SESSION['errorUser'] = "Email not found";
    }
    header("Location: login.php");
    exit();
}

if (isset($_POST['submitRegister'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $name = trim($_POST['name']);

    if (empty($email) || empty($password) || empty($name)) {
        $_SESSION['RegistererrorUser'] = "All fields are required.";
        header('Location: register.php');
        exit();
    }

    // Check if email already exists
    $sql = "SELECT email FROM customers WHERE email = ?";
    $stmt = db_mysqli()->prepare($sql);
    if (!$stmt) {
        $_SESSION['RegistererrorUser'] = "Database error. Please try again later.";
        header('Location: register.php');
        exit();
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['RegistererrorUser'] = "Email is already registered! Try with another email.";
        header('Location: register.php');
        exit();
    } else {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO customers (name, email, password, created_at) VALUES (?, ?, ?, NOW())";
        $stmt = db_mysqli()->prepare($sql);
        if (!$stmt) {
            $_SESSION['RegistererrorUser'] = "Database error. Please try again later.";
            header('Location: register.php');
            exit();
        }
        $stmt->bind_param("sss", $name, $email, $hashedPassword);
        $stmt->execute();

        $_SESSION['success'] = "Registration successful! Please login.";
        header('Location: login.php');
        exit();
    }
}
?>