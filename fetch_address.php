<?php
require_once('connection.php');

// Check if the employee ID is provided
if (isset($_GET['employee_id'])) {
    // Get the employee ID from the request
    $employee_id = $_GET['employee_id'];

    // Query to fetch the address details for the specified employee ID
    $query = "SELECT house_no, village, subdistrict, district, province, postcode FROM employee WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    
    // Bind the employee ID parameter
    mysqli_stmt_bind_param($stmt, "s", $employee_id);
    
    // Execute the query
    mysqli_stmt_execute($stmt);

    // Fetch the result
    $result = mysqli_stmt_get_result($stmt);
    
    // Fetch the address details as an associative array
    $address = mysqli_fetch_assoc($result);

    // Output the address details as JSON
    echo json_encode($address);
} else {
    // If employee ID is not provided, return an error response
    echo json_encode(array('error' => 'Employee ID not provided'));
}

?>
