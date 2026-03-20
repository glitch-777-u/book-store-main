<?php
// PayPal config — read credentials from environment (do NOT commit secrets)
define('PAYPAL_MODE', getenv('PAYPAL_MODE') ?: 'sandbox'); // 'live' for production
define('PAYPAL_CLIENT_ID', getenv('PAYPAL_CLIENT_ID') ?: getenv('PAYPAL_CLIENTID') ?: '');
/* Accept either PAYPAL_SECRET or PAYPAL_CLIENT_SECRET environment variable */
define('PAYPAL_SECRET', getenv('PAYPAL_SECRET') ?: getenv('PAYPAL_CLIENT_SECRET') ?: '');
if (PAYPAL_MODE === 'sandbox') {
    define('PAYPAL_API_BASE', 'https://api-m.sandbox.paypal.com');
} else {
    define('PAYPAL_API_BASE', 'https://api-m.paypal.com');
}
define('PAYPAL_ENABLED', true);
?>