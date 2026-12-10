<?php
require_once 'helpers.php';
require_admin();

if(!isset($_POST['id']) || !isset($_POST['status'])){
    header("Location: admin_dashboard.php");
    exit;
}

$id = intval($_POST['id']);
$status = esc($_POST['status']);

q("UPDATE bookings SET status='$status' WHERE id=$id");

header("Location: admin_dashboard.php");
exit;
?>
