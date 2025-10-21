<?php
session_start();
require_once ('connection.php');
/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/

if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    $deleteQuery = "DELETE FROM payment WHERE id = $deleteId";
    if (mysqli_query($conn, $deleteQuery)) {
        $_SESSION['success_message'] = "Payment method deleted successfully.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        $_SESSION['error_message'] = "Error deleting payment method: " . mysqli_error($conn);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['paymethod'])) {
    $paymethod = mysqli_real_escape_string($conn, $_POST['paymethod']);
    $insertQuery = "INSERT INTO payment (Paymethod) VALUES ('$paymethod')";
    if (mysqli_query($conn, $insertQuery)) {
        $_SESSION['success_message'] = "<p>Payment method added successfully.</p>";
    } else {
        $_SESSION['error_message'] = "Error adding payment method: " . mysqli_error($conn);
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edited_paymethod'])) {
    $editId = $_POST['edit_id'];
    $editedPaymethod = mysqli_real_escape_string($conn, $_POST['edited_paymethod']);
    $updateQuery = "UPDATE payment SET Paymethod = '$editedPaymethod' WHERE id = $editId";
    if (mysqli_query($conn, $updateQuery)) {
        $_SESSION['success_message'] = "Payment method edit successfully.";
    } else {
        $_SESSION['error_message'] = "<Error updating payment method: " . mysqli_error($conn);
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
    <title>PaymentManage</title>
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
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <?php include ('menuli.php') ?>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="col-xl-3 col-md-6 mb-4" style="min-width: 80%;">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">

                                    </div>
                                    <div class="container-fluid">

                                        <div class="col-md-6">
                                            <h2>เพิ่มช่องทางการชำระเงิน</h2>
                                            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                                                <div class="form-group">
                                                    <label for="paymethod">Payment Method:</label>
                                                    <input type="text" class="form-control" id="paymethod"
                                                        name="paymethod" required>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </form>
                                        </div>
                                        <div class="col-md-6">
                                            <h2>All Payment Methods</h2>
                                            <form method="get">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="search"
                                                        placeholder="Search by Payment Method"
                                                        value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                                                </div>
                                                <button type="submit" class="btn btn-primary">Search</button>
                                            </form>

                                            <?php
                                            require ('connection.php');
                                            $searchQuery = '';
                                            if (isset($_GET['search'])) {
                                                $search = mysqli_real_escape_string($conn, $_GET['search']);
                                                $searchQuery = " WHERE Paymethod LIKE '%$search%'";
                                            }
                                            $result = mysqli_query($conn, "SELECT * FROM payment" . $searchQuery);
                                            if (!$conn) {
                                                die("Connection failed: " . mysqli_connect_error());
                                            }

                                            if (mysqli_num_rows($result) > 0) {
                                                echo '<table class="table table-bordered text-center mt-2" style="min-width:500px;">';
                                                echo '<thead>';
                                                echo '<tr>';
                                                echo '<th>Payment Method</th>';
                                                echo '<th>delete</th>';
                                                echo '<th>edit</th>';
                                                echo '</tr>';
                                                echo '</thead>';
                                                echo '<tbody>';
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo '<tr>';
                                                    echo '<td>' . $row["Paymethod"] . '</td>';
                                                    echo '<td>  <a href="?delete=' . $row["id"] . '" onclick="return confirm(\'Are you sure you want to delete this payment method?\')" class="btn btn-danger">Delete</a></td>';
                                                    echo '<td><a href="#" class="editPaymentMethod btn btn-info" data-id="' . $row['id'] . '" data-paymethod="' . $row['Paymethod'] . '" data-toggle="modal" data-target="#editPaymentMethodModal">Edit</a></td>';
                                                    echo '</tr>';
                                                }
                                                echo '</tbody>';
                                                echo '</table>';
                                            } else {
                                                echo "No payment methods found.";
                                            }
                                            mysqli_close($conn);
                                            ?>
                                        </div>
                                        <div class="modal fade" id="editPaymentMethodModal" tabindex="-1" role="dialog"
                                            aria-labelledby="editPaymentMethodModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="editPaymentMethodModalLabel">Edit
                                                            Payment Method</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form id="editPaymentMethodForm"
                                                            action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                                                            <div class="form-group">
                                                                <label for="edited_paymethod">Payment Method:</label>
                                                                <input type="text" class="form-control"
                                                                    id="edited_paymethod" name="edited_paymethod"
                                                                    required>
                                                            </div>
                                                            <input type="hidden" name="edit_id" id="edit_id">
                                                        </form>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">Close</button>
                                                        <button type="button" class="btn btn-primary"
                                                            id="saveEditedPaymentMethod">Save</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <a class="scroll-to-top rounded" href="#page-top">
                                <i class="fas fa-angle-up"></i>
                            </a>
                            <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                            <button class="btn btn-danger" type="button"
                                                data-dismiss="modal">ยกเลิก</button>
                                            <a class="btn btn-primary" href="logout.php">ไช่</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="vendor/jquery/jquery.min.js"></script>
            <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
            <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
            <script src="js/sb-admin-2.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
                crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
                integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
                crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
                integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
                crossorigin="anonymous"></script>
            <script>
                $(document).ready(function () {
                    $('.editPaymentMethod').click(function () {
                        var id = $(this).data('id');
                        var paymethod = $(this).data('paymethod');
                        $('#edited_paymethod').val(paymethod);
                        $('#edit_id').val(id);
                    });

                    $('#saveEditedPaymentMethod').click(function () {
                        $('#editPaymentMethodForm').submit();
                    });
                });
            </script>
        </div>
</body>

</html>