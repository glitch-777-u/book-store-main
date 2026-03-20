<?php
session_start();
require_once __DIR__ . '/../connection.php';
require_once __DIR__ . '/../logger.php'; // For logging

try {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        throw new Exception('Invalid CSRF token.');
    }

    // Verify payment confirmation
    if (!isset($_POST['payment_id']) || empty($_POST['payment_id'])) {
        throw new Exception('Invalid payment confirmation.');
    }

    $paymentId = $_POST['payment_id'];
    $userId = $_SESSION['user_id'];

    // Log payment attempt
    logEvent("Payment attempt - User: $userId, Payment ID: $paymentId");

    // Update order status to 'completed'
    $stmt = $db->prepare("
        UPDATE orders 
        SET status = 'completed', 
            payment_id = :payment_id
        WHERE user_id = :user_id 
        AND status = 'pending'
    ");
    $stmt->execute([
        ':payment_id' => $paymentId,
        ':user_id' => $userId
    ]);

    // Log successful payment
    logEvent("Payment success - User: $userId, Payment ID: $paymentId");

    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Payment completed successfully!'];
    header('Location: ../my_books.php');
    exit;

} catch (Exception $e) {
    // Log payment failure
    logEvent("Payment failure - User: $userId, Error: " . $e->getMessage());
    
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Payment processing failed: ' . $e->getMessage()];
    header('Location: ../checkout.php');
    exit;
}
