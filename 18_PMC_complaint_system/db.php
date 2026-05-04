<?php
$conn = new mysqli("localhost", "root", "", "pmc_complaint_18");

if ($conn-> connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>