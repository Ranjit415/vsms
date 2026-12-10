<?php
require_once 'helpers.php';
require_admin();

if(isset($_POST['add'])){
    $name = esc($_POST['service_name']);
    q("INSERT INTO services(service_name) VALUES('$name')");
}

if(isset($_GET['del'])){
    $id = intval($_GET['del']);
    q("DELETE FROM services WHERE id=$id");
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
</div>

<div class="container">
<h2>⚙ Manage Services</h2>

<form method="post">
<input name="service_name" placeholder="Add New Service">
<button name="add">Add Service</button>
</form>

<table>
<tr><th>ID</th><th>Service</th><th>Delete</th></tr>

<?php
$r = q("SELECT * FROM services");
while($s = mysqli_fetch_assoc($r)){
?>
<tr>
<td><?= $s['id'] ?></td>
<td><?= $s['service_name'] ?></td>
<td><a href="admin_services.php?del=<?= $s['id'] ?>">❌</a></td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>

