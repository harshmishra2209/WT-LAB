<?php
session_start();
require 'db.php';
?>

<!DOCTYPE html>
<html>
<body>

<h2>Login</h2>

<form method="post">
  Email: <input type="email" name="email" required><br>
  Password: <input type="password" name="password" required><br>
  <label>
    <input type="checkbox" name="remember"> Remember Me
  </label><br>
  <button type="submit" name="login">Login</button>
</form>

<?php
if (isset($_POST['login'])) {

  $email = $_POST['email'];
  $password = $_POST['password'];

  $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  $user = mysqli_fetch_assoc($res);

  if ($user && password_verify($password, $user['password'])) {

    // SESSION
    $_SESSION['user'] = $user['name'];

    // COOKIE (if checked)
    if (isset($_POST['remember'])) {
      setcookie("user", $user['name'], time() + 3600); // 1 hour
    }

    header("Location: dashboard.php");
    exit();

  } else {
    echo "Invalid credentials";
  }
}
?>

</body>
</html>