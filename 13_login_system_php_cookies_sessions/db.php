<?php
$conn = mysqli_connect("localhost", "root", "", "13_login_system");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>