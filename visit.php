<?php

require_once "connection.php"; // Include your database connection file

// Get the visitor's IP address
$ip_address = $_SERVER['REMOTE_ADDR'];

// Get the current page they are visiting
$page_visited = $_SERVER['REQUEST_URI'];

// Get the current date and time
$visit_datetime = date('Y-m-d H:i:s');

// Check if the user is logged in
if (isset($_SESSION['userid'])) {
    // User is logged in
    $user_id = $_SESSION['userid'];
    
    // Check if the user ID starts with "EMP" (assuming "EMP" signifies an admin user)
    if (substr($user_id, 0, 3) === 'EMP') {
        // Skip insertion for admin users
       
    }
} else {
    // User is not logged in
    $user_id = 0;
}

// Insert the visit record into the database
$query = "INSERT INTO visit_history (ip_address, page_visited, visit_datetime, user_id) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssss", $ip_address, $page_visited, $visit_datetime, $user_id);
$stmt->execute();
$stmt->close();

