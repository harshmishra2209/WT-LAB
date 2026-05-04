<?php
require 'db.php';

// BOOK SEAT
if (isset($_GET['book'])) {
    $seat = $_GET['book'];

    // check if already booked
    $check = mysqli_query($conn, "SELECT * FROM seats WHERE seat_number='$seat' AND status='Available'");

    if (mysqli_num_rows($check) > 0) 
    {
        mysqli_query($conn, "UPDATE seats SET status='Booked' WHERE seat_number='$seat'");
        echo "<p style='color:green;'>Seat $seat booked successfully!</p>";
    } else {
        echo "<p style='color:red;'>Seat already booked!</p>";
    }
}

// FETCH SEATS
$result = mysqli_query($conn, "SELECT * FROM seats");
?>

<h2>Airplane Seat Booking</h2>

<table border="1" cellpadding="15">
<tr>
<?php
$count = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $seat = $row['seat_number'];
    $status = $row['status'];

    echo "<td align='center'>";

    if ($status == 'Available') {
        echo "<a href='?book=$seat'>$seat<br>(Available)</a>";
    } else {
        echo "$seat<br>(Booked)";
    }

    echo "</td>";

    $count++;

    // new row after every 4 seats
    if ($count % 4 == 0) {
        echo "</tr><tr>";
    }
}
?>
</tr>
</table>