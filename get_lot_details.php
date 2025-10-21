<?php
// Include your database connection file
require_once "connection.php";

// Check if the lotId parameter is set in the POST request
if (isset($_POST['lotId'])) {
    // Sanitize the input to prevent SQL injection
    $lotId = mysqli_real_escape_string($conn, $_POST['lotId']);

    // Query to fetch lot details based on the selected lotId
    $query = "SELECT 
                lot_item.lot_id AS LOT, 
                providers.option_value AS Provider_Name,
                lot_item.provider_id AS Provider_ID, 
                COUNT(product.provider_id) AS Product_Count,
                SUM(CASE WHEN product.status = 0 THEN 1 ELSE 0 END) AS Sold_Product_Count,
                SUM(CASE WHEN product.status = 1 THEN 1 ELSE 0 END) AS Sale_Product_Count,
                SUM(lot_item.amount) AS Total_Amount,
                SUM(lot_item.amount) AS Provider_Amount
              FROM 
                lot_item 
              LEFT JOIN 
                product ON lot_item.lot_id = product.lot_id AND lot_item.provider_id = product.provider_id 
              LEFT JOIN 
                providers ON lot_item.provider_id = providers.id
              WHERE 
                lot_item.lot_id = '$lotId'
              GROUP BY 
                lot_item.lot_id, lot_item.provider_id";

    $result = mysqli_query($conn, $query);

    if ($result) {
        // Check if any rows are returned
        if (mysqli_num_rows($result) > 0) {
            // Initialize an empty array to store provider details
            $providers = array();

            // Loop through each row and add provider details to the array
            while ($row = mysqli_fetch_assoc($result)) {
                // Get the amount for the current provider and lot
                $providerId = $row['Provider_ID'];
                $providerLotId = $row['LOT'];
                $amountQuery = "SELECT amount FROM lot_item WHERE provider_id = '$providerId' AND lot_id = '$providerLotId'";
                $amountResult = mysqli_query($conn, $amountQuery);
                $amount = 0;
                if ($amountResult && mysqli_num_rows($amountResult) > 0) {
                    while ($amountRow = mysqli_fetch_assoc($amountResult)) {
                        $amount += $amountRow['amount'];
                    }
                }

                $providerDetails = array(
                    'Provider_Name' => $row['Provider_Name'],
                    'Product_Count' => $row['Product_Count'],
                    'Sold_Product_Count' => $row['Sold_Product_Count'],
                    'Sale_Product_Count' => $row['Sale_Product_Count'],
                    'Total_Amount' => $row['Total_Amount'],
                    'Provider_Amount' => $amount 
                );
                
                $providers[] = $providerDetails;
            }

            // Output the JSON encoded array
            echo json_encode($providers);
        } else {
            echo "<p>No details found for the selected Lot ID.</p>";
        }
    } else {
        echo "<p>Query failed: " . mysqli_error($conn) . "</p>";
    }

    // Free the result set
    mysqli_free_result($result);
} else {
    echo "<p>Lot ID parameter is missing.</p>";
}

// Close the database connection
mysqli_close($conn);
?>
