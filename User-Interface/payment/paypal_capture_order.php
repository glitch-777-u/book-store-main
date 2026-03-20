<?php
require_once __DIR__ . '/lib/config_paypal.php';
header('Content-Type: application/json');

function getPaypalAccessToken() {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, PAYPAL_API_BASE . '/v1/oauth2/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, PAYPAL_CLIENT_ID . ':' . PAYPAL_SECRET);
    curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json', 'Accept-Language: en_US']);
    $resp = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($err) { http_response_code(500); echo json_encode(['error'=>$err]); exit; }
    $data = json_decode($resp, true);
    return $data['access_token'] ?? null;
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$orderID = $input['orderID'] ?? $input['token'] ?? null;
if (!$orderID) { http_response_code(400); echo json_encode(['error'=>'missing_orderID']); exit; }

$token = getPaypalAccessToken();
$ch = curl_init(PAYPAL_API_BASE . "/v2/checkout/orders/{$orderID}/capture");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $token"
]);
$resp = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);
if ($err) { http_response_code(500); echo json_encode(['error'=>$err]); exit; }

$data = json_decode($resp, true);

// verify captured currency is USD
$receivedCurrency = null;
$currency_ok = true;
if (!empty($data['purchase_units'])) {
    foreach ($data['purchase_units'] as $pu) {
        if (!empty($pu['payments']['captures'])) {
            foreach ($pu['payments']['captures'] as $cap) {
                $receivedCurrency = $cap['amount']['currency_code'] ?? null;
                if (strtoupper($receivedCurrency) !== 'USD') {
                    $currency_ok = false;
                    break 2;
                }
            }
        }
    }
}

if (!$currency_ok) {
    http_response_code(400);
    echo json_encode(['error'=>'invalid_currency','expected'=>'USD','received'=>$receivedCurrency]);
    exit;
}

// TODO: validate capture status and update your order DB here
echo json_encode($data);
?>