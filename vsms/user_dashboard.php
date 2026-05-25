<?php
require_once 'helpers.php';
require_user();
$user_email = current_user();
$user_name = current_user_name();
if(isset($_POST['book'])){
  $vehicle_no = esc($_POST['vehicle_no']);
  $phone_no = esc($_POST['phone_no']);
  $vehicle_type = esc($_POST['vehicle_type']);
  $service_type = esc($_POST['service_type']);
  $date = esc($_POST['date']);
  $pickup_drop = esc($_POST['pickup_drop']); 
  $pickup_address = esc($_POST['pickup_address']);
  $pickup = ($pickup_drop == 'Yes') ? 1 : 0;

  if(strtotime($date) < strtotime(date('Y-m-d'))){
    $error_msg = "You cannot book for a past date!";
  } else {
    $user_booking_check = q("SELECT id FROM bookings WHERE user_email='$user_email' AND date='$date' AND service_type='$service_type' AND status!='Cancelled'");
    
    if(mysqli_num_rows($user_booking_check) > 0){
      $error_msg = "You already have a booking for this service on this date!";
    } else {
      
      $service_result = q("SELECT id FROM services WHERE service_name='$service_type'");
      $service_data = mysqli_fetch_assoc($service_result);
      $service_id = $service_data['id'];

      $count_result = q("SELECT COUNT(*) as total FROM bookings WHERE date='$date' AND service_type='$service_type' AND status!='Cancelled'");
      $count_data = mysqli_fetch_assoc($count_result);
      $booked_count = $count_data['total'];

      $slots_result = q("SELECT slots_available FROM booking_slots WHERE slot_date='$date' AND service_id=$service_id");
      $slot_data = mysqli_fetch_assoc($slots_result);
      $slots_available = isset($slot_data['slots_available']) ? $slot_data['slots_available'] : 0; 
      
      if($slots_available == 0){
        $error_msg = " No slots available for this service on the selected date.";
      } else if($booked_count >= $slots_available){
        $error_msg = " All slots for this service on this date are now full. Please select another date.";
      } else {
        
        $insert_query = "INSERT INTO bookings(user, vehicle_model, vehicle_type, service_type, date, pickup_address, status, vehicle_no, phone_no, pickup, pickup_drop, user_email) 
                 VALUES(NULL, NULL, '$vehicle_type', '$service_type', '$date', '$pickup_address', 'Pending', '$vehicle_no', '$phone_no', $pickup, '$pickup_drop', '$user_email')";

        if(q($insert_query)){
          $booking_id = mysqli_insert_id($conn);
          
          
          $success_msg = "Booking submitted successfully! Booking ID: #" . $booking_id;
        } else {
          $error_msg = "Error creating booking. Please try again.";
        }
      }
    }
  }
}



?>

<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
  <div class="logo"><a href="index.php">VSMS</a></div>
 
</div>

<div class="container">
  
  <div class="user-header">
    <div class="user-info">
      <h3>Welcome, <?= $user_name ?>!</h3>
      <p>Email: <?= $user_email ?></p>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>


  <div class="stats">
    <div class="stat-card">
      <h4>Total Bookings</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings WHERE user_email='$user_email'")); ?></p>
    </div>
    <div class="stat-card">
      <h4>Pending</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings WHERE user_email='$user_email' AND status='Pending'")); ?></p>
    </div>
    <div class="stat-card">
      <h4>Completed</h4>
      <p><?php echo mysqli_num_rows(q("SELECT * FROM bookings WHERE user_email='$user_email' AND status='Completed'")); ?></p>
    </div>
  </div>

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
    <h3>Book a New Service</h3>
    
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
          ?>
            <option><?= $service['service_name'] ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="form-group full-width">
        <label for="date">Preferred Date</label>
        <select id="date" name="date" required>
          <option disabled selected>Select Date</option>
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
<script>
document.addEventListener('DOMContentLoaded', function(){
    const pickupSelect = document.getElementById('pickup_drop');
    const pickupInput = document.getElementById('pickup_address');

    pickupSelect.addEventListener('change', function(){
        if(this.value === 'Yes'){
            pickupInput.style.display = 'block';
            pickupInput.required = true;
        } else {
            pickupInput.style.display = 'none';
            pickupInput.required = false;
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const serviceSelect = document.getElementById('service_type');
    const dateSelect = document.getElementById('date');
    const bookingForm = document.querySelector('form');

   
    function loadDatesForService() {
        const selectedService = serviceSelect.value;
        
        if (!selectedService) {
            dateSelect.innerHTML = '<option disabled selected>Select Service First</option>';
            dateSelect.value = '';
            return;
        }

     
        fetch('get_available_slots.php?service=' + encodeURIComponent(selectedService))
            .then(response => response.json())
            .then(data => {
                let html = '<option disabled selected>Select Date</option>';
                
                if (data.length === 0) {
                    html = '<option disabled>No slots available for this service</option>';
                } else {
                    data.forEach(slot => {
                        const slotsLeft = slot.slots_available - slot.booked_count;
                        const disabled = slotsLeft <= 0 ? 'disabled' : '';
                        const slotText = slotsLeft > 0 ? `${slot.slot_date} (${slotsLeft} slot${slotsLeft > 1 ? 's' : ''} left)` : `${slot.slot_date} (FULL)`;
                        html += `<option value="${slot.slot_date}" ${disabled}>
                            ${slotText}
                        </option>`;
                    });
                }
                
                dateSelect.innerHTML = html;
                dateSelect.value = '';
            })
            .catch(error => console.error('Error loading slots:', error));
    }

    bookingForm.addEventListener('submit', function(e) {
        const selectedDate = dateSelect.value;
        const selectedDateOption = dateSelect.querySelector(`option[value="${selectedDate}"]`);
        
        if (!selectedDate || !selectedDateOption) {
            e.preventDefault();
            alert(' Please select a valid date from the dropdown!');
            return false;
        }
        
        if (selectedDateOption.hasAttribute('disabled')) {
            e.preventDefault();
            alert(' This date slot is no longer available! Please select another date.');
            dateSelect.value = '';
            return false;
        }
    });

    serviceSelect.addEventListener('change', loadDatesForService);
});
</script>

  <div class="section">
    <h3>My Bookings & Service Progress</h3>
    
    <div>
      <table>
        <tr>
          <th>Booking ID</th>
          <th>Vehicle Number</th>
          <th>Service Type</th>
          <th>Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
        
        <?php

        $bookings_query = q("SELECT * FROM bookings WHERE user_email='$user_email' ORDER BY id DESC");
        
        if(mysqli_num_rows($bookings_query) == 0){
          echo "<tr><td colspan='6' class='text-center muted'>No bookings yet. Book your first service above!</td></tr>";
        } else {
          while($booking = mysqli_fetch_assoc($bookings_query)){
            $status = isset($booking['status']) ? $booking['status'] : 'Pending';
            $status_class = 'badge ' . strtolower(str_replace(" ", "", $status));
        ?>
        <tr>
          <td>#<?= $booking['id'] ?></td>
          <td><?= isset($booking['vehicle_no']) ? $booking['vehicle_no'] : 'N/A' ?></td>
          <td><?= isset($booking['service_type']) ? $booking['service_type'] : 'N/A' ?></td>
          <td><?= isset($booking['date']) ? $booking['date'] : 'N/A' ?></td>
          <td><span class="<?= $status_class ?>"><?= $status ?></span></td>
          <td>
            <span style="color: #666; font-style: italic;">No actions available</span>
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




</body>
</html>
