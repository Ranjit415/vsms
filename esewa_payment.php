<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/esewa_config.php';
require_user();

$user_email = current_user();
$booking_id = isset($_GET['booking_id']) ? (int) $_GET['booking_id'] : 0;

if ($booking_id <= 0) {
    header('Location: user_dashboard.php');
    exit;
}

$booking_result = q("SELECT * FROM bookings WHERE id = $booking_id AND user_email = '$user_email'");
if (mysqli_num_rows($booking_result) === 0) {
    header('Location: user_dashboard.php');
    exit;
}

$booking = mysqli_fetch_assoc($booking_result);
if (($booking['payment_status'] ?? 'unpaid') === 'paid') {
    $_SESSION['payment_notice'] = ' This booking has already been paid.';
    header('Location: user_dashboard.php');
    exit;
}

$amount = isset($booking['amount']) && (float) $booking['amount'] > 0
    ? (float) $booking['amount']
    : esewa_amount_for_service($booking['service_type'] ?? 'General Service');

$transaction_uuid = 'VSMS-' . $booking_id . '-' . time() . '-' . bin2hex(random_bytes(4));
$q = "UPDATE bookings SET transaction_uuid = '$transaction_uuid' WHERE id = $booking_id AND user_email = '$user_email'";
q($q);

$success_url = 'http://localhost/project1/esewa_success.php?booking_id=' . $booking_id . '&amt=' . number_format($amount, 2, '.', '');
$failure_url = 'http://localhost/project1/esewa_failure.php?booking_id=' . $booking_id;
$signed_field_names = 'total_amount,transaction_uuid,product_code';
$signature = esewa_signature_for($amount, $transaction_uuid, ESEWA_MERCHANT_CODE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>eSewa Payment</title>
    <style>
        body { font-family: Arial, sans-serif; display: grid; place-items: center; min-height: 100vh; background: #f4f7fb; margin: 0; }
        .payment-box { background: #fff; padding: 30px; border-radius: 14px; box-shadow: 0 12px 30px rgba(0,0,0,0.08); width: min(480px, 92vw); }
        .payment-box h2 { margin-top: 0; }
        .meta { margin: 14px 0; color: #444; }
        .spinner { margin-top: 18px; color: #2d3748; font-size: 14px; }
    </style>
</head>
<body>
    <div class="payment-box">
        <h2>Redirecting to eSewa</h2>
        <div class="meta"><strong>Booking ID:</strong> #<?= $booking_id ?></div>
        <div class="meta"><strong>Amount:</strong> NPR <?= number_format($amount, 2) ?></div>
        <div class="spinner">Please wait while we redirect you to the secure payment page...</div>

        <form id="esewaForm" action="<?= ESEWA_FORM_URL ?>" method="POST">
            <input type="hidden" name="amount" value="<?= number_format($amount, 2, '.', '') ?>">
            <input type="hidden" name="tax_amount" value="0">
            <input type="hidden" name="total_amount" value="<?= number_format($amount, 2, '.', '') ?>">
            <input type="hidden" name="transaction_uuid" value="<?= $transaction_uuid ?>">
            <input type="hidden" name="product_code" value="<?= ESEWA_MERCHANT_CODE ?>">
            <input type="hidden" name="product_service_charge" value="0">
            <input type="hidden" name="product_delivery_charge" value="0">
            <input type="hidden" name="success_url" value="<?= $success_url ?>">
            <input type="hidden" name="failure_url" value="<?= $failure_url ?>">
            <input type="hidden" name="signed_field_names" value="<?= $signed_field_names ?>">
            <input type="hidden" name="signature" value="<?= $signature ?>">
        </form>
    </div>

    <script>
        document.getElementById('esewaForm').submit();
    </script>
</body>
</html>
