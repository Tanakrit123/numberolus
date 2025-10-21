<?php
require_once "connection.php";

// Check if lot and provider parameters are provided
if(isset($_GET['lot'], $_GET['provider'])) {
    $lot = $_GET['lot'];
    $provider = $_GET['provider'];
    
    // Query to get the amount of items for the selected lot and provider combination
    $query = "SELECT li.amount - COALESCE(p.product_count, 0) AS available_amount
              FROM lot_item li
              LEFT JOIN (
                  SELECT lot_id, provider_id, COUNT(*) AS product_count
                  FROM product
                  WHERE lot_id = ? AND provider_id = ?
                  GROUP BY lot_id, provider_id
              ) p ON li.lot_id = p.lot_id AND li.provider_id = p.provider_id
              WHERE li.lot_id = ? AND li.provider_id = ?";
	
    
    // Prepare the statement
    $stmt = $conn->prepare($query);
    
   if($stmt) {
    // Bind parameters and execute the statement
$stmt->bind_param("ssss", $lot, $provider, $lot, $provider); // Corrected type definition string
 // Corrected to match the number of placeholders
    $stmt->execute();
    
    // Get the result
    $result = $stmt->get_result();
    
    if($result) {
        // Fetch the available amount
        $row = $result->fetch_assoc();
        $availableAmount = $row['available_amount'];
        echo $availableAmount; // Return the available amount as the response
    } else {
        echo "Error: Failed to fetch the result.";
    }
} else {
    echo "Error: Failed to prepare the statement.";
}

} else {
    echo "Error: Lot and provider parameters are missing.";
}
?>
