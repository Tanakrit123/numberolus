<?php
require_once ('connection.php');
session_start();


/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/

//Function to fetch user based on search and pagination
function fetchUsers($conn, $search = '', $page = 1, $perPage = 10)
{
    $offset = ($page - 1) * $perPage;

    // Base query
    $query = "SELECT * FROM user";

    // Add search condition if provided
    if (!empty($search)) {
        $query .= " WHERE username LIKE '%$search%' OR email LIKE '%$search%' OR firstname LIKE '%$search%' OR lastname LIKE '%$search%'";
    }

    // Add pagination
    $query .= " LIMIT $perPage OFFSET $offset";

    // Execute query
    $result = mysqli_query($conn, $query);

    if ($result) {
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        return [];
    }
}

// Function to get the total number of user (for pagination)
function getTotalUsers($conn, $search = '')
{
    // Base query
    $query = "SELECT COUNT(*) as total FROM user";
    $result = mysqli_query($conn, $query);
    // Add search condition if provided
    if (!empty($search)) {
        $query .= " WHERE username LIKE '%$search%' OR email LIKE '%$search%' OR firstname LIKE '%$search%' OR lastname LIKE '%$search%'";
    }

    // Execute query
    $result = mysqli_query($conn, $query);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    } else {
        return 0;
    }
}

// Handling pagination and search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;

// Fetch user and total count for pagination
$users = fetchUsers($conn, $search, $page);
$totalUsers = getTotalUsers($conn, $search);
$perPage = 10;

// Calculate total pages for pagination
$totalPages = ceil($totalUsers / $perPage);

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
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
</head>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 20px;
    }

    table,
    th,
    td {
        border: 1px solid #ddd;
    }

    th,
    td {
        padding: 10px;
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
        padding: 10px;
        margin: 0 5px;
        text-decoration: none;
        color: black;
    }

    .pagination a.active {
        background-color: #4CAF50;
        color: white;
    }

    .success_message {
        color: green;

    }

    /* Error message style */
    .error_message {
        color: red;

    }
</style>
<?php include ('menuli.php') ?>

<body>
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
    <div id="content">
        <h2>User List</h2>
        <h7>จำนวนสมาชิกทั้งหมด :
            <?php echo $totalUsers ?>
        </h7>
        <!-- Search Box -->
        <form action="" method="get">
            <label for="search">Search:</label>
            <input type="text" name="search" id="search" value="<?= htmlspecialchars($search) ?>">
            <input type="submit" value="Search">
        </form>


        <!-- User Table -->
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Lastactive</th>
                <th>Register Date</th>
                <th>Actions</th>
                <th>Locations</th>
                <th>Items on Cart</th> <!-- New column for Basket -->
            </tr>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td>
                        <?= $user['id'] ?>
                    </td>
                    <td>
                        <?= $user['username'] ?>
                    </td>
                    <td>
                        <?= $user['email'] ?>
                    </td>
                    <td>
                        <?= $user['firstname'] ?>
                    </td>
                    <td>
                        <?= $user['lastname'] ?>
                    </td>
                    <td>
                        <?= $user['lastactive'] ?>
                    </td>
                    <td>
                        <?= $user['regisdate'] ?>
                    </td>

                    <td>
                        <a href="edit_user.php?id=<?= $user['id'] ?>">Edit</a>
                        <a href="delete_user.php?id=<?= $user['id'] ?>"
                            onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                    </td>
                    <td>
                        <a href="user_locations.php?user_id=<?= $user['id'] ?>">View Locations</a>
                    </td>
                    <td>
                        <!-- Link to user's basket with user ID as parameter -->
                        <a href="viewcart.php?user_id=<?= $user['id'] ?>">View Cart</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>




        <!-- Pagination Links -->
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?search=<?= htmlspecialchars($search) ?>&page=<?= $i ?>"
                    class="<?= $i === $page ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
        <script>
            window.setTimeout(function () {
                document.querySelectorAll('.error_message, .success_message').forEach(function (message) {
                    message.style.display = 'none';
                });
            }, 3000);
        </script>





    </div>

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