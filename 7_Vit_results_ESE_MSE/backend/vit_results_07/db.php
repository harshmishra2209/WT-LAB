<?php
$conn = new mysqli("localhost", "root", "", "vit_results_07");

if ($conn->connect_error) {
    die("Connection failed");
}
?>