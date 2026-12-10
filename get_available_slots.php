<?php
require_once 'helpers.php';

header('Content-Type: application/json');

if(!isset($_GET['service'])){
    echo json_encode([]);
    exit;
}

$service_name = esc($_GET['service']);


$service_result = q("SELECT id FROM services WHERE service_name='$service_name'");
$service_data = mysqli_fetch_assoc($service_result);

if(!$service_data){
    echo json_encode([]);
    exit;
}

$service_id = $service_data['id'];


$slots_result = q("SELECT * FROM booking_slots WHERE service_id=$service_id AND slot_date >= CURDATE() ORDER BY slot_date ASC");

$slots = [];
while($slot = mysqli_fetch_assoc($slots_result)){
    $slot_date = $slot['slot_date'];
    $slots_available = $slot['slots_available'];
    
  
    $count_result = q("SELECT COUNT(*) as total FROM bookings WHERE date='$slot_date' AND service_type='$service_name' AND status!='Cancelled'");
    $count_data = mysqli_fetch_assoc($count_result);
    $booked_count = $count_data['total'];
    
    $slots[] = [
        'id' => $slot['id'],
        'slot_date' => $slot_date,
        'slots_available' => $slots_available,
        'booked_count' => $booked_count
    ];
}

echo json_encode($slots);
?>
