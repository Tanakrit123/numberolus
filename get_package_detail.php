<?php
// Include the connection file or establish a database connection here
require_once "connection.php";

// Check if the product ID is provided via GET parameter
if(isset($_GET['id'])) {
    $productId = $_GET['id'];
    
    // Query to fetch the package detail based on the product ID
    $query = "SELECT p.detail 
              FROM product pr
              INNER JOIN package p ON pr.pacid = p.id
              WHERE pr.id = ?";
    
    // Prepare the statement
    $stmt = $conn->prepare($query);
    
    if($stmt) {
        // Bind parameters and execute the statement
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        
        // Get the result
        $result = $stmt->get_result();
        
        if($result && $result->num_rows > 0) {
            // Fetch the package detail
            $row = $result->fetch_assoc();
            $packageDetail = $row['detail'];
            
            // Return the package detail as the response
            echo $packageDetail;
        } else {
            echo "Package detail not found for the specified product ID.";
        }
    } else {
        echo "Error: Failed to prepare the statement.";
    }
} else {
    echo "Error: Product ID parameter is missing.";
}
?>
