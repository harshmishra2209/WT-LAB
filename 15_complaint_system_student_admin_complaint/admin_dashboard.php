<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

$res = mysqli_query($conn, "
  SELECT complaints.*, students.email 
  FROM complaints 
  JOIN students ON complaints.student_id = students.id
");
?>

<h2>All Complaints</h2>

<table border="1" cellpadding="10">
<tr>
  <th>ID</th>
  <th>Student Email</th>
  <th>Complaint</th>
  <th>Date</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($res)) { ?>
<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo $row['email']; ?></td>
  <td><?php echo $row['complaint']; ?></td>
  <td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>
</table>