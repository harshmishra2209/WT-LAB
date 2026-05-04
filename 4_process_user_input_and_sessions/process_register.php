<?php

include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO Forms (name,email,password)
VALUES ('$name','$email','$password')";

if(mysqli_query($conn,$sql)){
    echo "Registration Successful";
}else{
    echo "Error: " . mysqli_error($conn);
}

?>