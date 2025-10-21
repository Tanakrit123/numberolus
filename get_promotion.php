<?php
require_once "connection.php"; // Include the file that establishes the database connection

$promotionQuery = "SELECT * FROM promotion WHERE start_date <= CURDATE() AND end_date >= CURDATE()";
$promotionResult = mysqli_query($conn, $promotionQuery);

if ($promotionResult) {
    if (mysqli_num_rows($promotionResult) > 0) {
        $promotionData = mysqli_fetch_assoc($promotionResult);
        echo json_encode($promotionData);
    } else {
        echo ""; // Return an empty string if no active promotion
    }
} else {
    echo "Error in the promotion query: " . mysqli_error($conn); // Handle query errors
}

mysqli_close($conn);
?>