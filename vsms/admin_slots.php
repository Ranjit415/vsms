<?php
require_once 'helpers.php';
require_admin();

if(isset($_POST['add'])){
    $date = esc($_POST['date']);
    $service_id = intval($_POST['service_id']);
    $slots_available = intval($_POST['slots_available']) ?: 10;
    
   
    $check = q("SELECT id FROM booking_slots WHERE slot_date='$date' AND service_id=$service_id");
    if(mysqli_num_rows($check) > 0){
        q("UPDATE booking_slots SET slots_available=$slots_available WHERE slot_date='$date' AND service_id=$service_id");
    } else {
        q("INSERT INTO booking_slots(slot_date, service_id, slots_available) VALUES('$date', $service_id, $slots_available)");
    }
}

if(isset($_GET['del'])){
    $slot_id = intval($_GET['del']);
    q("DELETE FROM booking_slots WHERE id=$slot_id");
}
?>

<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>

<div class="navbar">
  <a href="admin_dashboard.php">Dashboard</a>
  <a href="admin_services.php">Services</a>
  <a href="admin_slots.php">Slots</a>
  <a href="admin_users.php">Users</a>
  <a href="logout.php">Logout</a>
</div><div class="container">
<h2> Manage Booking Slots</h2>

<form method="post">
<select name="service_id" required>
    <option value="">Select Service</option>
    <?php
    $services_result = q("SELECT * FROM services");
    while($service = mysqli_fetch_assoc($services_result)){
        echo "<option value='{$service['id']}'>{$service['service_name']}</option>";
    }
    ?>
</select>
<input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
<input type="number" name="slots_available" placeholder="Slots Available" value="10" min="1" required>
<button name="add">Add Slots</button>
</form>

<table>
<tr><th>ID</th><th>Service</th><th>Date</th><th>Slots Available</th><th>Slots Left</th><th>Delete</th></tr>

<?php

$slots_result = q("SELECT bs.*, s.service_name FROM booking_slots bs LEFT JOIN services s ON bs.service_id = s.id WHERE bs.slot_date >= CURDATE() ORDER BY bs.slot_date ASC");
while($slot = mysqli_fetch_assoc($slots_result)){
    $slot_date = $slot['slot_date'];
    $service_id = $slot['service_id'];
    $slots_available = $slot['slots_available'] ?? 10;
    $service_name = $slot['service_name'] ?? 'N/A';
 
    $count_result = q("SELECT COUNT(*) as total FROM bookings WHERE date='$slot_date' AND service_type='$service_name' AND status!='Cancelled'");
    $count_data = mysqli_fetch_assoc($count_result);
    $booked_count = $count_data['total'];

    $slots_left = $slots_available - $booked_count;
    if($slots_left < 0) $slots_left = 0;
?>
<tr>
<td><?= $slot['id'] ?></td>
<td><?= $service_name ?></td>
<td><?= $slot_date ?></td>
<td class="text-center"><?= $slots_available ?></td>
<td class="text-center"><?= $slots_left ?></td>
<td><a href="admin_slots.php?del=<?= $slot['id'] ?>">X</a></td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>


