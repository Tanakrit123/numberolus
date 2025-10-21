<?php
session_start();
include('connection.php');

// Get the selected time interval
$interval = isset($_GET['interval']) ? $_GET['interval'] : 'day';

// Function to execute SQL queries
function executeQuery($sql) {
    global $conn;
    $result = $conn->query($sql);
    if (!$result) {
        echo "Error: " . $conn->error;
    }
    return $result;
}

// Generate sales report based on the selected time interval
switch ($interval) {
    case 'today':
    case 'day':
        $timeFilter = "DATE(o.date) = CURDATE()";
        break;
    case 'week':
        $timeFilter = "YEARWEEK(o.date) = YEARWEEK(CURDATE())";
        break;
    case 'month':
        $timeFilter = "MONTH(o.date) = MONTH(CURDATE()) AND YEAR(o.date) = YEAR(CURDATE())";
        break;
    case 'year':
        $timeFilter = "YEAR(o.date) = YEAR(CURDATE())";
        break;
    default:
        echo "Invalid time interval";
        exit();
}

$salesQuery = "SELECT DATE(o.date) AS sales_date, SUM(p.Price) AS total_sales, SUM(p.cost) AS total_cost 
               FROM order_table o
               JOIN order_item oi ON o.id = oi.order_id
               JOIN product p ON oi.product_id = p.id
               WHERE $timeFilter and o.status_id=1
               GROUP BY DATE(o.date)";
$salesResult = executeQuery($salesQuery);

// Generate HTML for sales report table
$salesTableHtml = "<table class='sales-table'>
    <tr>
        <th>".ucfirst($interval)."</th>
        <th>Total Sales</th>
        <th>Total Cost</th>
        <th>Profit</th>
    </tr>";
$dataJson = array();
while ($row = $salesResult->fetch_assoc()) {
    $profit = $row['total_sales'] - $row['total_cost'];
    $cost=  $row['total_cost'];
    $salesTableHtml .= "<tr><td>".$row['sales_date']."</td><td>".$row['total_sales']."</td><td>".$row['total_cost']."</td><td>".$profit."</td></tr>";
    // Collect data for the chart
    $dataJson[] = array($row['sales_date'], $profit); // Include cost data as well
}
$salesTableHtml .= "</table>";

// Reverse the data array
$dataJson = array_reverse($dataJson);

// Convert sales data to JSON format for the chart
$dataJson = json_encode($dataJson);

// Close connection
$conn->close();

// Return sales report table and chart data as JSON
echo json_encode(array('salesTable' => $salesTableHtml, 'dataJson' => $dataJson));
?>
