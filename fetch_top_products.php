<?php
require('connection.php');

// Get the selected duration from the query string, default to 7 days
$duration = $_GET['duration'] ?? 10;

// Calculate the date to filter records
$dateFilter = date('Y-m-d', strtotime("-$duration days"));

// Fetch types ranked by popularity for products with status = 0 within the specified duration
$sql = "SELECT t.types_name, COUNT(*) AS popularity
FROM types t
INNER JOIN numbermeanings nm ON t.id = nm.type_id
INNER JOIN auspicious_value av ON nm.number = av.number
INNER JOIN product p ON av.id_product = p.id AND p.status = 0
INNER JOIN order_item oi ON p.id = oi.product_id
INNER JOIN order_table ot ON oi.order_id = ot.id
WHERE ot.date >= DATE_SUB(NOW(), INTERVAL $duration DAY)
GROUP BY t.types_name
ORDER BY popularity DESC;
";


$result = executeQuery($sql);

// Output the ranked types
echo "<ol>";
while ($row = $result->fetch_assoc()) {
    echo "<li><span class='rank'></span>{$row['types_name']} - พบ {$row['popularity']} คู่ในสินค้าที่ขาย</li>";
}
echo "</ol>";

// Function to execute SQL queries
function executeQuery($sql) {
    global $conn;
    $result = $conn->query($sql);
    if (!$result) {
        echo "Error: " . $conn->error;
    }
    return $result;
}

// Close connection
$conn->close();
?>
