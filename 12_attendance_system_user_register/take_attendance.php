<?php
require 'db.php';
$today = date('Y-m-d');
$students = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<body>

<h2>Take Attendance (<?php echo $today; ?>)</h2>

<form method="post">
  <table border="1" cellpadding="8">
    <tr>
      <th>Roll No</th>
      <th>Name</th>
      <th>Present</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($students)) { ?>
      <tr>
        <td><?php echo $row['roll_no']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td>
          <input type="checkbox" name="present[]" value="<?php echo $row['id']; ?>">
        </td>
      </tr>
    <?php } ?>
  </table>

  <br>
  <button type="submit" name="submit">Submit Attendance</button>
</form>

<?php
if (isset($_POST['submit'])) {

  // Students marked present
  $present = $_POST['present'] ?? [];

  // Get all student IDs
  $all = mysqli_query($conn, "SELECT id FROM students");

  while ($s = mysqli_fetch_assoc($all)) {
    $id = $s['id'];
    $status = in_array($id, $present) ? 'P' : 'A';

    // Insert or update (avoid duplicate for same date)
    $q = "
      INSERT INTO attendance (student_id, att_date, status)
      VALUES ($id, '$today', '$status')
      ON DUPLICATE KEY UPDATE status='$status'
    ";
    mysqli_query($conn, $q);
  }

  echo "<br>Attendance saved!";
}
?>

</body>
</html>