<!DOCTYPE html>
<html>
<head>
<title>Register USer</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="style.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>

<div class="container mt-5">

<h2 class="text-center">User Registration</h2>

<form action="process_register.php" method="POST" id="registerForm">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-primary">Register</button>

</form>

</div>

<script>

$("#registerForm").submit(function(){

if($("input[name='password']").val().length < 6){
alert("Password must be at least 6 characters");
return false;
}

});

</script>

</body>
</html>