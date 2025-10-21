<?php
include('connection.php');

// Fetch job positions from the database
$query = "SELECT id, position FROM jobposition"; // Select the id and position columns
$result = mysqli_query($conn, $query);

// Check for errors
if (!$result) {
    die('Error fetching job positions: ' . mysqli_error($conn));
}

// Initialize an empty array to store job positions
$jobPositions = array();

// Fetch results row by row and store in the array
while ($row = mysqli_fetch_assoc($result)) {
    $jobPositions[] = $row;
}

// Close the database connection
mysqli_close($conn);

// Return job positions as JSON
header('Content-Type: application/json');
echo json_encode($jobPositions);
?>
