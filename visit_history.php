<?php
session_start();
require_once "connection.php"; // Include your database connection file

// Define variables for pagination
$recordsPerPage = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $recordsPerPage;

// Initialize variables
$dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-d');
$dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-d', strtotime('+1 day'));
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Retrieve data count for pagination
$countQuery = "SELECT COUNT(*) AS total_records
               FROM visit_history vh
               LEFT JOIN user u ON vh.user_id = u.id
               WHERE vh.visit_datetime BETWEEN ? AND ? 
               AND (vh.ip_address LIKE ? OR vh.page_visited LIKE ? OR IFNULL(u.username, 'not login') LIKE ?)";
$countStmt = $conn->prepare($countQuery);
$searchTerm = "%$search%";
$countStmt->bind_param("sssss", $dateFrom, $dateTo, $searchTerm, $searchTerm, $searchTerm);
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalRecords = $countResult->fetch_assoc()['total_records'];

// Retrieve data from the visit_history table based on the date range, search query, and pagination
$query = "SELECT vh.*, IFNULL(u.username, 'not login') AS username
          FROM visit_history vh
          LEFT JOIN user u ON vh.user_id = u.id
          WHERE vh.visit_datetime BETWEEN ? AND ? 
          AND (vh.ip_address LIKE ? OR vh.page_visited LIKE ? OR IFNULL(u.username, 'not login') LIKE ?)
          ORDER BY vh.visit_datetime DESC
          LIMIT ?, ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssssssi", $dateFrom, $dateTo, $searchTerm, $searchTerm, $searchTerm, $offset, $recordsPerPage);
$stmt->execute();
$result = $stmt->get_result();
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
<style>/* Styles for the table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

table th, table td {
    padding: 8px;
    border: 1px solid #ddd;
    text-align: left;
}

/* Styles for the form */
form {
    margin-bottom: 20px;
}

form label {
    margin-right: 10px;
}

 /* Input group */
 .input-group {
            margin-bottom: 1rem;
        }

        /* Pagination */
        .pagination {
            margin-top: 1rem;
        }

        .pagination a {
            margin-right: 0.5rem;
            padding: 0.5rem 1rem;
            background-color: #007bff;
            color: #fff;
            border: 1px solid #007bff;
            border-radius: 0.25rem;
            text-decoration: none;
        }

        .pagination a:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .pagination a:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
</style>
<?php include('menuli.php') ?>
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
window.setTimeout(function() {
   document.querySelectorAll('.error_message, .success_message').forEach(function(message) {
     message.style.display = 'none';
   });
}, 3000);
</script>
<h1>Visit History</h1>

<!-- Date filter -->
<form method="GET" action="">
    <label for="date_from">From:</label>
    <input type="date" name="date_from" value="<?= $dateFrom ?>">
    <label for="date_to">To:</label>
    <input type="date" name="date_to" value="<?= $dateTo ?>">
    <button type="submit">Filter</button>
</form>

<!-- Search box -->
<form method="GET" action="">
    <label for="search">Search:</label>
    <input type="text" name="search" value="<?= $search ?>">
    <button type="submit">Search</button>
</form>

<!-- Display data in table -->
<table border="1">
    <thead>
        <tr>
            <th>User ID</th>
            <th>Username</th>
            <th>IP Address</th>
            <th>Page Visited</th>
            <th>Visit Datetime</th>
        </tr>
    </thead>
    <tbody>
    <tbody>
<?php 
$found = false; // Flag to track if any matching records were found
while ($row = $result->fetch_assoc()): 
    // Check if any of the fields contain the keyword
    if (stripos($row['user_id'], $search) !== false ||
        stripos($row['username'], $search) !== false ||
        stripos($row['ip_address'], $search) !== false ||
        stripos($row['page_visited'], $search) !== false ||
        stripos($row['visit_datetime'], $search) !== false) {
        $found = true; // Set the flag to true if a matching record is found
?>
    <tr>
        <td><?= $row['user_id'] ?></td>
        <td><?= $row['username'] ?></td>
        <td><?= $row['ip_address'] ?></td>
        <td><?= $row['page_visited'] ?></td>
        <td><?= $row['visit_datetime'] ?></td>
    </tr>
<?php 
    }
endwhile; 
?>

<?php if (!$found): ?>
    <tr>
        <td colspan="5">No matching records found.</td>
    </tr>
<?php endif; ?>
</tbody>


</table>

<!-- Pagination -->
<?php if ($totalRecords > $recordsPerPage): ?>
    <div>
        <?php if ($page > 1): ?>
            <a href="?page=<?= $page - 1 ?>&date_from=<?= $dateFrom ?>&date_to=<?= $dateTo ?>&search=<?= $search ?>">Previous</a>
        <?php endif; ?>
        <?php if ($totalRecords > $offset + $recordsPerPage): ?>
            <a href="?page=<?= $page + 1 ?>&date_from=<?= $dateFrom ?>&date_to=<?= $dateTo ?>&search=<?= $search ?>">Next</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
     

        <!-- Add these links to include Bootstrap CSS and JS files -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

    </div>

    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <!-- Logout Modal-->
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
   
</body>
</html>
