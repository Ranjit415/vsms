<?php
require_once __DIR__ . '/helpers.php';
require_user();

$booking_id = isset($_GET['booking_id']) ? (int) $_GET['booking_id'] : 0;
if ($booking_id > 0) {
    q("UPDATE bookings SET payment_status = 'failed' WHERE id = $booking_id AND user_email = '" . current_user() . "'");
}

$_SESSION['payment_notice'] = 'X Payment was cancelled or failed. You can retry from your dashboard.';
header('Location: user_dashboard.php');
exit;
