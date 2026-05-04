<?php
require 'db.php';

// Update status
if (isset($_GET['collect'])) 
{
  $id = $_GET['collect'];
  mysqli_query($conn, "UPDATE waste_reports SET status='Collected' WHERE id=$id");
}

$result = mysqli_query($conn, "SELECT * FROM waste_reports ORDER BY created_at DESC");
?>

<h2>Waste Collection Dashboard</h2>

<table border="1" cellpadding="10">
<tr>
  <th>ID</th>
  <th>Location</th>
  <th>Type</th>
  <th>Description</th>
  <th>Status</th>
  <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo $row['location']; ?></td>
  <td><?php echo $row['waste_type']; ?></td>
  <td><?php echo $row['description']; ?></td>
  <td><?php echo $row['status']; ?></td>
  <td>
    <?php if ($row['status'] != 'Collected') { ?>
      <a href="?collect=<?php echo $row['id']; ?>">Mark Collected</a>
    <?php } else {
      echo "Done";
    } ?>
  </td>
</tr>
<?php } ?>
</table>