<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$session_id = session_id();
$now = time();

// Check session exists
$result = mysqli_query($conn, "
  SELECT * FROM user_sessions 
  WHERE user_id = $user_id AND session_id = '$session_id'
");

if (mysqli_num_rows($result) == 0) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

// Check timeout (5 minutes)
if ($row['last_activity'] < ($now - 300)) {
    mysqli_query($conn, "DELETE FROM user_sessions WHERE session_id = '$session_id'");
    session_destroy();
    header("Location: login.php");
    exit();
}

// Update activity time
mysqli_query($conn, "
  UPDATE user_sessions 
  SET last_activity = $now 
  WHERE session_id = '$session_id'
");
?>