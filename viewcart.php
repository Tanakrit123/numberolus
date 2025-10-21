<?php
include("connection.php");

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;

// Check if user_id is provided
if (!$user_id) {
    // Handle the case when user_id is not provided
    echo "User ID not provided.";
    exit();
}

// Fetch cart items for the user from the cart_item table
$cartItemsQuery = "SELECT ci.product_id, p.Price, p.id AS product_id, p.phonenumber, p.cost, p.provider_id, p.avg_score, p.pacid, p.status, pr.option_value AS provider_name, pkg.detail
                   FROM cart_item ci
                   INNER JOIN product p ON ci.product_id = p.id
                   LEFT JOIN providers pr ON p.provider_id = pr.id
                   LEFT JOIN package pkg ON p.pacid = pkg.id
                   WHERE ci.user_id = $user_id";

// Execute the query
$cartItemsResult = mysqli_query($conn, $cartItemsQuery);

// Check if the query was successful
if (!$cartItemsResult) {
    // Handle the case when the query fails
    echo "Error fetching cart items: " . mysqli_error($conn);
    exit();
}
?>

<style>
    body {
    font-family: 'Arial', sans-serif;
    margin: 20px;
}

h1 {
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}

th {
    background-color: #f2f2f2;
}

button {
    background-color: #4CAF50;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    position: fixed;
    top: 10px;
    left: 10px;
}

button:hover {
    background-color: #45a049;
}

</style>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Cart</title>
    <!-- Add any additional styles or scripts here -->
</head>
<body>
<button style="height: 50px;border-radius: 10px;background-color:skyblue;" onclick="moveBack()">Move Back</button>

<script>
function moveBack() {
    // Use the browser's history to navigate back
    window.history.back();
}
</script>
    <h1>User Cart</h1>

    <?php if (mysqli_num_rows($cartItemsResult) > 0) : ?>
        <table>
        <tr>
    <th>Product ID</th>
    <th>Price</th>
    <th>Phone Number</th>
    <th>Cost</th>
    <th>Provider Name</th>
    <th>Average Score</th>
   
    <th>Package Detail</th> <!-- New column header for package detail -->
    <th>Status</th>
    <!-- Add more columns for additional product details -->
</tr>

            <?php while ($cartItem = mysqli_fetch_assoc($cartItemsResult)) : ?>
                <tr>
    <td><?= $cartItem['product_id'] ?></td>
    <td><?= $cartItem['Price'] ?></td>
    <td><?= $cartItem['phonenumber'] ?></td>
    <td><?= $cartItem['cost'] ?></td>
    <td><?= $cartItem['provider_name'] ?></td>
    <td><?= $cartItem['avg_score'] ?></td>
    
    <td><?= $cartItem['detail'] ?></td> <!-- Display the package detail -->
    <td><?= $cartItem['status'] == 0 ? 'Sold' : 'Sale' ?></td>

    <!-- Add more columns as needed -->
</tr>

            <?php endwhile; ?>
        </table>
    <?php else : ?>
        <p>No items in the cart.</p>
    <?php endif; ?>

    <script>
        function goBack() {
            window.history.back();
        }
    </script>

</body>
</html>