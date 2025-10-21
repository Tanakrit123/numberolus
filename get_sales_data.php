<?php
// Include connection.php to establish a database connection
require_once('connection.php');

// Get the selected time interval from the AJAX request
$timeInterval = $_GET['interval']; // Assuming 'interval' is the parameter name sent via AJAX

// Initialize the response array
$response = array();

// Perform database query based on the selected time interval

// Example: Fetch sales data for the selected time interval
$sql = "";

switch ($timeInterval) {
    case 'year':
        $sql = "SELECT YEAR(date) AS year, COUNT(*) AS total_sales FROM order_table GROUP BY YEAR(date)";
        break;
    case 'month':
        $sql = "SELECT YEAR(date) AS year, MONTH(date) AS month, COUNT(*) AS total_sales FROM order_table GROUP BY YEAR(date), MONTH(date)";
        break;
    case 'week':
        // Example SQL query to count sales by week
        $sql = "SELECT YEAR(date) AS year, WEEK(date) AS week, COUNT(*) AS total_sales FROM order_table GROUP BY YEAR(date), WEEK(date)";
        break;
    case 'day':
        // Example SQL query to count sales by day
        $sql = "SELECT DATE(date) AS day, COUNT(*) AS total_sales FROM order_table GROUP BY DATE(date)";
        break;
    default:
        // Default case: Fetch all sales data
        $sql = "SELECT * FROM order_table";
        break;
}

// Execute the SQL query
$result = $conn->query($sql);

// Check if the query was successful
if ($result) {
    // Fetch data and format it as needed
    $salesData = $result->fetch_all(MYSQLI_ASSOC);
    $response['html'] = formatSalesData($salesData);
} else {
    // Handle query error
    $response['html'] = "<p>Error fetching sales data.</p>";
}

// Output the response as JSON
header('Content-Type: application/json');
echo json_encode($response);

// Close the database connection
$conn->close();

// Function to format sales data for display
function formatSalesData($data) {
    $html = "<h2>Sales Data</h2>";
    $html .= "<table>";
    // Generate table headers
    $html .= "<tr><th>Date</th><th>Total Sales</th></tr>";
    // Generate table rows
    foreach ($data as $row) {
        $html .= "<tr><td>{$row['date']}</td><td>{$row['total_sales']}</td></tr>";
    }
    $html .= "</table>";
    return $html;
}
?>
