<?php
session_start();
require_once "connection.php";
if (isset($_POST['submit'])) {
    if (
        !empty($_POST['couponName']) && !empty($_POST['couponCode']) && !empty($_POST['discountType']) && !empty($_POST['discountAmount'])
        && !empty($_POST['minOrderAmount']) && !empty($_POST['startDate']) && !empty($_POST['endDate'])
    ) {
        $promotionName = mysqli_real_escape_string($conn, $_POST['couponName']);
        $couponCode = mysqli_real_escape_string($conn, $_POST['couponCode']);
        $discountType = mysqli_real_escape_string($conn, $_POST['discountType']);
        $discountAmount = mysqli_real_escape_string($conn, $_POST['discountAmount']);
        $minOrderAmount = mysqli_real_escape_string($conn, $_POST['minOrderAmount']);
        $startDate = mysqli_real_escape_string($conn, $_POST['startDate']);
        $endDate = mysqli_real_escape_string($conn, $_POST['endDate']);
        if (strtotime($startDate) <= strtotime($endDate)) {
            $overlapQuery = "SELECT * FROM promotion WHERE 
                             (start_date BETWEEN '$startDate' AND '$endDate' OR
                              end_date BETWEEN '$startDate' AND '$endDate' OR
                              ('$startDate' BETWEEN start_date AND end_date) OR
                              ('$endDate' BETWEEN start_date AND end_date))";
            $overlapResult = mysqli_query($conn, $overlapQuery);
            if (mysqli_num_rows($overlapResult) == 0 && $discountAmount > 0 && $minOrderAmount > 0) {
                $insertQuery = "INSERT INTO promotion (promotion_name, coupon_code, unit, discount, min_order_amount, start_date, end_date) 
                                VALUES ('$promotionName', '$couponCode', '$discountType', '$discountAmount', '$minOrderAmount', '$startDate', '$endDate')";
                if (mysqli_query($conn, $insertQuery)) {
                    $_SESSION['success_message'] = "เพิ่มสำเร็จ";
                    echo "Record added successfully.";
                } else {
                    $_SESSION['error_message'] = "เพิ่มไม่สำเร็จ";
                    echo "Error: " . mysqli_error($conn);
                }
            } else {
                $_SESSION['error_message'] = "ช่วงเวลาที่เลือกมีการโปรโมชั่นที่ทับซ้อนกัน หรือข้อมูลไม่ถูกต้อง";
            }
        } else {
            $_SESSION['error_message'] = "ใส่ข้อมูลให้ถูกต้อง";
        }
    } else {
        $_SESSION['error_message'] = "ใส่ข้อมูลให้ครบทุกช่อง";
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_discount_id'])) {
    $id = $_POST['delete_discount_id'];
    $select = "SELECT id FROM order_table WHERE promotion_id = $id AND (status_id = 1 OR status_id = 3)";
    $result_select = mysqli_query($conn, $select);

    if (mysqli_num_rows($result_select) > 0) {
        $_SESSION['error_message'] = "ไม่สามารถลบโปรโมชั่นนี้ได้เนื่องจากมีการสั่งซื้อที่เกี่ยวข้องอยู่";
        header("Location: adddiscount.php");
        exit;
    } else {
        // ลบข้อมูลในตาราง order_table

        $id = $_POST['delete_discount_id'];
        $select = "SELECT id FROM order_table WHERE promotion_id = $id AND (status_id = 1 OR status_id = 3 OR status_id = 2)";
        $result_select = mysqli_query($conn, $select);

        if (mysqli_num_rows($result_select) > 0) {
            $_SESSION['error_message'] = "ไม่สามารถลบโปรโมชั่นนี้ได้เนื่องจากมีการสั่งซื้อที่เกี่ยวข้องอยู่";
            header("Location: adddiscount.php");
            exit;
        } else {
            // ลบข้อมูลในตาราง order_item
            $delete_order_item_query = "DELETE FROM order_item WHERE order_id IN (SELECT id FROM order_table WHERE promotion_id = $id)";
            $result_delete_order_item = mysqli_query($conn, $delete_order_item_query);

            if (!$result_delete_order_item) {
                $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการลบข้อมูลในตาราง order_item: " . mysqli_error($conn);
                header("Location: adddiscount.php");
                exit;
            }

            // ลบข้อมูลในตาราง order_table
            $delete_order_query = "DELETE FROM order_table WHERE promotion_id = $id";
            $result_delete_order = mysqli_query($conn, $delete_order_query);

            // ลบข้อมูลในตาราง promotion
            $delete_promotion_query = "DELETE FROM promotion WHERE id = $id";
            $result_delete_promotion = mysqli_query($conn, $delete_promotion_query);

            if ($result_delete_promotion) {
                $_SESSION['success_message'] = "ลบสำเร็จ";
            } else {
                $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการลบ Promotion: " . mysqli_error($conn);
            }
            header("Location: adddiscount.php");
            exit;
        }

    }

}
$searchText = isset($_POST['searchText']) ? mysqli_real_escape_string($conn, $_POST['searchText']) : '';
$queryProducts = "SELECT * FROM promotion WHERE promotion_name LIKE '%$searchText%' OR coupon_code LIKE '%$searchText%'";
$promotionResults = mysqli_query($conn, $queryProducts);
$queryProducts = "SELECT * FROM promotion";
$promotionResults = mysqli_query($conn, $queryProducts);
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
    <title>Product&Users Management</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
	 <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
</head>

<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon rotate-n-15">
                </div>
            </a>
            <hr class="sidebar-divider my-0">
            <hr class="sidebar-divider my-0">
            <?php include ('menuli.php') ?>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">User and Product</h1>
                        
                    </div>
                    <div class="row">
                        <div class="col-xl-6 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                <h2 style="font-weight: bold;">เพิ่มส่วนลด</h2>

                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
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
                                                            <label for="couponName">ชื่อคูปอง:</label>
                                                            <input type="text" class="form-control" id="couponName"
                                                                name="couponName">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="couponCode">รหัสคูปอง:</label>
                                                            <input type="text" class="form-control" id="couponCode"
                                                                name="couponCode">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="discountType">ประเภทส่วนลด:</label>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="discountType" id="percentageRadio"
                                                                    value="percent">
                                                                <label class="form-check-label"
                                                                    for="percentageRadio">เปอร์เซ็นต์</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="discountType" id="amountRadio" value="bath">
                                                                <label class="form-check-label"
                                                                    for="amountRadio">บาท</label>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="discountAmount">ส่วนลด:</label>
                                                            <input type="number" class="form-control"
                                                                id="discountAmount" name="discountAmount">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="minOrderAmount">ยอดสั่งซื้อขั้นต่ำ:</label>
                                                            <input type="number" class="form-control"
                                                                id="minOrderAmount" name="minOrderAmount">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="startDate">วันเริ่มต้นคูปอง:</label>
                                                            <input type="date" class="form-control" id="startDate"
                                                                name="startDate">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="endDate">วันสิ้นสุดคูปอง:</label>
                                                            <input type="date" class="form-control" id="endDate"
                                                                name="endDate">
                                                        </div>
                                                        <button type="submit" class="btn btn-primary"
                                                            name="submit">ยืนยัน</button>
                                                    </form>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-donate fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4" style="min-width: fit-content;">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">

                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                <h2 style="font-weight: bold;">ค้นหาส่วนลด</h2>
                                                <div class="mb-3">
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <div class="container">
                                                        <h1>Discount Management</h1>
                                                        <div class="mb-3">
                                                            <input type="text" id="searchBox" class="form-control"
                                                                placeholder="ค้นหาด้วยชื่อ, รหัส" name="searchText">
                                                        </div>
                                                        <div id="noResults" class="alert alert-warning"
                                                            style="display: none;">
                                                            ไม่พบส่วนลด
                                                        </div>

                                                        <table class="table table-bordered dataTable">
                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>ชื่อคูปอง</th>
                                                                    <th>รหัสคูปอง</th>
                                                                    <th>ประเภทส่วนลด</th>
                                                                    <th>ส่วนลด</th>
                                                                    <th>ยอดสั่งซื้อขั้นต่ำ</th>
                                                                    <th>วันเริ่มต้นคูปอง</th>
                                                                    <th>วันสิ้นสุดคูปอง</th>
                                                                    <th>แก้ใข</th>
                                                                    <th>ลบ</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($promotionResults as $row): ?>
                                                                    <tr class="product-row" style="text-align: center;">
                                                                        <td>
                                                                            <?php echo $row['id']; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php echo $row['promotion_name']; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php echo $row['coupon_code']; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php echo $row['unit']; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php echo $row['discount']; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php echo $row['min_order_amount']; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php echo $row['start_date']; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php echo $row['end_date']; ?>
                                                                        </td>
                                                                        <td><a
                                                                                href="edit_discount.php?id=<?php echo $row['id']; ?>">Edit</a>
                                                                        </td>
                                                                        <td>
                                                                            <form
                                                                                action="<?php echo $_SERVER['PHP_SELF']; ?>"
                                                                                method="POST">
                                                                                <input type="hidden"
                                                                                    name="delete_discount_id"
                                                                                    value="<?php echo $row['id'] ?>">
                                                                                <button type="submit"
                                                                                    class="btn btn-danger">Delete
                                                                                </button>
                                                                            </form>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                </div>

                                            </div>
                                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                            <script>
                                                $(document).ready(function () {
                                                    $("#searchBox").keyup(function () {
                                                        var searchText = $(this).val().toLowerCase();
                                                        $(".product-row").each(function () {
                                                            var rowData = $(this).text().toLowerCase();
                                                            if (rowData.includes(searchText)) {
                                                                $(this).show();
                                                            } else {
                                                                $(this).hide();
                                                            }
                                                        });

                                                        if ($(".product-row:visible").length === 0) {
                                                            $("#noResults").show();
                                                        } else {
                                                            $("#noResults").hide();
                                                        }
                                                    });
                                                });
                                            </script>

                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="col-auto">
                                            <i class="fas fa-search fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </div>
        </div>
        <!-- End of Main Content -->


        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; Your Website 2021</span>
                </div>
            </div>
        </footer>
        <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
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
    <script src="aaw.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

</body>

</html>