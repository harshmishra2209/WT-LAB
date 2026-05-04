<?php
session_start();
require 'db.php';

if (!isset($_SESSION['student_id'])) {
  header("Location: student_login.php");
  exit();
}

if (isset($_POST['submit'])) {
  $complaint = $_POST['complaint'];
  $student_id = $_SESSION['student_id'];

  mysqli_query($conn, "INSERT INTO complaints (student_id, complaint) VALUES ($student_id, '$complaint')");
  echo "Complaint submitted";
}
?>

<h2>Submit Complaint</h2>

<form method="post">
  <textarea name="complaint" required></textarea><br><br>
  <input type="submit" name="submit" value="Submit">
</form>