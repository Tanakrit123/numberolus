<?php
session_start();
require_once "connection.php";

// Check if the user is logged in
if (!isset($_SESSION['userid'])) {
    http_response_code(403);
    exit();
}

// Check if it's an AJAX request
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['duration']) && isset($_GET['page'])) {
    $duration = $_GET['duration'];
    $page = $_GET['page'];
    $limit = 10; // Limit for fetching records
    $offset = ($page - 1) * $limit;

    // Determine the date range based on the selected duration
    switch ($duration) {
        case 'day':
            $dateRange = "DATE(o.date) = CURDATE()";
            break;
        case 'week':
            $dateRange = "o.date >= CURDATE() - INTERVAL 7 DAY";
            break;
        case 'month':
            $dateRange = "o.date >= CURDATE() - INTERVAL 1 MONTH";
            break;
        case 'year':
            $dateRange = "o.date >= CURDATE() - INTERVAL 1 YEAR";
            break;
        case 'all':
            $dateRange = "1=1"; // Show all records
            break;
        default:
            $dateRange = "1=1"; // Default to show all records
    }

    // Fetch product sales data based on the selected duration and pagination
    $productQuery = "SELECT p.provider_id, pr.option_value AS provider_name, p.phonenumber AS product_phonenumber, p.Price AS product_price, pr.providerlogo AS logo, 
                     MAX(o.date) AS last_sold_date, MAX(o.order_time) AS last_sold_time, COUNT(oi.id) AS total_sold
                     FROM product p
                     LEFT JOIN order_item oi ON p.id = oi.product_id
                     LEFT JOIN order_table o ON oi.order_id = o.id
                     LEFT JOIN providers pr ON p.provider_id = pr.id
                     WHERE o.status_id = 1  AND $dateRange
                     GROUP BY p.phonenumber, p.Price
                     LIMIT $limit OFFSET $offset";

    $productResult = mysqli_query($conn, $productQuery);

    if (!$productResult) {
        http_response_code(500);
        die("Database error: " . mysqli_error($conn));
    }

    // Fetch the total count of records for pagination
    $totalCountQuery = "SELECT COUNT(*) AS total_count
                        FROM product p
                        LEFT JOIN order_item oi ON p.id = oi.product_id
                        LEFT JOIN order_table o ON oi.order_id = o.id
                        WHERE o.status_id IN (1, 3) AND $dateRange";
    $totalCountResult = mysqli_query($conn, $totalCountQuery);
    $totalCountRow = mysqli_fetch_assoc($totalCountResult);
    $totalCount = $totalCountRow['total_count'];

    // Fetch the total count of products sold for the selected duration
    $totalSoldCountQuery = "SELECT COUNT(*) AS total_sold_count
                            FROM order_item oi
                            LEFT JOIN order_table o ON oi.order_id = o.id
                            WHERE o.status_id IN (1, 3) AND $dateRange";
    $totalSoldCountResult = mysqli_query($conn, $totalSoldCountQuery);
    $totalSoldCountRow = mysqli_fetch_assoc($totalSoldCountResult);
    $totalSoldCount = $totalSoldCountRow['total_sold_count'];

    // Build HTML for new records and pagination
    $html = '';
    while ($row = mysqli_fetch_assoc($productResult)) {
        $html .= "<tr>";
        $html .= "<td>" . $row['provider_name'] . "<img src='provider/" . $row['logo'] . "' alt='Provider Logo' style='width: 100px; height: 50px;'></td>";
        $html .= "<td>" . $row['product_phonenumber'] . "</td>";
        $html .= "<td>" . number_format($row['product_price']) . "</td>";
        $html .= "<td>" . ($row['last_sold_date'] ? date('Y-m-d H:i:s', strtotime($row['last_sold_date'] . ' ' . $row['last_sold_time'])) : 'N/A') . "</td>";
        $html .= "</tr>";
    }

    // Send the HTML and pagination details as JSON response
    $response = array(
        'html' => $html,
        'totalCount' => $totalCount,
        'totalSoldCount' => $totalSoldCount
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
} else {
    // Handle invalid requests
    http_response_code(400);
    exit();
}
?>
