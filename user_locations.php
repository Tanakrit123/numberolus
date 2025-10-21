<?php
// user_locations.php

require_once "connection.php";

// Get the user ID from the URL parameter
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

// Fetch user details
$sql_user = "SELECT * FROM user WHERE id = $user_id";
$result_user = mysqli_query($conn, $sql_user);

if (!$result_user || mysqli_num_rows($result_user) == 0) {
    echo "User not found.";
    exit();
}

$user = mysqli_fetch_assoc($result_user);

// Fetch location associated with the user
$sql_locations = "SELECT * FROM location WHERE user_id = $user_id";
$result_locations = mysqli_query($conn, $sql_locations);

$locations = [];

if ($result_locations) {
    $locations = mysqli_fetch_all($result_locations, MYSQLI_ASSOC);
}

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User location</title>
    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 20px;
    }

    table, th, td {
        border: 1px solid #ddd;
    }

    th, td {
        padding: 10px;
        text-align: left;
    }

    th {
        background-color: #f2f2f2;
    }

    .chart-container {
        width: 80%;
        margin: 20px auto;
    }
</style>

<body id="page-top">

<div id="wrapper">

    <!-- ... Sidebar and Navigation code (SB Admin 2) ... -->

    <button style="height: 50px;border-radius: 10px;background-color:skyblue;" onclick="moveBack()">Move Back</button>

<script>
function moveBack() {
    // Use the browser's history to navigate back
    window.history.back();
}
</script>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <!-- ... Topbar and Navbar code (SB Admin 2) ... -->

            <div class="container-fluid">


                <h1 class="h3 mb-4 text-gray-800">User location - <?= $user['username'] ?></h1>

                <!-- Display user details -->
                <div>
                    <strong>User ID:</strong> <?= $user['id'] ?><br>
                    <strong>Username:</strong> <?= $user['username'] ?><br>
                    <!-- Add other user details as needed -->
                </div>

                <!-- Display user location -->
                <table>
                    <tr>
                        <th>Location ID</th>
                        <th>House No.</th>
                        <th>Village No.</th>
                        <th>Subdistrict</th>
                        <th>District</th>
                        <th>Province</th>
                        <th>Zipcode</th>
                        <!-- Add other location details as needed -->
                    </tr>
                    <?php foreach ($locations as $location) : ?>
                        <tr>
                            <td><?= $location['id'] ?></td>
                            <td><?= $location['houseno'] ?></td>
                            <td><?= $location['villageno'] ?></td>
                            <td><?= $location['subdistrict'] ?></td>
                            <td><?= $location['district'] ?></td>
                            <td><?= $location['province'] ?></td>
                            <td><?= $location['postcode'] ?></td>
                            <!-- Add other location details as needed -->
                        </tr>
                    <?php endforeach; ?>
                </table>

            </div>

        </div>

        <!-- ... Footer code (SB Admin 2) ... -->
    </div>

</div>

<!-- Bootstrap CSS -->
<link href="path/to/bootstrap/css/bootstrap.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="path/to/jquery/jquery.min.js"></script>

<!-- Bootstrap JS -->
<script src="path/to/bootstrap/js/bootstrap.min.js"></script>

</body>
</html>
