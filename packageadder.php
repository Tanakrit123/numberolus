<?php
session_start();
require_once ('connection.php');
/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $detail = $_POST['detail'];
    $provider = $_POST['provider'];

    // Prepare and execute SQL query to insert data into the package table
    $insertQuery = "INSERT INTO package (detail, pid) VALUES ('$detail', '$provider')";

    if (mysqli_query($conn, $insertQuery)) {
        // If insertion is successful, redirect back to the same page with success message
        $_SESSION['success_message'] = "Package added successfully.";
        header("Location: " . $_SERVER['PHP_SELF']); // Redirect to the same page
        exit();
    } else {
        // If insertion fails, set error message
        $_SESSION['error_message'] = "Error adding package: " . mysqli_error($conn);
        exit();
    }
}
$fetchQuery = "SELECT * FROM package";
$fetchResult = $conn->query($fetchQuery);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Package</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="unnamed.png">
    <title>Product&Users Management</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
 <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>>
</head>

<body>
    <?php include ('menuli.php') ?>
    <div class="container mt-3" style="margin-left:250px;">
        <h2>Add Package</h2>
        <?php if (isset($_SESSION['success_message']) || isset($_SESSION['error_message'])): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    <?php if (isset($_SESSION['success_message'])): ?>
                        Swal.fire({
                            title: 'Success!',
                            text: '<?php echo $_SESSION['success_message']; ?>',
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 3000 // 3 seconds
                        }).then(() => {
                            <?php unset($_SESSION['success_message']); ?>
                        });
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error_message'])): ?>
                        Swal.fire({
                            title: 'Error!',
                            text: '<?php echo $_SESSION['error_message']; ?>',
                            icon: 'error',
                            showConfirmButton: false,
                            timer: 3000 // 3 seconds
                        }).then(() => {
                            <?php unset($_SESSION['error_message']); ?>
                        });
                    <?php endif; ?>
                });
            </script>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label for="detail">Detail:</label>
                <textarea class="form-control" id="detail" name="detail" rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label for="provider">Select Provider:</label>
                <select class="form-control" id="provider" name="provider">
                    <?php foreach ($providerOptions as $providerId => $providerValue): ?>
                        <option value="<?php echo $providerId; ?>">
                            <?php echo $providerValue; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Add Package</button>
        </form>

        <h2 class="mt-5">Package Data</h2>

        <!-- Search box and filter by provider -->
        <div class="form-row mb-3">
            <div class="col-md-6">
                <input type="text" class="form-control" id="searchInput" placeholder="Search">
            </div>
            <div class="col-md-6">
                <select class="form-control" id="filterProvider">
                    <option value="">All Providers</option>
                    <?php foreach ($providerOptions as $providerId => $providerValue): ?>
                        <option value="<?php echo $providerId; ?>">
                            <?php echo $providerValue; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Package data table -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Provider-ID</th>
                    <th>Provider</th>
                    <th>Detail</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="packageTableBody">
                <?php
                // Display package data in the table
                if ($fetchResult->num_rows > 0) {
                    while ($row = $fetchResult->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . $row['id'] . '</td>';

                        // Fetch provider name based on pid
                        $providerQuery = "SELECT option_value FROM providers WHERE id = " . $row['pid'];
                        $providerResult = $conn->query($providerQuery);
                        $providerName = $providerResult->fetch_assoc()['option_value'];

                        // Add the class 'providerIdColumn' to the cell
                        echo '<td class="providerIdColumn">' . $row['pid'] . '</td>';
                        echo '<td>' . $providerName . '</td>';
                        echo '<td>' . $row['detail'] . '</td>';
                        echo '<td>';
                        echo '<a href="edit_package.php?id=' . $row['id'] . '" class="btn btn-info btn-sm">Edit</a>';
                        // Display delete confirmation form
                        echo '<form action="delete_package.php" method="post"  style="display:inline-block;">';
                        echo '<input type="hidden" name="package_id" value="' . $row['id'] . '">';
                        echo '<button type="submit" name="confirm_delete" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\')">Delete</button>';
                        echo '</form>';
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="4">No data available</td></tr>';
                }

                ?>
            </tbody>
        </table>
    </div>

    <!-- Add Bootstrap JS and jQuery links here -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <!-- Script for search and filter -->
    <script>
        $(document).ready(function () {
            // Handle search input changes
            $('#searchInput').on('input', function () {
                filterTable();
            });

            // Handle filter by provider changes
            $('#filterProvider').on('change', function () {
                filterTable();
            });

            function filterTable() {
                var searchTerm = $('#searchInput').val().toLowerCase();
                var selectedProviderId = $('#filterProvider').val();

                // Filter table rows based on search and provider
                $('#packageTableBody tr').each(function () {
                    var providerId = $(this).find('.providerIdColumn').text().toLowerCase();
                    var searchText = $(this).text().toLowerCase();

                    // Update this line to use strict equality (===)
                    var providerMatch = (selectedProviderId === '' || providerId === selectedProviderId);
                    var searchMatch = (searchText.includes(searchTerm));

                    $(this).toggle(providerMatch && searchMatch);
                });
            }
        });
    </script>
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="color: black; ">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">ออกจากระบบ</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">คุณต้องการออกจากระบบไช่หรือไม่</div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" type="button" data-dismiss="modal">ยกเลิก</button>
                        <a class="btn btn-primary" href="logout.php">ไช่</a>
                    </div>
                </div>
            </div>
        </div>
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>