<?php
session_start();
require_once ('connection.php');
/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/
function getProviderName($providerId, $conn)
{
    $providerQuery = "SELECT option_value FROM providers WHERE id = $providerId";
    $providerResult = mysqli_query($conn, $providerQuery);
    if ($providerResult && mysqli_num_rows($providerResult) > 0) {
        $providerRow = mysqli_fetch_assoc($providerResult);
        return $providerRow['option_value'];
    }
    return 'N/A';
}
function generatePaginationLinks($totalRecords, $currentPage, $limit, $search = '', $pagesToShow = 5)
{
    $totalPages = ceil($totalRecords / $limit);
    $paginationLinks = '<div class="pagination">';
    if ($currentPage > 1) {
        $paginationLinks .= '<a href="?page=' . ($currentPage - 1) . '&search=' . $search . '">Previous</a>';
    }
    $startPage = max(1, $currentPage - floor($pagesToShow / 2));
    $endPage = min($totalPages, $startPage + $pagesToShow - 1);
    $startPage = max(1, $endPage - $pagesToShow + 1);
    for ($i = $startPage; $i <= $endPage; $i++) {
        if ($i == $currentPage) {
            $paginationLinks .= '<span class="current">' . $i . '</span>';
        } else {
            $paginationLinks .= '<a href="?page=' . $i . '&search=' . $search . '">' . $i . '</a>';
        }
    }

    // Next link
    if ($currentPage < $totalPages) {
        $paginationLinks .= '<a href="?page=' . ($currentPage + 1) . '&search=' . $search . '">Next</a>';
    }

    $paginationLinks .= '</div>';

    return $paginationLinks;
}
function getTotalRecords($status, $conn)
{
    $query = "SELECT COUNT(*) as total FROM product WHERE status = $status";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'];
}
function getProducts($status, $conn, $offset, $limit, $search = '')
{
    $searchCondition = '';
    if (!empty($search)) {
        $searchCondition = " AND phonenumber LIKE '%$search%'";
    }

    $query = "SELECT * FROM product WHERE status = $status $searchCondition LIMIT $offset, $limit";
    $result = $conn->query($query);
    return $result;
}
$limit = 20;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$notSoldTotal = getTotalRecords(1, $conn);
$notSoldProducts = getProducts(1, $conn, $offset, $limit, $search);
$soldTotal = getTotalRecords(0, $conn);
$soldProducts = getProducts(0, $conn, $offset, $limit, $search);
function getTotalCount($conn)
{
    $query = "SELECT COUNT(*) as total FROM product";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'];
}

function getSaleCount($conn)
{
    $query = "SELECT COUNT(*) as total FROM product WHERE status = 1";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'];
}

