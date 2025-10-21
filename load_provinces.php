<?php
// Load Provinces from the database

include('connection.php'); // Include your database connection file

$query = "SELECT * FROM provinces";
$result = mysqli_query($conn, $query);

$options = array();

while ($row = mysqli_fetch_assoc($result)) {
    $options[] = $row;
}

echo json_encode($options);
?>
