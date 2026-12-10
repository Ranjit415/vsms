<?php
require_once 'helpers.php';
require_once 'esewa_config.php';
require_user();

$user_email = current_user();
$user_name = current_user_name();

if (isset($_SESSION['payment_notice'])) {
  $payment_notice = $_SESSION['payment_notice'];
  unset($_SESSION['payment_notice']);
} else {
  $payment_notice = '';
}

if(isset($_POST['book'])){
  $vehicle_no = esc($_POST['vehicle_no']);
  $phone_no = esc($_POST['phone_no']);
  $vehicle_type = esc($_POST['vehicle_type']);
  $service_type = esc($_POST['service_type']);
  $date = esc($_POST['date']);
  $pickup_drop = esc($_POST['pickup_drop']);
  $pickup_address = esc($_POST['pickup_address']);
  $pickup = ($pickup_drop == 'Yes') ? 1 : 0;
  $amount = esewa_amount_for_service($service_type);

  if(strtotime($date) < strtotime(date('Y-m-d'))){
    $error_msg = "X You cannot book for a past date!";
  } else {
    $service_result = q("SELECT id FROM services WHERE service_name='$service_type'");
    $service_data = mysqli_fetch_assoc($service_result);
    $service_id = isset($service_data['id']) ? (int)$service_data['id'] : 0;

    $count_result = q("SELECT COUNT(*) as total FROM bookings WHERE date='$date' AND service_type='$service_type' AND status!='Cancelled'");
    $count_data = mysqli_fetch_assoc($count_result);
    $booked_count = (int)($count_data['total'] ?? 0);

    $slots_result = q("SELECT slots_available FROM booking_slots WHERE slot_date='$date' AND service_id=$service_id");
    $slot_data = mysqli_fetch_assoc($slots_result);
    $slots_available = isset($slot_data['slots_available']) ? (int)$slot_data['slots_available'] : 0;

    if($slots_available == 0){
      $error_msg = "X No slots available for this service on the selected date.";
    } else if($booked_count >= $slots_available){
      $error_msg = "X All slots for this service on this date are full. Please select another date.";
    } else {
      $amount = esewa_amount_for_service($service_type);
      $insert_query = "INSERT INTO bookings(user, vehicle_model, vehicle_type, service_type, date, pickup_address, pickup_drop, status, amount, payment_status, vehicle_no, phone_no, pickup, user_email)
               VALUES(NULL, NULL, '$vehicle_type', '$service_type', '$date', '$pickup_address', '$pickup_drop', 'Pending', '$amount', 'unpaid', '$vehicle_no', '$phone_no', $pickup, '$user_email')";

      if(q($insert_query)){
        $booking_id = mysqli_insert_id($conn);
        $success_msg = "✔ Booking submitted successfully! Booking ID: #" . $booking_id . " Please pay via eSewa to confirm your service.";
      } else {
        $error_msg = "X Error creating booking. Please try again.";
      }
    }
  }
}

