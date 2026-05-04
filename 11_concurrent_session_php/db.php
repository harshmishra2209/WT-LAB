<?php
$host = "localhost";
$username = "root";
$password = ""; 
$database = "11_concurrent_sessions";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>