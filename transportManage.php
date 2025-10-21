<?php session_start();
include ('connection.php');


/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/

if (isset($_POST['addTransport'])) {
    if (isset($_POST['transportname']) && isset($_POST['price'])) {
        $transportname = $_POST['transportname'];
        $price = $_POST['price'];
        $query = "INSERT INTO transport (transportname, price) VALUES ('$transportname', $price)";
        if (mysqli_query($conn, $query)) {
            $_SESSION['success_message'] = "Added transport Successfully";
            header("Location: transportManage.php");
            exit;
        } else {
            $_SESSION['error_message'] = "Error adding transport: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['error_message'] = "Added transport ERROR";
    }
}
?>
<?php
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    if ($action === 'delete') {
        $id = $_GET['id'];
        $checkChildRecordsQuery = "SELECT COUNT(*) FROM order_table WHERE transport_id = $id";
        $result = mysqli_query($conn, $checkChildRecordsQuery);
        if ($result && mysqli_fetch_row($result)[0] > 0) {
            $_SESSION['error_message'] = "ไม่สามารถลบผู้ให้บริการขนส่งรายนี้ได้เนื่องจากมีคำสั่งซื้อที่เกี่ยวข้องกัน!!!";
        } else {
            $deleteQuery = "DELETE FROM transport WHERE id = $id";
            if (mysqli_query($conn, $deleteQuery)) {
                $_SESSION['success_message'] = "Delete transport Successfully";
                header("Location: transportManage.php");
                exit;
            } else {
                $_SESSION['error_message'] = "Error deleting the transport provider: " . mysqli_error($conn);
            }
        }
    } elseif ($action === 'edit') {
        $id = $_GET['id'];
        header("Location: edit_transport.php?id=$id");
        exit;
    }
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
    <title>SB Admin 2 - Tables</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
</head>

<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <?php include ('menuli.php'); ?>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <h1 class="mt-5">Transport Providers</h1>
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
                    <div class="row">
                        <div class="col-md-6">
                            <h2>Add Transport Provider</h2>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                                <div class="form-group">
                                    <label for="transportname">Transport Provider Name:</label>
                                    <input type="text" class="form-control" name="transportname" required>
                                </div>
                                <div class="form-group">
                                    <label for="price">Price:</label>
                                    <input type="number" class="form-control" name="price" required>
                                </div>
                                <button type="submit" name="addTransport" class="btn btn-primary">Add Transport</button>
                            </form>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h2>Transport Providers</h2>
                            <div class="mb-3">
                                <input type="text" id="transportSearch" class="form-control" style="width: 500px;"
                                    placeholder="Search Transport Provider">
                            </div>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Transport Name</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM transport";
                                    $result = mysqli_query($conn, $query);

                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<tr class='transport-row'> <!-- Add the class here -->
                    <td>" . $row['id'] . "</td>
                    <td>" . $row['transportname'] . "</td>
                    <td>" . $row['price'] . "</td>
                    <td>
                        <a class='btn btn-danger' href='?action=delete&id=" . $row['id'] . "'>Delete</a>
                        <a class='btn btn-primary' href='edit_transport.php?id=" . $row['id'] . "'>Edit</a>
                    </td>
                </tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>

                            <script>
                                $(document).ready(function () {
                                    $("#transportSearch").on("keyup", function () {
                                        var searchText = $(this).val().toLowerCase();
                                        $(".transport-row").each(function () {
                                            var rowData = $(this).text().toLowerCase();
                                            if (rowData.includes(searchText)) {
                                                $(this).show();
                                            } else {
                                                $(this).hide();
                                            }
                                        });
                                    });
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <div class="col-auto">
        <i class="fas fa-"></i>
    </div>
    <footer class="sticky-footer bg-white">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>Copyright &copy; Your Website 2020</span>
            </div>
        </div>
    </footer>
    </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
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
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="js/demo/datatables-demo.js"></script>

</body>

</html>