$service_check = q("SELECT COUNT(*) as total FROM services");
$service_count = mysqli_fetch_assoc($service_check);
if(($service_count['total'] ?? 0) == 0){
  $default_services = ['Oil Change', 'Brake Check', 'Full Service'];
  foreach($default_services as $default_service){
    $safe_service = esc($default_service);
    q("INSERT INTO services(service_name) VALUES('$safe_service')");
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
  <div class="logo"><a href="index.php">VSMS</a></div>
  <div class="nav-links">
    <a href="Home.html">Home</a>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="container">
  <div class="user-header">
    <div class="user-info">
      <h3>👋 Welcome, <?= $user_name ?>!</h3>
      <p>Email: <?= $user_email ?></p>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>

  <div class="stats">
    <div class="stat-card">
      <h4> Total Bookings</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings WHERE user_email='$user_email'")); ?></p>
    </div>
    <div class="stat-card">
      <h4>Pending</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings WHERE user_email='$user_email' AND status='Pending'")); ?></p>
    </div>
    <div class="stat-card">
      <h4> Completed</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings WHERE user_email='$user_email' AND status='Completed'")); ?></p>
    </div>
  </div>

  <?php if(!empty($payment_notice)) { ?>
    <div class="alert alert-success">
      <?= $payment_notice ?>
    </div>
  <?php } ?>

  <?php if(!empty($success_msg)) { ?>
    <div class="alert alert-success">
      <?= $success_msg ?>
    </div>
  <?php } ?>

  <?php if(!empty($error_msg)) { ?>
    <div class="alert alert-error">
      <?= $error_msg ?>
    </div>
  <?php } ?>

  <div class="section">
    <h3> Book a New Service</h3>

    <form method="post">
      <div class="booking-form">
        <div class="form-group">
          <label for="vehicle_no">Vehicle Number</label>
          <input id="vehicle_no" name="vehicle_no" placeholder="e.g., BA 23 PA 1234" required>
        </div>

        <div class="form-group">
          <label for="phone_no">Phone Number</label>
          <input id="phone_no" name="phone_no" placeholder="Your phone number (10 digits)" type="tel" pattern="[0-9]{10}" maxlength="10" required>
        </div>

        <div class="form-group">
          <label for="vehicle_type">Vehicle Type</label>
          <select id="vehicle_type" name="vehicle_type" required>
            <option disabled selected>Select Vehicle Type</option>
            <option value="2 Wheeler">2 Wheeler</option>
            <option value="4 Wheeler">4 Wheeler</option>
          </select>
        </div>

        <div class="form-group">
          <label for="service_type">Service Type</label>
          <select id="service_type" name="service_type" required>
            <option disabled selected>Select Service</option>
            <?php
              $services_result = q("SELECT * FROM services");
              while($service = mysqli_fetch_assoc($services_result)){
                $service_name = htmlspecialchars($service['service_name']);
                $service_price = number_format(esewa_amount_for_service($service['service_name']), 2);
            ?>
              <option value="<?= $service_name ?>"><?= $service_name ?> - NPR <?= $service_price ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="form-group full-width">
          <label for="date">Preferred Date</label>
          <select id="date" name="date" required>
            <option disabled selected>Select Service First</option>
          </select>
        </div>

        <div class="form-group full-width">
          <label for="pickup_drop">Pickup & Drop Service</label>
          <select id="pickup_drop" name="pickup_drop" required>
            <option disabled selected>Select Option</option>
            <option value="Yes">Yes, I need pickup & drop</option>
            <option value="No">No, I will drop off myself</option>
          </select>
        </div>

        <div class="form-group full-width">
          <label for="pickup_address">Pickup Address</label>
          <input type="text" id="pickup_address" name="pickup_address" placeholder="Enter your pickup address" style="display:none;">
        </div>

        <div class="form-group full-width">
          <button name="book">Submit Booking</button>
        </div>
      </div>
    </form>
  </div>

  <div class="section">
    <h3> My Bookings & Service Progress</h3>

    <div>
      <table>
        <tr>
          <th>Booking ID</th>
          <th>Vehicle Number</th>
          <th>Service Type</th>
          <th>Date</th>
          <th>Amount</th>
          <th>Pickup & Drop</th>
          <th>Status</th>
          <th>Payment</th>
        </tr>

        <?php
        $bookings_query = q("SELECT * FROM bookings WHERE user_email='$user_email' ORDER BY id DESC");

        if(mysqli_num_rows($bookings_query) == 0){
          echo "<tr><td colspan='8' class='text-center muted'>No bookings yet. Book your first service above!</td></tr>";
        } else {
          while($booking = mysqli_fetch_assoc($bookings_query)){
            $status = $booking['status'];
            $status_class = 'badge ' . strtolower(str_replace(" ", "", $status));
            $payment_status = $booking['payment_status'] ?? 'unpaid';
            $is_paid = strtolower($payment_status) === 'paid';
            $amount = isset($booking['amount']) ? number_format((float)$booking['amount'], 2) : '0.00';
            $pickup_label = isset($booking['pickup_drop']) ? $booking['pickup_drop'] : (($booking['pickup'] ?? 0) == 1 ? 'Yes' : 'No');
        ?>
        <tr>
          <td>#<?= $booking['id'] ?></td>
          <td><?= htmlspecialchars($booking['vehicle_no']) ?></td>
          <td><?= htmlspecialchars($booking['service_type']) ?></td>
          <td><?= htmlspecialchars($booking['date']) ?></td>
          <td>NPR <?= $amount ?></td>
          <td><?= htmlspecialchars($pickup_label) ?></td>
          <td><span class="<?= $status_class ?>"><?= $status ?></span></td>
          <td>
            <?php if($is_paid) { ?>
              <div class="badge paid">Paid</div>
            <?php } else { ?>
              <div class="badge unpaid">Not Paid</div>
              <a href="esewa_payment.php?booking_id=<?= $booking['id'] ?>" class="pay-btn">Pay with eSewa</a>
            <?php } ?>
          </td>
        </tr>
        <?php
          }
        }
        ?>
      </table>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const pickupSelect = document.getElementById('pickup_drop');
    const pickupInput = document.getElementById('pickup_address');
    const serviceSelect = document.getElementById('service_type');
    const dateSelect = document.getElementById('date');

    function loadDatesForService() {
      const selectedService = serviceSelect.value;

      if(!selectedService) {
        dateSelect.innerHTML = '<option disabled selected>Select Service First</option>';
        return;
      }

      fetch('get_available_slots.php?service=' + encodeURIComponent(selectedService))
        .then(response => response.json())
        .then(data => {
          let html = '<option disabled selected>Select Date</option>';

          if(data.length === 0) {
            html = '<option disabled>No slots available for this service</option>';
          } else {
            data.forEach(slot => {
              const slotsLeft = slot.slots_available - slot.booked_count;
              const disabled = slotsLeft <= 0 ? 'disabled' : '';
              html += `<option value="${slot.slot_date}" ${disabled}>${slot.slot_date} (${Math.max(0, slotsLeft)} slots left)</option>`;
            });
          }

          dateSelect.innerHTML = html;
        })
        .catch(error => console.error('Error loading slots:', error));
    }

    pickupSelect.addEventListener('change', function () {
      if(this.value === 'Yes'){
        pickupInput.style.display = 'block';
        pickupInput.required = true;
      } else {
        pickupInput.style.display = 'none';
        pickupInput.required = false;
      }
    });

    serviceSelect.addEventListener('change', loadDatesForService);
  });
</script>
</body>
</html>