function getSoldCount($conn)
{
    $query = "SELECT COUNT(*) as total FROM product WHERE status = 0";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'];
}
$totalCount = getTotalCount($conn);
$saleCount = getSaleCount($conn);
$soldCount = getSoldCount($conn);
function getPackageDetail($pacid, $conn)
{
    $query = "SELECT * FROM package WHERE id = $pacid";
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        $package = $result->fetch_assoc();
        return $package['detail'];
    }
    return 'N/A';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="unnamed.png">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <title>List of Products</title>
 <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
        }

        .tables-container {
            padding-left: 300px;
            display: flex;
            gap: 20px;
            /* Adjust the gap between tables as needed */
        }

        table {
            border-collapse: collapse;
            max-width: 400px;
            /* Adjust the value based on your preference */
            margin-bottom: 0;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
            margin: 0;
            /* Remove any default margin */
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .pagination {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .pagination a {
            color: black;
            padding: 8px 16px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .pagination a:hover {
            background-color: #ddd;
        }

        .pagination .current {
            background-color: #4caf50;
            color: white;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .edit-button,
        .delete-button {
            padding: 8px;
            background-color: #4caf50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .edit-button:hover,
        .delete-button:hover {
            background-color: #45a049;
        }

        div #total {
            display: flex;
            /* Align items vertically centered */
        }

        h3,
        h4 {
            margin: 0;
            /* Remove any default margin */
            padding: 5px;
            /* Add padding for better spacing */
        }
    </style>
</head>
<?php include ('menuli.php') ?>

<body>
    <div class="tables-container">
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
        <div style="max-width:300px;">
            <div id="total">

                <h3>TotalProduct:</h3>
                <h4 style="color: blue;">
                    <?php echo $totalCount; ?>
                </h4>
                <h3>Sale:</h3>
                <h4 style="color: green;">
                    <?php echo $saleCount; ?>
                </h4>
                <h3>Sold:</h3>
                <h4 style="color: red;">
                    <?php echo $soldCount; ?>
                </h4>
            </div>
            <h2>Product</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>PhoneNumber</th>
                    <th>Cost</th>
                    <th>Price</th>
                    <th>Provider</th>
                    <th>Average Score</th>
                    <th>Package Detail</th>
                    <th>Action</th>
                </tr>
                <!-- Loop through the not sold products and display each row -->
                <?php while ($row = $notSoldProducts->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php echo $row['id']; ?>
                        </td>
                        <td>
                            <?php echo $row['phonenumber']; ?>
                        </td>
                        <td>
                            <?php echo $row['cost']; ?>
                        </td>
                        <td>
                            <?php echo $row['Price']; ?>
                        </td>
                        <td>
                            <?php echo getProviderName($row['provider_id'], $conn); ?>
                        </td>
                        <td>
                            <?php echo $row['avg_score']; ?>
                        </td>
                        <td><button style="border-radius: 5px; background-color: #0080ff;"
                                onclick="showPackageDetailModal(<?php echo $row['id']; ?>)">Package</button></td>
                        <td class="action-buttons">
                            <button class="edit-button"
                                onclick="location.href='edit_product.php?id=<?php echo $row['id']; ?>'">Edit</button>
                            <button class="delete-button" style="background-color: #cf0e65;"
                                onclick="confirmDelete(<?php echo $row['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
            <?php echo generatePaginationLinks($notSoldTotal, $page, $limit, $search); ?>
        </div>
        <div style="margin-left: 400px;padding-top: 3.5%;">
            <h2>Sale Product</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>PhoneNumber</th>
                    <th>Cost</th>
                    <th>Price</th>
                    <th>Provider</th>
                    <th>Package Detail</th>
                    <th>Average Score</th>

                </tr>
                <?php while ($row = $soldProducts->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php echo $row['id']; ?>
                        </td>
                        <td>
                            <?php echo $row['phonenumber']; ?>
                        </td>
                        <td>
                            <?php echo $row['cost']; ?>
                        </td>
                        <td>
                            <?php echo $row['Price']; ?>
                        </td>
                        <td>
                            <?php echo getProviderName($row['provider_id'], $conn); ?>
                        </td>
                        <td><button style="border-radius: 5px; background-color: #0080ff;"
                                onclick="showPackageDetailModal(<?php echo $row['id']; ?>)">Package</button></td>

                        <td>
                            <?php echo $row['avg_score']; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>

            <!-- Display pagination links for sold products -->
            <?php echo generatePaginationLinks($soldTotal, $page, $limit, $search); ?>
        </div>
        <!-- Search input -->
        <!-- Add this to the <body> section of your HTML -->
        <div>
            <h2>Search Product</h2>
            <input style=" height: 30px;" type="text" id="search" placeholder="Search by PhoneNumber...">
            <div id="search-results-container">
                <!-- Search results will be displayed here -->
            </div>


        </div>
    </div>

</body>

<!-- Modal -->
<style>
    /* Modal styles */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1000;
        /* Sit on top */
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgba(0, 0, 0, 0.5);
        /* Black w/ opacity */
    }

    .modal-content {
        background-color: #fefefe;
        margin: 15% auto;
        /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 30%;
        /* Could be more or less, depending on screen size */
    }

    /* Close button styles */
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
</style>

<!-- Modal HTML -->
<div id="packageDetailModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closePackageDetailModal()">&times;</span>
        <h2>Package Detail</h2>
        <p id="packageDetailContent"></p>
    </div>
</div>

<script>
    // Function to open the modal
    function openPackageDetailModal() {
        document.getElementById("packageDetailModal").style.display = "block";
    }

    // Function to close the modal
    function closePackageDetailModal() {
        document.getElementById("packageDetailModal").style.display = "none";
    }
</script>

<script>
    // Function to show the modal and populate it with package detail
    function showPackageDetailModal(productId) {
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function () {
            if (xhr.readyState === XMLHttpRequest.DONE) {
                if (xhr.status === 200) {
                    // Populate the modal with the package detail
                    document.getElementById("packageDetailContent").innerHTML = xhr.responseText;
                    // Show the modal
                    document.getElementById("packageDetailModal").style.display = "block";
                } else {
                    alert("Error: Failed to retrieve package detail.");
                }
            }
        };
        xhr.open("GET", "get_package_detail.php?id=" + productId, true);
        xhr.send();
    }

    // Function to close the modal
    function closePackageDetailModal() {
        document.getElementById("packageDetailModal").style.display = "none";
    }
</script>
<!-- Add this script in the head or before the closing body tag -->
<script>
    function confirmDelete(productId) {
        if (confirm("Are you sure you want to delete this product?")) {
            window.location.href = 'delete_product.php?id=' + productId;
        }
    }
</script>
<!-- Add this to the end of your HTML file -->
<script>
    function handleSearch() {
        // Get the search term from the input box
        var search = document.getElementById('search').value;

        // Send an AJAX request to fetch search results
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                // Update the search results container with the response
                document.getElementById('search-results-container').innerHTML = this.responseText;
            }
        };
        xhttp.open("GET", "search_product.php?search=" + search, true);
        xhttp.send();
    }

    // Attach an event listener to the search input
    document.getElementById('search').addEventListener('input', handleSearch);
</script>

</html>