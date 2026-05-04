<?php
session_start();
require 'db.php';

$session_id = session_id();

// Remove from DB
mysqli_query($conn, "DELETE FROM user_sessions WHERE session_id = '$session_id'");

session_destroy();

header("Location: login.php");
exit();
?>