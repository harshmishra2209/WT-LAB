<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$user_id = $_SESSION['user_id'];

// Add complaint
if (isset($_POST['submit'])) {
    $org = $_POST['organization'];
    $text = $_POST['complaint'];

    $sql = "INSERT INTO complaints (user_id, organization, complaint_text) 
            VALUES ('$user_id', '$org', '$text')";
    $conn->query($sql);

    echo "Complaint submitted!";
}

// Fetch complaints
$result = $conn->query("SELECT * FROM complaints WHERE user_id='$user_id'");
?>

<h2>Add Complaint</h2>
<form method="POST">
    Organization:
    <select name="organization">
        <option>PMC</option>
        <option>PMT</option>
        <option>Other</option>
    </select><br>

    Complaint:<br>
    <textarea name="complaint"></textarea><br>

    <button name="submit">Submit</button>
</form>

<h2>Your Complaints</h2>
<table border="1">
<tr>
    <th>ID</th>
    <th>Organization</th>
    <th>Complaint</th>
    <th>Status</th>
</tr>

<?php
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['organization']}</td>
            <td>{$row['complaint_text']}</td>
            <td>{$row['status']}</td>
          </tr>";
}
?>
</table>