<?php
// Include your database connection file
require_once('connection.php');

// Check if the provider ID is set in the POST request
if (isset($_POST['lotid']) && isset($_POST['productid'])) {
    $lotId = mysqli_real_escape_string($conn, $_POST['lotid']);
    $productId = mysqli_real_escape_string($conn, $_POST['productid']);
    // Query to fetch packages for the selected provider
    $providerQuery = "SELECT 
	providers.option_value as providern,
    lot_item.provider_id as providerid, 
    lot_item.amount AS total_amount_lot_item, 
    COUNT(product.id) AS total_products_product
FROM 
    lot_item
LEFT JOIN 
    product ON lot_item.provider_id = product.provider_id
INNER JOIN 
	providers ON lot_item.provider_id = providers.id
WHERE 
    lot_item.lot_id = '$lotId'
GROUP BY 
    lot_item.provider_id
HAVING 
    total_amount_lot_item != total_products_product 
    OR lot_item.provider_id IN ( SELECT product.provider_id FROM product WHERE id = '$productId' )";
    $providerResult = $conn->query($providerQuery);
    $providerOptions = array(); // กำหนดให้ $providerOptions เป็น array ก่อนใช้งาน

    $query = "SELECT * FROM product WHERE id = $productId";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    if ($providerResult->num_rows > 0) {
        while ($provider = $providerResult->fetch_assoc()) {
            $selected = ($product['provider_id'] === $provider['providerid']) ? "selected" : "";
            array_push($providerOptions, '<option name="Provider" value="' . $provider['providerid'] . '" ' . $selected . '>' . $provider['providern'] . '</option>');
        }
        // Echo the HTML options
        echo implode('', $providerOptions);
    } else {
        // หากไม่มีข้อมูลจากฐานข้อมูล
        echo '<option value="0">ไม่พบข้อมูล</option>';
    }

} else {
    // If provider ID is not set, echo an empty option
    echo '<option value="0">None</option>';
}

// Close the database connection
$conn->close();
?>