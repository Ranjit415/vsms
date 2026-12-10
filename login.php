<?php
require_once 'helpers.php';


if(isset($_POST['user_login'])){
  $email = esc($_POST['user_email']);
  $password = $_POST['user_password'];
  

  $password_hashed = md5($password);
  $user_query = q("SELECT * FROM users WHERE email='$email' AND password='$password_hashed'");
  
  if(mysqli_num_rows($user_query) > 0){
  
    $user_data = mysqli_fetch_assoc($user_query);
    $_SESSION['user'] = $email;
    $_SESSION['user_name'] = $user_data['name'];
    header("Location: user_dashboard.php");
    exit;
  } else {
    $user_login_error = "X Invalid email or password!";
  }
}


if(isset($_POST['admin_login'])){
  $admin_user = $_POST['admin_user'];
  $admin_pass = $_POST['admin_pass'];
  

  if($admin_user == "admin" && $admin_pass == "admin"){
    $_SESSION['admin'] = true;
    header("Location: admin_dashboard.php");
    exit;
  } else {
    $admin_login_error = "X Invalid admin credentials!";
  }
}

if(isset($_SESSION['user'])){
  header("Location: user_dashboard.php");
  exit;
}
if(isset($_SESSION['admin'])){
  header("Location: admin_dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style.css">
  <style>
    body { background: url('https://images.unsplash.com/photo-1625047509168-a7026f36de04?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80') no-repeat center center fixed; background-size: cover; }
  </style>
</head>
<body>

<div class="navbar">
  <div class="logo"><a href="home.html">VSMS</a></div>
  <div class="nav-links">
    <a href="home.html">Home</a>
  </div>
</div>

<div class="login-container">
  <h2 class="text-center"> Login</h2>
  
  <div class="tabs">
    <button class="tab-btn active" onclick="switchTab('user')">User Login</button>
    <button class="tab-btn" onclick="switchTab('admin')">Admin Login</button>
  </div>

  <div id="user" class="tab-content active">
    <h3>User Login</h3>
    <?php if(isset($user_login_error)) echo "<p class='error'>" . $user_login_error . "</p>"; ?>
    
    <form method="post">
      <input type="email" name="user_email" placeholder="Email Address" required>
      <input type="password" name="user_password" placeholder="Password" required>
      <button type="submit" name="user_login">Login</button>
    </form>
    
    <p class="text-center small">
      Don't have an account? Contact your admin to create one.
    </p>
  </div>

  <div id="admin" class="tab-content">
    <h3>Admin Login</h3>
    <?php if(isset($admin_login_error)) echo "<p class='error'>" . $admin_login_error . "</p>"; ?>
    
    <form method="post">
      <input type="text" name="admin_user" placeholder="Admin Username" required>
      <input type="password" name="admin_pass" placeholder="Admin Password" required>
      <button type="submit" name="admin_login">Login</button>
    </form>
  </div>

</div>

<a href="home.html" class="back-link">← Back to Home</a>

<script>
function switchTab(tabName){
  const all_tabs = document.querySelectorAll('.tab-content');
  all_tabs.forEach(tab => tab.classList.remove('active'));

  const all_btns = document.querySelectorAll('.tab-btn');
  all_btns.forEach(btn => btn.classList.remove('active'));
  
  document.getElementById(tabName).classList.add('active');
  
  event.target.classList.add('active');
}
</script>

</body>
</html>
