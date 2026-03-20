<?php
require_once __DIR__ . '/lib/config_paypal.php';
header('Content-Type: application/json');

// Start session to allow cart fallback computation
session_start();

// Validate credentials early
if (empty(PAYPAL_CLIENT_ID) || empty(PAYPAL_SECRET)) {
    http_response_code(500);
    echo json_encode([
        'error' => 'missing_paypal_credentials',
        'message' => 'PAYPAL_CLIENT_ID or PAYPAL_SECRET (or PAYPAL_CLIENT_SECRET) not set in environment.',
        'env_sample' => ['PAYPAL_CLIENT_ID' => getenv('PAYPAL_CLIENT_ID') ?: null, 'PAYPAL_CLIENT_SECRET' => getenv('PAYPAL_CLIENT_SECRET') ?: null, 'PAYPAL_SECRET' => getenv('PAYPAL_SECRET') ?: null]
    ]);
    exit;
}

function getPaypalAccessToken() {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, PAYPAL_API_BASE . '/v1/oauth2/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, PAYPAL_CLIENT_ID . ':' . PAYPAL_SECRET);
    curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json', 'Accept-Language: en_US']);
    $resp = curl_exec($ch);
    $err = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($err) { http_response_code(500); echo json_encode(['error'=>$err]); exit; }
    $data = json_decode($resp, true);
    if (!$data || empty($data['access_token'])) {
        // include PayPal error details if present
        http_response_code(500);
        echo json_encode(['error'=>'no_token','http_code'=>$httpCode,'response'=>$data ?: $resp]);
        exit;
    }
    return $data['access_token'] ?? null;
}

// Helper: compute total from current user's cart (same logic as cart.php)
function computeCartTotalFromSession() {
    if (empty($_SESSION['CustId'])) {
        return null;
    }
    try {
        $db = new PDO('mysql:host=localhost;dbname=bookstore;charset=utf8','root','');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (Exception $e) {
        return null;
    }

    $cid = (int)$_SESSION['CustId'];
    $subTotal = 0.0;
    $quan = 0;
    $taxPerItem = 10; // match cart.php


    $stmt = $db->prepare(
        "
        SELECT (product.price * cart.Quantity) AS totalAmount, cart.Quantity AS Quantity
        FROM cart
        LEFT JOIN product ON cart.Pid = product.id
        WHERE cart.Cid = ?
    ");
    $stmt->execute([$cid]);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $subTotal += (float)($row['totalAmount'] ?? 0);
        $quan += (int)($row['Quantity'] ?? 0);
    }

    $total = $subTotal + ($taxPerItem * $quan);
    return [
        'total' => $total,
        'subtotal' => $subTotal,
        'quantity' => $quan,
        'tax_per_item' => $taxPerItem,
        'currency' => 'USD' // adjust if you support other currencies
    ];
}

// Accept JSON body, form-POST, or query-string
$input = json_decode(file_get_contents('php://input'), true) ?: [];
if (empty($input) && !empty($_POST)) { $input = $_POST; }
if (empty($input) && !empty($_GET)) { $input = $_GET; }

// Normalize and validate amount
$rawAmount = $input['amount'] ?? $input['TXN_AMOUNT'] ?? null;

// If amount is provided as a string like "1,234.56" or "$1,234.56", clean it.
if (is_string($rawAmount)) {
    $clean = str_replace([',', ' ', '$', '€', '£', "\u{00A0}"], ['', '', '', '', '', ''], $rawAmount);
    $clean = preg_replace('/[^\d\.\-]/', '', $clean);
    $amountFloat = (float) $clean;
} else {
    $amountFloat = (float) ($rawAmount ?? 0);
}

// Currency default
$currency = strtoupper($input['currency'] ?? 'USD');

// Fallback: compute from cart if amount missing/invalid
if ($amountFloat <= 0.0) {
    $fallback = computeCartTotalFromSession();
    if ($fallback && $fallback['total'] > 0) {
        $amountFloat = (float)$fallback['total'];
        // If client didn’t specify currency, use fallback currency
        $currency = strtoupper($input['currency'] ?? $fallback['currency'] ?? 'USD');
        $amountSource = 'computed_from_cart';
    } else {
        http_response_code(400);
        echo json_encode([
            'error' => 'invalid_amount',
            'message' => 'Amount must be greater than zero and no cart total could be computed.',
            'received_amount_raw' => $rawAmount,
            'parsed_amount_float' => $amountFloat,
            'input' => $input
        ]);
        exit;
    }
}

// common zero-decimal currencies (not exhaustive)
$noDecimalCurrencies = ['JPY','HUF','CLP','VND','KRW','ISK'];
if (in_array($currency, $noDecimalCurrencies, true)) {
    $amount = number_format($amountFloat, 0, '.', '');
} else {
    $amount = number_format($amountFloat, 2, '.', '');
}

$return_url = $input['return_url'] ?? (isset($_SERVER['HTTP_HOST']) ? "http://{$_SERVER['HTTP_HOST']}/User-Interface/payment/paypal_capture_order.php" : '');
$cancel_url = $input['cancel_url'] ?? (isset($_SERVER['HTTP_HOST']) ? "http://{$_SERVER['HTTP_HOST']}/" : '');

$token = getPaypalAccessToken();
if (!$token) { http_response_code(500); echo json_encode(['error'=>'no_token']); exit; }

$orderPayload = [
    'intent' => 'CAPTURE',
    'purchase_units' => [[
        'amount' => ['currency_code' => $currency, 'value' => $amount]
    ]],
    'application_context' => [
        'return_url' => $return_url,
        'cancel_url' => $cancel_url
    ]
];

$ch = curl_init(PAYPAL_API_BASE . '/v2/checkout/orders');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($orderPayload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $token"
]);
$resp = curl_exec($ch);
$err = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
if ($err) { http_response_code(500); echo json_encode(['error'=>$err]); exit; }

$data = json_decode($resp, true);
// If PayPal returns 422 (unprocessable entity), surface details for debugging
if ($httpCode === 422) {
    http_response_code(422);
    echo json_encode([
        'orderID' => $data['id'] ?? null,
        'approveLink' => null,
        'raw' => $data,
        'message' => $data['message'] ?? 'Unprocessable Entity from PayPal',
        'debug_id' => $data['debug_id'] ?? null,
        'details' => $data['details'] ?? null
    ]);
    exit;
}

$approveLink = null;
if (!empty($data['links'])) {
    foreach ($data['links'] as $l) {
        if ($l['rel'] === 'approve') { $approveLink = $l['href']; break; }
    }
}

echo json_encode([
    'orderID' => $data['id'] ?? null,
    'approveLink' => $approveLink,
    'raw' => $data,
    // Optional for debugging:
    'amount' => $amount,
    'currency' => $currency,
    'amount_source' => $amountSource ?? (isset($rawAmount) ? 'client' : 'unknown')
]);
?>