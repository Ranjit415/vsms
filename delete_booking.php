<?php
require_once 'helpers.php';
require_admin();


$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($booking_id > 0){
  q("DELETE FROM bookings WHERE id=$booking_id");
}

header("Location: admin_dashboard.php");
exit;
?>