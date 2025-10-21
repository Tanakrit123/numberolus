<?php
require_once ('connection.php');
session_start();
/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/

// Function to fetch all permissions
function getPermissions($conn, $searchTerm = null)
{
    $query = "SELECT * FROM permission";
    if ($searchTerm) {
        $query .= " WHERE pname LIKE '%$searchTerm%' OR pagesrc LIKE '%$searchTerm%'";
    }
    $result = mysqli_query($conn, $query);
    if (!$result) {
        die("Database error: " . mysqli_error($conn));
    }
    return $result;
}
function deletePermission($conn, $permissionId)
{
    $checkQuery = "SELECT COUNT(*) AS count FROM access_permission WHERE permis_id = ?";
    $checkStmt = mysqli_prepare($conn, $checkQuery);
    mysqli_stmt_bind_param($checkStmt, "i", $permissionId);
    mysqli_stmt_execute($checkStmt);
    mysqli_stmt_bind_result($checkStmt, $count);
    mysqli_stmt_fetch($checkStmt);
    mysqli_stmt_close($checkStmt);
    if ($count > 0) {
        $_SESSION['error_message'] = "Cannot delete the permission. It is in use by existing records.";
        return;
    }
    $deleteQuery = "DELETE FROM permission WHERE id = ?";
    $deleteStmt = mysqli_prepare($conn, $deleteQuery);
    mysqli_stmt_bind_param($deleteStmt, "i", $permissionId);
    if (!$count) {
        $result = mysqli_stmt_execute($deleteStmt);
        if (!$result) {
            die("Database error: " . mysqli_error($conn));
        }
        $_SESSION['success_message'] = "Permission deleted successfully.";
    }
    mysqli_stmt_close($deleteStmt);
}

if (isset($_POST['delete_permission'])) {
    $deletePermissionId = $_POST['delete_permission'];
    deletePermission($conn, $deletePermissionId);
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submitEdit'])) {
    $editPname = $_POST["editPname"];
    $editPermissionId = $_POST["editPermissionId"];
    $query_edit_permission = "UPDATE permission SET pname = ? WHERE id = ?";
    $stmt_edit_permission = mysqli_prepare($conn, $query_edit_permission);
    mysqli_stmt_bind_param($stmt_edit_permission, "si", $editPname, $editPermissionId);
    $result_edit_permission = mysqli_stmt_execute($stmt_edit_permission);
    if ($result_edit_permission) {
        $_SESSION['success_message'] = "Permission updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating permission. Please try again.";
    }
    mysqli_stmt_close($stmt_edit_permission);
    if ($_FILES['editFile']['error'] === 0) {
        $filename = basename($_FILES['editFile']['name']);
        $query_update_pagesrc = "UPDATE permission SET pagesrc = ? WHERE id = ?";
        $stmt_update_pagesrc = mysqli_prepare($conn, $query_update_pagesrc);
        mysqli_stmt_bind_param($stmt_update_pagesrc, "si", $filename, $editPermissionId);
        $result_update_pagesrc = mysqli_stmt_execute($stmt_update_pagesrc);
        if ($result_update_pagesrc) {
            $_SESSION['success_message'] = "Permission updated successfully!";
        } else {
            $_SESSION['error_message'] = "Error updating permission. Please try again.";
        }
        mysqli_stmt_close($stmt_update_pagesrc);
    }
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}
function dropPermission($conn, $permissionId)
{
    $deleteQuery = "DELETE FROM access_permission WHERE permis_id = ?";
    $deleteStmt = mysqli_prepare($conn, $deleteQuery);
    mysqli_stmt_bind_param($deleteStmt, "i", $permissionId);
    $result = mysqli_stmt_execute($deleteStmt);
    mysqli_stmt_close($deleteStmt);

    if ($result) {
        $_SESSION['success_message'] = "All related records deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Failed to delete related records: " . mysqli_error($conn);
    }
}


if (isset($_POST['drop_permission'])) {
    $dropPermissionId = $_POST['drop_permission'];
    dropPermission($conn, $dropPermissionId);
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['pname'])) {
        $permissionName = mysqli_real_escape_string($conn, $_POST['pname']);
        if ($_FILES['file']['error'] === 0) {
            $filename = basename($_FILES['file']['name']);
            $insertQuery = "INSERT INTO permission (pname, pagesrc) VALUES ('$permissionName', '$filename')";
            if (mysqli_query($conn, $insertQuery)) {
                $_SESSION['success_message'] = "Permission added successfully!";
            } else {
                $_SESSION['error_message'] = "Failed to add permission: " . mysqli_error($conn);
            }
        } else {
            $_SESSION['error_message'] = "File upload error: " . $_FILES['file']['error'];
        }
    } else {
        $_SESSION['error_message'] = "ใส่ข้อมูลให้ครบ";
    }
}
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
<?php include ('menuli.php') ?>

