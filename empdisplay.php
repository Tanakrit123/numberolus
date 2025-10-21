<?php
require_once ('connection.php');
session_start();


/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/


// Initialize variables
$employees = [];
$totalRecords = 0;
$recordsPerPage = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $recordsPerPage;

// Fetch employee data with job position
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT e.*, j.position as job_position FROM employee e
              JOIN jobposition j ON e.Job_id = j.id
              WHERE e.username LIKE '%$search%' OR
                    e.firstname LIKE '%$search%' OR
                    e.lastname LIKE '%$search%' OR
                    j.position LIKE '%$search%'
              LIMIT $offset, $recordsPerPage";

    $result = mysqli_query($conn, $query);

    // Check for errors
    if (!$result) {
        die('Error fetching search results: ' . mysqli_error($conn));
    }

    // Fetch results as an associative array
    $employees = mysqli_fetch_all($result, MYSQLI_ASSOC);

    // Count total records for pagination
    $totalRecordsQuery = "SELECT COUNT(*) AS total FROM employee
                          WHERE username LIKE '%$search%' OR
                                firstname LIKE '%$search%' OR
                                lastname LIKE '%$search%' OR
                                (SELECT position FROM jobposition WHERE id = Job_id) LIKE '%$search%'";
    $totalRecordsResult = mysqli_query($conn, $totalRecordsQuery);
    $totalRecords = mysqli_fetch_assoc($totalRecordsResult)['total'];
} else {
    // If no search query, show all employees (or adjust as needed)
    $query = "SELECT e.*, j.position as job_position FROM employee e
              JOIN jobposition j ON e.Job_id = j.id
              LIMIT $offset, $recordsPerPage";

    $result = mysqli_query($conn, $query);

    // Check for errors
    if (!$result) {
        die('Error fetching employee data: ' . mysqli_error($conn));
    }

    // Fetch results as an associative array
    $employees = mysqli_fetch_all($result, MYSQLI_ASSOC);

    // Count total records for pagination
    $totalRecordsQuery = "SELECT COUNT(*) AS total FROM employee";
    $totalRecordsResult = mysqli_query($conn, $totalRecordsQuery);
    $totalRecords = mysqli_fetch_assoc($totalRecordsResult)['total'];
}

// Close the database connection

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Permission</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="unnamed.png">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
 <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
</head>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }



    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    table,
    th,
    td {
        border: 1px solid #ddd;
    }

    th,
    td {
        padding: 12px;
        text-align: left;
    }

    th {
        background-color: #f2f2f2;
    }

    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }

    .pagination a {
        color: black;
        padding: 8px 16px;
        text-decoration: none;
        transition: background-color .3s;
    }

    .pagination a.active {
        background-color: #4caf50;
        color: white;
    }

    .pagination a:hover:not(.active) {
        background-color: #ddd;
    }

    /* Style for Edit button */
    a.edit-link {
        background-color: #007bff;
        color: #fff;
        padding: 5px 10px;
        border-radius: 5px;
        text-decoration: none;
    }

    /* Style for Delete button */
    a.delete-link {
        background-color: #dc3545;
        color: #fff;
        padding: 5px 10px;
        border-radius: 5px;
        text-decoration: none;
    }

    /* Style for View Address button */
    a.address-link {
        background-color: #28a745;
        color: #fff;
        padding: 5px 10px;
        border-radius: 5px;
        text-decoration: none;
    }
</style>
<?php include ('menuli.php') ?>

<body>
    <div id="content">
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


         <h2>Employee List</h2>
        <form method="get" action="empdisplay.php" class="form-inline mt-3">
            <div class="input-group">
                <label for="search" class="sr-only">Search:</label>
                <input type="text" name="search" id="search" class="form-control"
                    value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                    placeholder="Search...">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </div>
        </form>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Birthdate</th>
                <th>Gender</th>
                <th>Job Position</th>
                <th>Action</th>
                <th>Address</th>
            </tr>

            <?php foreach ($employees as $employee): ?>
                <tr>
                    <td>
                        <?= $employee['id'] ?>
                    </td>
                    <td>
                        <?= $employee['username'] ?>
                    </td>
                    <td>
                        <?= $employee['firstname'] ?>
                    </td>
                    <td>
                        <?= $employee['lastname'] ?>
                    </td>
                    <td>
                        <?= $employee['birthdate'] ?>
                    </td>
                    <td>
                        <?= $employee['gender'] ?>
                    </td>
                    <td>
                        <?= $employee['job_position'] ?>
                    </td>
                    <td>
                        <a href="empedit.php?id=<?= $employee['id'] ?>" class="edit-link">Edit</a>
                        <a href="delete_emp.php?id=<?= $employee['id'] ?>" class="delete-link"
                            onclick="return confirm('Are you sure you want to delete this employee?')">Delete</a>
                    <td> <button class="btn btn-sm btn-success view-address" data-employee-id="<?= $employee['id'] ?>"
                            data-toggle="modal" data-target="#addressModal">View Address</button>
                    </td>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <script
            src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>


        <!-- Add the following code before the closing </body> tag -->
        <div class="modal fade" id="addressModal" tabindex="-1" role="dialog" aria-labelledby="addressModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addressModalLabel">Employee Address Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div id="addressDetails"></div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const viewAddressButtons = document.querySelectorAll('.view-address');
                const addressDetailsContainer = document.getElementById('addressDetails');

                viewAddressButtons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        const employeeId = button.dataset.employeeId;
                        fetchAddressDetails(employeeId);
                    });
                });

                function fetchAddressDetails(employeeId) {
                    fetch('fetch_address.php?employee_id=' + employeeId)
                        .then(response => response.json())
                        .then(data => {
                            renderAddressDetails(data);
                        })
                        .catch(error => console.error('Error fetching address details:', error));
                }

                function renderAddressDetails(addressData) {
                    if (addressData.error) {
                        addressDetailsContainer.innerHTML = '<p>Error fetching address details</p>';
                        return;
                    }

                    addressDetailsContainer.innerHTML = `
                <p><strong>บ้านเลขที่:</strong> ${addressData.house_no}</p>
                <p><strong>หมู่ที่:</strong> ${addressData.village}</p>
                <p><strong>ตำบล:</strong> ${addressData.subdistrict}</p>
                <p><strong>อำเภอ:</strong> ${addressData.district}</p>
                <p><strong>จังหวัด:</strong> ${addressData.province}</p>
                <p><strong>รหัสไปรษณีย์:</strong> ${addressData.postcode}</p>
            `;
                }
            });
        </script>


        <div class="pagination">
            <?php
            $totalPages = ceil($totalRecords / $recordsPerPage);

            // Display previous page link
            if ($page > 1) {
                $prevPage = $page - 1;
                echo "<a href='empdisplay.php?page=$prevPage" . (isset($_GET['search']) ? "&search={$_GET['search']}" : '') . "'>&laquo; Previous</a>";
            }

            // Display current page and next page link
            echo "<a href='empdisplay.php?page=$page" . (isset($_GET['search']) ? "&search={$_GET['search']}" : '') . "' class='active'>$page</a>";

            if ($page < $totalPages) {
                $nextPage = $page + 1;
                echo "<a href='empdisplay.php?page=$nextPage" . (isset($_GET['search']) ? "&search={$_GET['search']}" : '') . "'>Next &raquo;</a>";
            }
            ?>
        </div>
        <script>
            window.setTimeout(function () {
                document.querySelectorAll('.error_message, .success_message').forEach(function (message) {
                    message.style.display = 'none';
                });
            }, 3000);
        </script>
    </div>

</body>

</html>