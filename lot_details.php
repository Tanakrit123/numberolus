<?php
session_start();
require_once "connection.php";

// Pagination variables
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Initialize search variable
$search = '';

// Check if search term is provided
if (isset($_GET['search'])) {
    // Sanitize search term to prevent SQL injection
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// Construct the query based on the search term
$query = "SELECT DISTINCT lot_id FROM lot_item";
if (!empty($search)) {
    $query .= " WHERE lot_id LIKE '%$search%'";
}
$query .= " LIMIT $offset, $records_per_page";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lot Details</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="unnamed.png">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
	<link href="css/sb-admin-2.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
</head>
<?php include ('menuli.php') ?>

<body>
    <div id="content">

        <?php
        // Display success or error messages
        if (isset($_SESSION['success_message'])) {
            echo '<p class="success_message" style="color: green;">' . $_SESSION['success_message'] . '</p>';
            unset($_SESSION['success_message']);
        } elseif (isset($_SESSION['error_message'])) {
            echo '<p <p class="error_message"style="color: red;">' . $_SESSION['error_message'] . '</p>';
            unset($_SESSION['error_message']);
        }
        ?>
        <script>
            window.setTimeout(function () {
                document.querySelectorAll('.error_message, .success_message').forEach(function (message) {
                    message.style.display = 'none';
                });
            }, 3000);
        </script>
        <h1>Lot Details</h1>

        <?php
        // Check if the search parameter is set
        if (isset($_GET['search'])) {
            $search = $_GET['search'];
            $search_query = "SELECT DISTINCT lot_id FROM lot_item WHERE lot_id LIKE '%$search%'";
            $result = mysqli_query($conn, $search_query);
        } else {
            $query = "SELECT DISTINCT lot_id FROM lot_item LIMIT $offset, $records_per_page";
            $result = mysqli_query($conn, $query);
        }
        ?>
        <form method="GET" action="">
            <div style="max-width: 500px;" class="input-group mb-3">
                <input type="text" class="form-control" placeholder="Search by Lot ID" name="search"
                    value="<?php echo htmlspecialchars($search); ?>">
                <div class="input-group-append">
                    <button class="btn btn-outline-secondary" type="submit">Search</button>
                </div>
            </div>
        </form>

        <!-- Display search results in a table -->
        <table class="table">
            <thead>
                <tr>
                    <th>Lot ID</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td>
                            <?php echo $row['lot_id']; ?>
                        </td>
                        <td>
                            <button class="btn btn-primary" data-toggle="modal" data-target="#lotDetailsModal"
                                onclick="showLotDetails('<?php echo $row['lot_id']; ?>')">
                                View Details
                            </button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php
        // Count total number of records
        $total_records_query = "SELECT COUNT(DISTINCT lot_id) AS total_records FROM lot_item";
        $total_records_result = mysqli_query($conn, $total_records_query);
        $total_records_row = mysqli_fetch_assoc($total_records_result);
        $total_records = $total_records_row['total_records'];

        // Calculate total pages
        $total_pages = ceil($total_records / $records_per_page);

        // Render pagination links
        echo "<ul class='pagination'>";
        for ($i = 1; $i <= $total_pages; $i++) {
            echo "<li class='page-item'><a class='page-link' href='?page=$i&search=" . urlencode($search) . "'>$i</a></li>";
        }
        echo "</ul>";
        ?>

        <!-- The Lot Details Modal -->
        <div class="modal fade" id="lotDetailsModal" data-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"></h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <!-- Content will be dynamically populated here -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap core JavaScript -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

        <script>
            function showLotDetails(lotId) {
                // Perform AJAX request to fetch lot details
                $.ajax({
                    url: 'get_lot_details.php',
                    type: 'POST',
                    data: { lotId: lotId },
                    success: function (response) {
                        // Parse the JSON response
                        var details = JSON.parse(response);

                        // Build the HTML table
                        var tableHtml = "<table class='table'>";
                        tableHtml += "<thead><tr><th>Provider Name</th><th>Amount on lot</th><th>Product Count</th><th>Sold</th><th>Sale</th></tr></thead>";
                        tableHtml += "<tbody>";

                        // Loop through the details and add rows to the table
                        details.forEach(function (provider) {
                            tableHtml += "<tr>";
                            tableHtml += "<td>" + provider.Provider_Name + "</td>";
                            tableHtml += "<td>" + provider.Provider_Amount + "</td>";
                            tableHtml += "<td>" + provider.Product_Count + "</td>";
                            tableHtml += "<td>" + provider.Sold_Product_Count + "</td>";
                            tableHtml += "<td>" + provider.Sale_Product_Count + "</td>";

                            tableHtml += "</tr>";
                        });

                        tableHtml += "</tbody></table>";

                        // Populate modal with the HTML table and set Lot ID in modal title
                        $('#lotDetailsModal .modal-body').html(tableHtml);
                        $('#lotDetailsModal .modal-title').html('Lot Detail: ' + lotId);

                        // Show the modal
                        $('#lotDetailsModal').modal('show');
                    },
                    error: function (xhr, status, error) {
                        console.error('Failed to fetch lot details:', error);
                    }
                });
            }
            $('#lotDetailsModal').on('hidden.bs.modal', function (e) {
                $('.modal-backdrop').remove();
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