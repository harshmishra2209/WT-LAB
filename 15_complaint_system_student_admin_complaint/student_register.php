<?php
require 'db.php';

if(isset($_POST['register'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  mysqli_query($conn, "INSERT INTO students (email, password) VALUES ('$email', '$password')");
  echo "Registered successfully";
  header("Location: student_login.php");
  exit();
}
?>

<form method="post">
  Email: <input type="email" name="email"><br><br>
  Password: <input type="password" name="password"><br><br>
  <input type="submit" name="register" value="Register">
</form>