<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "5_student_crud";

$conn = mysqli_connect($host,$user,$password,$dbname);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

?>