<?php
session_start();
require 'db.php'; // mysqli connection

$user_id = 1; // assume authenticated user

$now = time();
$timeout = $now - 300;

// Remove expired sessions (older than 5 minutes)
mysqli_query($conn, "DELETE FROM user_sessions WHERE last_activity < $timeout");

// Count active sessions
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM user_sessions WHERE user_id = $user_id");
$row = mysqli_fetch_assoc($result);

if ($row['total'] >= 3) {
    echo "Max 3 concurrent sessions allowed.";
    exit();
}

// Create new session
$session_id = session_id();
$_SESSION['user_id'] = $user_id;

// Store session
mysqli_query($conn, "
  INSERT INTO user_sessions (user_id, session_id, last_activity)
  VALUES ($user_id, '$session_id', $now)
");

echo "Login successful";
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <button onclick="location.href='logout.php'">Logout</button>
</body>
</html>