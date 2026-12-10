<?php
require_once 'helpers.php';
require_admin();


if(isset($_POST['add_user'])){
  $name = esc($_POST['user_name']);
  $email = esc($_POST['user_email']);
  $password_hashed = md5(esc($_POST['user_password']));

  $exists = q("SELECT 1 FROM users WHERE email='$email'");
  if(mysqli_num_rows($exists)) $add_error = "X Email already registered!";
  else if(q("INSERT INTO users(name,email,password) VALUES('$name','$email','$password_hashed')")) $add_success = "✔ User added successfully!";
  else $add_error = "X Error adding user.";
}

if(isset($_GET['del'])){
  $user_id = intval($_GET['del']);
  $u = q("SELECT email FROM users WHERE id=$user_id");
  if(mysqli_num_rows($u)){
    $ue = mysqli_fetch_assoc($u)['email'];

    q("DELETE FROM bookings WHERE user_email='$ue'");
    q("DELETE FROM users WHERE id=$user_id");
    $delete_success = "✔ User and their bookings deleted!";
  } else {
    $delete_success = "X User not found.";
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
  <a href="admin_dashboard.php">Dashboard</a>
  <a href="admin_services.php">Services</a>
  <a href="admin_slots.php">Slots</a>
  <a href="admin_users.php">Users</a>
  <a href="logout.php">Logout</a>
</div>

<div class="container">
  <h2>👥 Manage Users</h2>

  <?php if(!empty($add_success)) echo "<div class='alert alert-success'>$add_success</div>"; ?>
  <?php if(!empty($add_error)) echo "<div class='alert alert-error'>$add_error</div>"; ?>
  <?php if(!empty($delete_success)) echo "<div class='alert alert-success'>$delete_success</div>"; ?>

  <h3>➕ Add New User</h3>
  
  <form method="post" class="form-medium">
    <input type="text" name="user_name" placeholder="Full Name" pattern="[a-zA-Z ]{2,100}" title="Please enter a valid name (2-100 characters)" required>
    <input type="email" name="user_email" placeholder="Email Address" required>
    <input type="password" name="user_password" placeholder="Password" required>
    <button type="submit" name="add_user">Add User</button>
  </form>

  <hr class="hr-margin">

  <h3>📋 All Users</h3>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Bookings</th>
      <th>Delete</th>
    </tr>

    <?php
    $users_query = q("SELECT u.id, u.name, u.email, COUNT(b.id) as booking_count FROM users u LEFT JOIN bookings b ON u.email = b.user_email GROUP BY u.id, u.name, u.email ORDER BY u.id DESC");
    
    if(mysqli_num_rows($users_query) == 0){
      echo "<tr><td colspan='5' class='text-center muted'>No users found.</td></tr>";
    } else {
      while($user = mysqli_fetch_assoc($users_query)){
    ?>
    <tr>
      <td><?= $user['id'] ?></td>
      <td><?= $user['name'] ?></td>
      <td><?= $user['email'] ?></td>
      <td class="text-center"><?= $user['booking_count'] ?></td>
      <td class="text-center">
        <a href="admin_users.php?del=<?= $user['id'] ?>" onclick="return confirm('Delete user <?= $user['name'] ?> and all their bookings?')">❌</a>
      </td>
    </tr>
    <?php 
      }
    }
    ?>
  </table>

</div>

</body>
</html>
