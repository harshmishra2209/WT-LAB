<!DOCTYPE html>
<html>
<head>
<title>Student Form</title>
</head>

<body>

<h2>Add Student</h2>

<form action="insert.php" method="POST">

Name:
<input type="text" name="name" required><br><br>

Email:
<input type="email" name="email" required><br><br>

<input type="submit" value="Submit">

</form>

<a href="display.php">View Students</a>

</body>
</html>