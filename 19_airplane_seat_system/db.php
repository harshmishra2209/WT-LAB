<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "airplane_seat_system_19"; // make sure this DB exists

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>