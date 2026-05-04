<?php
session_start();
require 'db.php';

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $res = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username' AND password='$password'");
  
  if (mysqli_num_rows($res) > 0) {
    $_SESSION['admin'] = true;
    header("Location: admin_dashboard.php");
    exit();
  } else {
    echo "Invalid admin login";
  }
}
?>

<form method="post">
  <h1>Welcome Back Admin</h1>
  Username: <input type="text" name="username"><br><br>
  Password: <input type="password" name="password"><br><br>
  <input type="submit" name="login" value="Login">
</form>