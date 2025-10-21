<?php
include ("connection.php");
session_start();
/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permission Management</title>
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

<body id="page-top">
    <div id="wrapper">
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
        <div id="content-wrapper" class="d-flex flex-column">
            <?php
            include ("menuli.php"); ?>
            <div id="content">
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Permission Management</h1>
                    <form action="permisallowprocess.php" method="post">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Job Position</th>
                                        <?php

                                        // Check connection
                                        if ($conn->connect_error) {
                                            die("Connection failed: " . $conn->connect_error);
                                        }

                                        // Fetch permissions from the database
                                        $permissions_query = "SELECT * FROM permission";
                                        $permissions_result = $conn->query($permissions_query);

                                        if ($permissions_result->num_rows > 0) {
                                            while ($permission = $permissions_result->fetch_assoc()) {
                                                echo "<th>{$permission['pname']}</th>";
                                            }
                                        }

                                        // Close permissions result set
                                        $permissions_result->close();
                                        ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Fetch job positions from the database
                                    $jobPositions_query = "SELECT * FROM jobposition";
                                    $jobPositions_result = $conn->query($jobPositions_query);

                                    if ($jobPositions_result->num_rows > 0) {
                                        while ($jobPosition = $jobPositions_result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>{$jobPosition['position']}</td>";

                                            // Fetch existing permissions for the current job position
                                            $existingPermissions_query = "SELECT permis_id FROM access_permission WHERE job_id = '{$jobPosition['id']}'";
                                            $existingPermissions_result = $conn->query($existingPermissions_query);

                                            // Store existing permission ids in an array for easier checking
                                            $existingPermissionIds = [];
                                            while ($existingPermission = $existingPermissions_result->fetch_assoc()) {
                                                $existingPermissionIds[] = $existingPermission['permis_id'];
                                            }

                                            // Display checkboxes for each permission
                                            $permissions_result = $conn->query($permissions_query);
                                            while ($permission = $permissions_result->fetch_assoc()) {
                                                $checkboxName = "permissions[{$jobPosition['id']}][{$permission['id']}]";
                                                $isChecked = in_array($permission['id'], $existingPermissionIds) ? "checked" : "";

                                                echo "<td>";
                                                // Hidden field to ensure unchecked checkboxes are also submitted
                                                echo "<input type='hidden' name='$checkboxName' value='0'>";
                                                echo "<input type='checkbox' name='$checkboxName' value='1' $isChecked>";
                                                echo "</td>";
                                            }

                                            // Close existing permissions result set
                                            $existingPermissions_result->close();

                                            echo "</tr>";
                                        }
                                    }

                                    // Close job positions result set
                                    $jobPositions_result->close();

                                    // Close the database connection
                                    $conn->close();
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <input type="submit" class="btn btn-primary" value="Save Permissions">
                    </form>
                </div>
            </div>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>

</html>