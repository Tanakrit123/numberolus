<?php
// Include connection file
require_once "connection.php";

// Get lotId and providerId from AJAX request
$lotId = $_POST['lotId'];
$providerId = $_POST['providerId'];

// Query to fetch cost from lot_item table
$query = "SELECT price FROM lot_item WHERE lot_id = '$lotId' AND provider_id = '$providerId'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $cost = $row['price'];
    echo $cost;
} else {
    echo "0"; // Default cost if no record found
}
?>
