<?php
require('connection.php');

// Get the selected duration from the query string, default to 7 days
$duration = $_GET['duration'] ?? 7;

// Calculate the date to filter records
$dateFilter = date('Y-m-d', strtotime("-$duration days"));

// Fetch types ranked by popularity for products with status = 0 within the specified duration
$sql = "SELECT t.types_name, COUNT(DISTINCT av.number) AS popularity, MAX(ot.date) AS sale_date
FROM types t
INNER JOIN numbermeanings nm ON t.id = nm.type_id
INNER JOIN (
    SELECT av.number, oi.order_id
    FROM auspicious_value av
    INNER JOIN product p ON av.id_product = p.id
    INNER JOIN order_item oi ON p.id = oi.product_id
    INNER JOIN order_table ot ON oi.order_id = ot.id
    WHERE p.status = 0 and ot.status_id = 1 
    AND ot.date >= DATE_SUB(NOW(), INTERVAL $duration DAY)
) AS av ON nm.Pair = av.number
INNER JOIN order_table ot ON av.order_id = ot.id
GROUP BY t.types_name
ORDER BY popularity DESC";

$result = executeQuery($sql);

// Arrays to store data for the chart
$types = [];
$popularity = [];

// Fetch data for the chart
while ($row = $result->fetch_assoc()) {
    $types[] = $row['types_name'];
    $popularity[] = $row['popularity'];
}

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
<!-- Chart -->
<canvas id="rankingChart" width="400" height="200"></canvas>

<!-- Ranked Types List -->
<div class="mb-4">
    <h4>จัดอันดับหมวดหมู่ที่ขายดีที่สุด</h4>
    <ol>
        <?php foreach ($types as $index => $type) : ?>
            <li><span class="rank"></span><?= $type ?> - พบ <?= $popularity[$index] ?> คู๋ในสินค้าที่ถูกขาย</li>
        <?php endforeach; ?>
    </ol>
</div>


<script>
    // Chart data
    var chartData = {
        labels: <?= json_encode($types) ?>,
        datasets: [{
            label: 'Popularity',
            data: <?= json_encode($popularity) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    };

    // Chart options
    var chartOptions = {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }]
        }
    };

    // Get chart canvas
    var ctx = document.getElementById('rankingChart').getContext('2d');

    // Create the chart
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: chartData,
        options: chartOptions
    });
</script>
