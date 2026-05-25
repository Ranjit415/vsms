<?php
$conn = mysqli_connect("localhost", "root", "", "vsms");

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
