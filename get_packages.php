<?php
// Include your database connection file
require_once('connection.php');

// Check if the provider ID is set in the POST request
if (isset($_POST['providerId'])) {
    $providerId = mysqli_real_escape_string($conn, $_POST['providerId']);

    // Query to fetch packages for the selected provider
    $packagesQuery = "SELECT * FROM package WHERE pid = '$providerId'";
    $packagesResult = $conn->query($packagesQuery);

    // Check if there are packages available
    if ($packagesResult->num_rows > 0) {
        $packagesOptions = '';

        // Loop through the result set and create HTML options
        while ($package = $packagesResult->fetch_assoc()) {
            $packagesOptions .= '<option value="' . $package['id'] . '">' . $package['detail'] . '</option>';
        }

        // Echo the HTML options
        echo $packagesOptions;
    } else {
        // If no packages are available, echo a default option
        echo '<option value="0">None</option>';
    }
} else {
    // If provider ID is not set, echo an empty option
    echo '<option value="0">None</option>';
}

// Close the database connection
$conn->close();

