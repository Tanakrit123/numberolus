<?php
// Include your database connection file
require_once('connection.php');

// Check if the provider ID is set in the POST request
if (isset($_POST['lotid'])) {
    $lotId = mysqli_real_escape_string($conn, $_POST['lotid']);

    // Query to fetch packages for the selected provider
    $providerQuery = "SELECT providers.option_value as providern, li.provider_id as providerid , li.amount AS lot_item_count, COALESCE(SUM(CASE WHEN p.id IS NOT NULL THEN 1 ELSE 0 END), 0) AS product_count 
    FROM lot_item li 
    LEFT JOIN product p ON li.provider_id = p.provider_id AND li.lot_id = p.lot_id 
    INNER JOIN providers ON li.provider_id = providers.id 
    WHERE li.lot_id = '$lotId' 
    GROUP BY li.provider_id
    HAVING 
        lot_item_count != product_count";
    $providerResult = $conn->query($providerQuery);
    $providerOptions = array(); // กำหนดให้ $providerOptions เป็น array ก่อนใช้งาน


    if ($providerResult->num_rows > 0) {
        while ($provider = $providerResult->fetch_assoc()) {
            $remaining = $provider['lot_item_count'] - $provider['product_count'];
            array_push($providerOptions, '<p style="margin-bottom: 8px; line-height: 1.2;">ชื่อผู้บริการ :' . $provider['providern'] . ' คงเหลือ :' . $remaining . '</p>');
        }
        // Echo the HTML options
        echo implode('', $providerOptions);
    } else {
        // หากไม่มีข้อมูลจากฐานข้อมูล
        echo '<p style="margin-bottom: 5px; line-height: 1.2;">ไม่พบข้อมูล</p>';
    }
    

} else {
    // If provider ID is not set, echo an empty option
    echo '<option value="0">None</option>';
}

// Close the database connection
$conn->close();
?>