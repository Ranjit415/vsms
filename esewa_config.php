<?php


define('ESEWA_MERCHANT_CODE', 'EPAYTEST');

define('ESEWA_FORM_URL', 'https://rc-epay.esewa.com.np/api/epay/main/v2/form');

function esewa_amount_for_service($service_name) {
    $normalized = strtolower(trim((string) $service_name));
    $normalized = preg_replace('/[^a-z0-9]+/', ' ', $normalized);
    $normalized = trim(preg_replace('/\s+/', ' ', $normalized));

    $service_map = [
        'basic service' => 1500,
        'standard service' => 1500,
        'regular service' => 1500,
        'general service' => 2000,
        'oil change' => 1500,
        'oil service' => 1500,
        'full service' => 3000,
        'premium service' => 3000,
        'major service' => 3000,
        'brake check' => 1200,
        'brake service' => 1200,
        'engine service' => 2500,
        'ac service' => 3500,
        'inspection' => 1800,
        'bike service' => 1400,
        'car service' => 2500,
    ];

    if (isset($service_map[$normalized])) {
        return (float) $service_map[$normalized];
    }

    foreach ($service_map as $key => $price) {
        if (strpos($normalized, $key) !== false) {
            return (float) $price;
        }
    }

    return 1500.00;
}

function esewa_signature_for($total_amount, $transaction_uuid, $product_code) {
    $message = 'total_amount=' . number_format((float) $total_amount, 2, '.', '')
        . ',transaction_uuid=' . $transaction_uuid
        . ',product_code=' . $product_code;

    return base64_encode(hash_hmac('sha256', $message, ESEWA_MERCHANT_SECRET, true));
}
