<?php require 'db.php'; ?>
<!DOCTYPE html>
<html>
<body>
<h2>Student Registration</h2>

<form method="post">
  Name: <input type="text" name="name" required><br>
  Email: <input type="email" name="email" required><br>
  Roll No: <input type="text" name="roll" required><br>
  Password: <input type="password" name="pass" required><br>
  <button type="submit" name="register">Register</button>
</form>

<?php
if (isset($_POST['register'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $roll = $_POST['roll'];
  $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);

  $q = "INSERT INTO students(name,email,roll_no,password)
        VALUES('$name','$email','$roll','$pass')";

  if (mysqli_query($conn, $q)) {
    echo "Registered successfully";
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}
?>
</body>
</html>