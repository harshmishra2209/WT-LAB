<?php
include "db.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"));

if (!$data) {
    echo "No data received";
    exit();
}

$sql = "INSERT INTO students 
(name, course, 
sub1_mse, sub1_ese, 
sub2_mse, sub2_ese, 
sub3_mse, sub3_ese, 
sub4_mse, sub4_ese) 
VALUES (
'$data->name', '$data->course',
$data->sub1_mse, $data->sub1_ese,
$data->sub2_mse, $data->sub2_ese,
$data->sub3_mse, $data->sub3_ese,
$data->sub4_mse, $data->sub4_ese
)";

if ($conn->query($sql)) {
    echo "Saved";
} else {
    echo "Error: " . $conn->error;
}
?>