<body>
    <div class="container-fluid">
        <div id="content">
            <h2>Add Permission</h2>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data"
                class="needs-validation w-50 " novalidate>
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
                <div class="mb-3">
                    <label for="pname" class="form-label">Permission Name:</label>
                    <input type="text" id="pname" name="pname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="file" class="form-label">Upload File:</label>
                    <input type="file" id="file" name="file" class="form-control" accept=".php" required>
                </div> 
                <button type="submit"  class="btn btn-success " >Add Permission</button>
            </form>
            <hr>
            <div class="mb-3">
                <label for="search">Search:</label>
                <input type="text" id="search" class="form-control" placeholder="Enter search term">
            </div>
            <h2>Permissions</h2>
            <table class="table table-bordered ">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Page Source</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="permissionsTableBody">
                <?php
$permissions = getPermissions($conn);
while ($row = mysqli_fetch_assoc($permissions)) {
    echo '<tr>';
    echo '<td>' . $row['id'] . '</td>';
    echo '<td class="pname">' . $row['pname'] . '</td>';
    echo '<td class="pagesrc">' . $row['pagesrc'] . '</td>';
    echo '<td>
        <button type="button" class="btn btn-primary btn-sm edit-btn" 
                data-id="' . $row['id'] . '" 
                data-pname="' . $row['pname'] . '" 
                data-pagesrc="' . $row['pagesrc'] . '" 
                data-toggle="modal" 
                data-target="#editModal">Edit</button>
        <form id="delete_permission_' . $row['id'] . '" method="post" style="display:inline;">
            <input type="hidden" name="delete_permission" value="' . $row['id'] . '">
            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(' . $row['id'] . ')">Delete</button>
        </form>
        <form method="post" style="display:inline;">
            <input type="hidden" name="drop_permission" value="' . $row['id'] . '">
            <button type="button" class="btn btn-warning btn-sm drop-btn">Drop</button>
        </form>
    </td>';
    echo '</tr>';
}
?>

</tbody>

            </table>
            <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit Permission</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="editForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post"
                                enctype="multipart/form-data">
                                <!-- Your existing form fields go here -->
                                <div class="mb-3">
                                    <label for="editPname" class="form-label">Edit Permission Name:</label>
                                    <input type="text" id="editPname" name="editPname" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editFile" class="form-label">Edit File:</label>
                                    <input type="file" id="editFile" name="editFile" class="form-control" accept=".php">
                                </div>
                                <div class="mb-3">
                                    <label for="editPagesrc" class="form-label">Current Page Source:</label>
                                    <input type="text" id="editPagesrc" name="editPagesrc" class="form-control"
                                        readonly>
                                </div>
                                <input type="hidden" id="editPermissionId" name="editPermissionId">
                                <button type="submit" name="submitEdit" class="btn btn-primary">Save Changes</button>
                                <button type="button" class="btn btn-secondary" id="cancelEdit"
                                    data-dismiss="modal">Cancel</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Include jQuery -->
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
    function confirmDelete(permissionId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You want to delete this permission?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // If user confirms, submit the form
                document.getElementById('delete_permission_' + permissionId).submit();
            }
        });
    }
</script>

<div class="modal fade" id="dropModal" tabindex="-1" role="dialog" aria-labelledby="dropModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dropModalLabel">Drop Permission</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to drop this permission?</p>
                <form method="post">
                    <input type="hidden" id="dropPermissionId" name="drop_permission">
                    <button type="submit" class="btn btn-warning">Drop</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>
            <script>
                $(document).ready(function () {
                    // Handle search input changes
                    $('#search').on('input', function () {
                        var searchTerm = $(this).val().toLowerCase();
                        $.ajax({
                            url: 'permis_search.php', // Replace with your PHP file for handling AJAX search
                            type: 'POST',
                            data: { searchTerm: searchTerm },
                            success: function (data) {
                                $('#permissionsTableBody').html(data);
                            }
                        });
                    });

                    $('.edit-btn').on('click', function () {
                        var permissionId = $(this).data('id');
                        var pname = $(this).data('pname');
                        var pagesrc = $(this).data('pagesrc');

                        // Fill in the edit form with existing data
                        $('#editPname').val(pname);
                        $('#editPagesrc').val(pagesrc);
                        $('#editPermissionId').val(permissionId);

                        // Show the edit form
                        $('#editModal').modal('show');
                    });

                    // Handle cancel edit button click
                    $('#cancelEdit').on('click', function () {
                        // Reset the modal state
                        $('#editPname').val('');
                        $('#editPagesrc').val('');
                        $('#editPermissionId').val('');
                        // Hide the modal
                        $('#editModal').modal('hide');
                    });
                });





            </script>
<script>
    $(document).ready(function () {
        // Handle drop button click
        $('.drop-btn').on('click', function () {
            var permissionId = $(this).siblings('input[name="drop_permission"]').val();

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, drop it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // If user confirms, submit the form
                    $(this).closest('form').submit();
                }
            });
        });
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