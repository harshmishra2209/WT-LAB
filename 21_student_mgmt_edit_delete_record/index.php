<?php
require 'db.php';

// DELETE
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  mysqli_query($conn, "DELETE FROM students WHERE id=$id");
  header("Location: index.php");
  exit();
}

$res = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body { font-family: Arial; padding:20px; }
table { width:100%; border-collapse: collapse; }
th, td { padding:10px; border:1px solid #ccc; text-align:center; }
a { text-decoration:none; padding:5px 10px; }

@media(max-width:600px){
  table, thead, tbody, th, td, tr { display:block; }
  tr { margin-bottom:15px; }
}

</style>
</head>

<body>

<h2>Student Records</h2>

<table>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Email</th>
  <th>Roll No</th>
  <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($res)) { ?>
<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo $row['name']; ?></td>
  <td><?php echo $row['email']; ?></td>
  <td><?php echo $row['roll_no']; ?></td>
  <td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
    <a href="?delete=<?php echo $row['id']; ?>">Delete</a>
  </td>
</tr>
<?php } ?>

</table>

</body>
</html>