<?php
// Include your database connection file
require_once('connection.php');

function getPackageDetail($pacid, $conn)
{
    $query = "SELECT * FROM package WHERE id = $pacid";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $package = $result->fetch_assoc();
        return $package['detail']; // Adjust this based on your package table structure
    }

    return 'N/A';
}

function getProviderName($providerId, $conn)
{
    $providerQuery = "SELECT option_value FROM providers WHERE id = $providerId";
    $providerResult = mysqli_query($conn, $providerQuery);

    if ($providerResult && mysqli_num_rows($providerResult) > 0) {
        $providerRow = mysqli_fetch_assoc($providerResult);
        return $providerRow['option_value'];
    }

    return 'N/A'; // Default value if provider is not found
}

// Get the search term from the AJAX request
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Perform a search query based on the PhoneNumber column
$query = "SELECT * FROM product WHERE phonenumber LIKE '%$search%'";
$result = $conn->query($query);

// Display the search results in a table
echo '<table>';
echo '<tr><th>ID</th><th>PhoneNumber</th><th>Cost</th><th>Price</th><th>Provider</th><th>Average Score</th><th>Status</th><th>Package Detail</th><th>Action</th></tr>';

while ($row = $result->fetch_assoc()) {
    echo '<tr>';
    echo '<td>' . $row['id'] . '</td>';
    echo '<td>' . $row['phonenumber'] . '</td>';
    echo '<td>' . $row['cost'] . '</td>';
    echo '<td>' . $row['Price'] . '</td>';
    echo '<td>' . getProviderName($row['provider_id'], $conn) . '</td>';
    echo '<td>' . $row['avg_score'] . '</td>';
    echo '<td>' . ($row['status'] == 1 ? 'Sale' : 'Sold') . '</td>';
    
    // Add Package Detail column
    echo '<td>' . getPackageDetail($row['pacid'], $conn) . '</td>';

    // Conditionally show "Edit" and "Delete" buttons if the status is 1
    if ($row['status'] == 1) {
        echo '<td class="action-buttons">';
        echo '<button class="edit-button" onclick="location.href=\'edit_product.php?id=' . $row['id'] . '\'">Edit</button>';
        echo '<button class="delete-button" onclick="confirmDelete(' . $row['id'] . ')">Delete</button>';
        echo '</td>';
    } else {
        echo '<td></td>'; // If status is not 1, leave the cell empty
    }

    echo '</tr>';
}

echo '</table>';

