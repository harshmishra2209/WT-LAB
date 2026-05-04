<?php
session_start();

// Check session or cookie
if (!isset($_SESSION['user']) && !isset($_COOKIE['user'])) {
  header("Location: login.php");
  exit();
}

// Prefer session
$user = $_SESSION['user'] ?? $_COOKIE['user'];
?>

<!DOCTYPE html>
<html>
<body>

<h2>Welcome <?php echo $user; ?></h2>

<a href="logout.php">Logout</a>

</body>
</html>