<?php
// Include your database connection file
require_once "connection.php";

// Get the selected time range from the query string
$timeRange = $_GET['timeRange'] ?? 'today';

// Define variables to store start and end dates based on the selected time range
$startDate = '';
$endDate = date('Y-m-d H:i:s');

// Set the start and end dates based on the selected time range
switch ($timeRange) {
    case 'today':
        // For today, fetch data per hour
        $groupBy = "DATE_FORMAT(visit_datetime, '%Y-%m-%d %H:00')";
        $startDate = date('Y-m-d 00:00:00'); // Start of the current day
        break;
    case 'week':
        // For the week, fetch data per day
        $groupBy = "DATE_FORMAT(visit_datetime, '%Y-%m-%d')";
        $startDate = date('Y-m-d H:i:s', strtotime('-7 days'));
        break;
    case 'month':
        // For the month, fetch data per day
        $groupBy = "DATE_FORMAT(visit_datetime, '%Y-%m-%d')";
        $startDate = date('Y-m-d H:i:s', strtotime('-1 month'));
        break;
    case 'year':
        // For the year, fetch data per month
        $groupBy = "DATE_FORMAT(visit_datetime, '%Y-%m')";
        $startDate = date('Y-m-d H:i:s', strtotime('-1 year'));
        break;
    case 'all':
        // For all time, fetch data per year
        $groupBy = "DATE_FORMAT(visit_datetime, '%Y')";
        break;
    default:
        // Default to today
        $groupBy = "DATE_FORMAT(visit_datetime, '%Y-%m-%d %H:00')";
        $startDate = date('Y-m-d 00:00:00'); // Start of the current day
        break;
}

// Construct the SQL query based on the selected time range
$query = "SELECT $groupBy AS date_time, COUNT(*) AS visit_count
          FROM visit_history
          WHERE visit_datetime BETWEEN '$startDate' AND '$endDate'
          GROUP BY $groupBy";

// Execute the query
$result = $conn->query($query);

// Initialize an empty array to store the fetched data
$visitData = array();

// Process the query result
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Push each row of data into the visitData array
        $visitData[] = $row;
    }
}

// Close the database connection
$conn->close();

// Send the visit data as JSON response
header('Content-Type: application/json');
echo json_encode($visitData);
?>
