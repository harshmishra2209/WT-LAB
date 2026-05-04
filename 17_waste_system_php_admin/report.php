<?php
require 'db.php';

if (isset($_POST['submit'])) {
  $location = $_POST['location'];
  $type = $_POST['type'];
  $desc = $_POST['description'];

  $q = "INSERT INTO waste_reports (location, waste_type, description)
        VALUES ('$location', '$type', '$desc')";

  if (mysqli_query($conn, $q)) {
    echo "Report submitted successfully!";
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>

<h2>Report Waste</h2>

<form method="post">
  Location: <input type="text" name="location" required><br><br>

  Waste Type:
  <select name="type">
    <option value="Plastic">Plastic</option>
    <option value="Paper">Paper</option>
  </select><br><br>

  Description:<br>
  <textarea name="description"></textarea><br><br>

  <input type="submit" name="submit" value="Submit Report">
</form>