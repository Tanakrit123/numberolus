<?php
session_start();
require_once ('connection.php');


// Fetch available providers for the combo box
$providersQuery = "SELECT id, option_value FROM providers";
$providersResult = $conn->query($providersQuery);

// Check if there are providers available
if ($providersResult->num_rows > 0) {
    while ($provider = $providersResult->fetch_assoc()) {
        $providerOptions[$provider['id']] = $provider['option_value'];
    }
} else {
    // Handle the case when no providers are available
    $providerOptions = [];
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['editPackageId']) && !empty($_POST['editDetail'])) {
    // Retrieve form data
    $packageId = $_POST['editPackageId'];
    $detail = $_POST['editDetail'];
    $provider = $_POST['editProvider'];

    // Prepare and execute SQL query to update data in the package table
    $updateQuery = "UPDATE package SET detail='$detail', pid='$provider' WHERE id='$packageId'";

    if (mysqli_query($conn, $updateQuery)) {
        // If update is successful, set success message
        $_SESSION['success_message'] = "Package updated successfully.";
        header('location:packageadder.php');
    } else {
        // If update fails, set error message
        $_SESSION['error_message'] = "Error updating package: " . mysqli_error($conn);
        header('location:packageadder.php');
    }
}

// Fetch package data from the database based on the ID passed in the URL
if (isset($_GET['id'])) {
    $packageId = $_GET['id'];
    $fetchQuery = "SELECT * FROM package WHERE id='$packageId'";
    $fetchResult = $conn->query($fetchQuery);

    if ($fetchResult->num_rows == 1) {
        $row = $fetchResult->fetch_assoc();
        $detail = $row['detail'];
        $provider = $row['pid'];
    } else {
        // Handle case when package is not found
        $_SESSION['error_message'] = "Package not found.";
        header('location:packageadder.php');
        exit();
    }
} else {
    // Handle case when ID is not provided in the URL
    $_SESSION['error_message'] = "Package ID not provided.";
    header('location:packageadder.php');
    exit();
}

// Close the database connection

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Package</title>
    <!-- Add Bootstrap CSS link here -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-3" style="margin-left:250px;">
        <h2>Edit Package</h2>
        <?php if (isset($_SESSION['success_message'])): ?>
            <div id="successMessage" class="alert alert-success" role="alert">
                <?php echo $_SESSION['success_message']; ?>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div id="errorMessage" class="alert alert-danger" role="alert">
                <?php echo $_SESSION['error_message']; ?>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <script>
            // Automatically hide alert messages after 3 seconds
            setTimeout(function () {
                document.getElementById('successMessage').style.display = 'none';
                document.getElementById('errorMessage').style.display = 'none';
            }, 3000);
        </script>

        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <input type="hidden" name="editPackageId" value="<?php echo $packageId; ?>">
            <div class="form-group">
                <label for="editDetail">Detail:</label>
                <textarea class="form-control" id="editDetail" name="editDetail" rows="4"
                    required><?php echo $detail; ?></textarea>
            </div>
            <div class="form-group">
                <label for="editProvider">Select Provider:</label>
                <select class="form-control" id="editProvider" name="editProvider">
                    <?php foreach ($providerOptions as $providerId => $providerValue): ?>
                        <option value="<?php echo $providerId; ?>" <?php if ($provider == $providerId)
                               echo 'selected'; ?>>
                            <?php echo $providerValue; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <a href="packageadder.php" class="btn btn-info">Back</a>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
</body>

</html>