<?php
require_once 'helpers.php';
require_admin();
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
</div>

<div class="container">
  <h2>🛠 Admin Dashboard</h2>


  <div class="admin-stats">
    <div class="stat-card">
      <h4> Total Bookings</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings")); ?></p>
    </div>
    <div class="stat-card">
      <h4> Paid</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings WHERE payment_status='paid'")); ?></p>
    </div>
    <div class="stat-card">
      <h4> Pending</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings WHERE status='Pending'")); ?></p>
    </div>
    <div class="stat-card">
      <h4>In Progress</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings WHERE status IN ('Accepted', 'Picked Up', 'In Service')")); ?></p>
    </div>
    <div class="stat-card">
      <h4> Completed</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings WHERE status='Completed'")); ?></p>
    </div>
    <div class="stat-card">
      <h4> Cancelled</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings WHERE status='Cancelled'")); ?></p>
    </div>
  </div>

  <div class="section">
    <h3> All Bookings Management</h3>
    <div class="bookings-table">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>User Name</th>
            <th>Phone No</th>
            <th>Vehicle</th>
            <th>Type</th>
            <th>Service</th>
            <th>Date</th>
            <th>Amount</th>
            <th>Payment</th>
            <th>Pickup & Drop</th>
            <th>Pickup Address</th>
            <th>Status</th>
            <th>Update</th>
            <th>Delete</th>
          </tr>
        </thead>
        <tbody>
    
    <?php
    $bookings_result = q("
        SELECT b.*, u.name as user_name 
        FROM bookings b 
        JOIN users u ON b.user_email = u.email 
        ORDER BY b.id DESC
    ");
    
    while($booking = mysqli_fetch_assoc($bookings_result)){
      $status_css_class = strtolower(str_replace(" ", "", $booking['status']));
      $payment_status = strtolower($booking['payment_status'] ?? 'unpaid');
      $amount = isset($booking['amount']) ? number_format((float)$booking['amount'], 2) : '0.00';
    ?>
    <tr>
      <td><strong>#<?= $booking['id'] ?></strong></td>
      <td><strong><?= $booking['user_name'] ?></strong></td>
      <td><?= $booking['phone_no'] ?></td>
      <td><code><?= $booking['vehicle_no'] ?></code></td>
      <td><span class="badge vehicle-type"><?= $booking['vehicle_type'] ?></span></td>
      <td><span class="badge service-type"><?= $booking['service_type'] ?></span></td>
      <td><span class="date-badge"><?= $booking['date'] ?></span></td>
      <td><strong>NPR <?= $amount ?></strong></td>
      <td>
        <?php if($payment_status === 'paid') { ?>
          <span class="badge paid">Paid</span>
        <?php } else { ?>
          <span class="badge unpaid">Not Paid</span>
        <?php } ?>
      </td>
      <td><span class="pickup-badge <?= ($booking['pickup_drop'] ?? (($booking['pickup'] ?? 0) == 1 ? 'Yes' : 'No')) === 'Yes' ? 'pickup-yes' : 'pickup-no' ?>"><?= $booking['pickup_drop'] ?? (($booking['pickup'] ?? 0) == 1 ? 'Yes' : 'No') ?></span></td>
      <td class="pickup-address"><?= ($booking['pickup_drop'] ?? (($booking['pickup'] ?? 0) == 1 ? 'Yes' : 'No')) === 'Yes' ? ($booking['pickup_address'] ?? '-') : '-' ?></td>
      <td><span class="badge <?= $status_css_class ?>"><?= $booking['status'] ?></span></td>

      <td>
        <form method="post" action="update_booking.php" class="status-form">
          <input type="hidden" name="id" value="<?= $booking['id'] ?>">
          <select name="status" class="status-select">
            <option <?= $booking['status']=='Pending'?'selected':'' ?>>Pending</option>
            <option <?= $booking['status']=='Accepted'?'selected':'' ?>>Accepted</option>
            <option <?= $booking['status']=='Picked Up'?'selected':'' ?>>Picked Up</option>
            <option <?= $booking['status']=='In Service'?'selected':'' ?>>In Service</option>
            <option <?= $booking['status']=='Completed'?'selected':'' ?>>Completed</option>
            <option <?= $booking['status']=='Dropped'?'selected':'' ?>>Dropped</option>
            <option <?= $booking['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
          </select>
          <button type="submit" class="update-btn">Update</button>
        </form>
      </td>
      <td class="text-center">
        <a href="delete_booking.php?id=<?= $booking['id'] ?>" onclick="return confirm('Delete booking #<?= $booking['id'] ?>?')" class="delete-btn">❌</a>
      </td>
    </tr>
    <?php } ?>

        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
