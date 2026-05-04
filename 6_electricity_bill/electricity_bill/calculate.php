<?php

$bill = 0;
if(isset($_POST['units']))
  {
    $units = $_POST['units'];

    if($units <= 0)
    {
      echo "Invalid units";
      exit();
    }
    
    if($units <= 50)
      {
        $bill = $units * 3.5;
      }
    elseif($units <= 150)
      {
        $bill = (50 * 3.5) + (($units - 50) * 4);
      }
    elseif($units <= 250)
      {
        $bill = (50 * 3.5) + (100 * 4) + (($units - 150) * 5.2);
      }
    else{
      $bill = (50 * 3.5) + (100 * 4) + (100 * 5.2) + (($units - 250) * 6.5);
    }
  }

?>

<!DOCTYPE html>
<html>
<head>

<title>Bill Result</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">
<div class="col-md-5 mx-auto">

<div class="card p-4 text-center shadow">

<h2>Total Bill</h2>

<h3 class="text-success">
₹ <?php echo $bill; ?>
</h3>

<a href="index.php" class="btn btn-secondary mt-3">Go Back</a>

</div>

</div>
</div>

</body>
</html>