<?php
require_once __DIR__ . '/helpers.php';
require_user();

$booking_id = isset($_GET['booking_id']) ? (int) $_GET['booking_id'] : 0;
if ($booking_id <= 0 && isset($_GET['oid']) && is_numeric($_GET['oid'])) {
    $booking_id = (int) $_GET['oid'];
}

$amount = 0.0;
foreach (['amt', 'amount', 'total_amount'] as $key) {
    if (isset($_GET[$key])) {
        $amount = (float) $_GET[$key];
        break;
    }
}

$status = strtolower((string) ($_GET['status'] ?? ''));
$code = (string) ($_GET['code'] ?? '');
$success_ok = ($status === 'success') || ($code === '0') || ($code === 'success');

if ($booking_id > 0) {
    $booking_result = q("SELECT * FROM bookings WHERE id = $booking_id AND user_email = '" . current_user() . "'");
    if (mysqli_num_rows($booking_result) > 0) {
        $booking = mysqli_fetch_assoc($booking_result);
        $expected_amount = isset($booking['amount']) && (float) $booking['amount'] > 0 ? (float) $booking['amount'] : 0;

        if ($success_ok || $amount > 0) {
            $amount_matches = ($expected_amount <= 0) || ($amount <= 0) || abs($amount - $expected_amount) < 0.01;

            if ($amount_matches) {
                q("UPDATE bookings SET payment_status = 'paid', paid_at = NOW() WHERE id = $booking_id");
                $_SESSION['payment_notice'] = '✅ Payment successful. Your booking is confirmed.';
                header('Location: user_dashboard.php');
                exit;
            }
        }
    }
}

$_SESSION['payment_notice'] = '⚠️ Payment response is incomplete or invalid. Please contact support.';
header('Location: user_dashboard.php');
exit;
