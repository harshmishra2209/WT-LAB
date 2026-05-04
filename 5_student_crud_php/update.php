<?php
include "db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id=$id";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$name = $_POST['name'];
$email = $_POST['email'];

$sql = "UPDATE students
SET name='$name', email='$email'
WHERE id=$id";

mysqli_query($conn,$sql);

header("Location:display.php");
}
?>

<form method="POST">

Name:
<input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

Email:
<input type="text" name="email" value="<?php echo $row['email']; ?>"><br><br>

<input type="submit" name="update" value="Update">

</form>