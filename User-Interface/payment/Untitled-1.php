<?php
header('Content-Type: application/json');
echo json_encode([
  'PAYPAL_CLIENT_ID' => getenv('PAYPAL_CLIENT_ID') ?: null,
  'PAYPAL_SECRET'    => getenv('PAYPAL_SECRET') ?: null,
  'PAYPAL_API_BASE'  => defined('PAYPAL_API_BASE') ? PAYPAL_API_BASE : getenv('PAYPAL_API_BASE')
]);