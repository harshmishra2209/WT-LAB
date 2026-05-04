<?php
require 'db.php';

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($res);

// UPDATE
if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $roll = $_POST['roll_no'];

  mysqli_query($conn, "
    UPDATE students 
    SET name='$name', email='$email', roll_no=$roll 
    WHERE id=$id
  ");

  header("Location: index.php");
  exit();
}
?>

<h2>Edit Student</h2>

<form method="post">
  Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
  Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>
  Roll No: <input type="number" name="roll_no" value="<?php echo $row['roll_no']; ?>"><br><br>
  <input type="submit" name="update" value="Update">
</form>