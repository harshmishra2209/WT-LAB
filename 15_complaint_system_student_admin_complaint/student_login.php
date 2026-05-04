<?php
session_start();
require 'db.php';

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $res = mysqli_query($conn, "SELECT * FROM students WHERE email='$email' AND password='$password'");
  
  if (mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    $_SESSION['student_id'] = $row['id'];
    header("Location: complaint.php");
    exit();
  } else {
    echo "Invalid credentials";
  }
}
?>

<form method="post">
  Email: <input type="email" name="email"><br><br>
  Password: <input type="password" name="password"><br><br>
  <input type="submit" name="login" value="Login">
</form>