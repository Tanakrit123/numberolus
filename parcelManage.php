<?php
session_start();
require_once "connection.php";
/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/
$order = "SELECT * FROM order_table";
$orderResult = mysqli_query($conn, $order);

if (isset($_POST['submitOrder']) && isset($_POST['percelcode']) && $_POST['percelcode'] !== '') {
    if (isset($_POST['submitOrder']))
        $orderId = $_POST['orderID'];
    $parcelCode = $_POST['percelcode'];
    $updateQuery = "UPDATE order_table SET parcel_code = '$parcelCode' WHERE id = '$orderId'";
    $updateResult = mysqli_query($conn, $updateQuery);
    if ($updateResult) {
        $_SESSION['success_message'] = "เพิ่มสำเร็จ";
    } else {
        $_SESSION['error_message'] = "เพิ่มไม่สำเร็จ";
    }
}
if (isset($_POST['cancel'])) {
    $orderId = $_POST['orderID'];
    // ตรวจสอบและทำความสะอาดค่าที่ได้รับเพื่อป้องกัน SQL Injection
    $orderId = mysqli_real_escape_string($conn, $orderId);
    $updateStatusQuery = "UPDATE order_table SET status_id = 4 WHERE id = $orderId";
    mysqli_query($conn, $updateStatusQuery);
    $findProductsQuery = "SELECT product_id FROM order_item WHERE order_id = $orderId";
    $result = mysqli_query($conn, $findProductsQuery);
    while ($row = mysqli_fetch_assoc($result)) {
        $productId = $row['product_id'];
        $updateProductStatusQuery = "UPDATE product SET status = '1' WHERE id = $productId";
        mysqli_query($conn, $updateProductStatusQuery);
    }
    $_SESSION['success_message'] = "ยกเลิกสำเร็จ";
    header("Location: parcelManage.php");
    exit();
}
if (isset($_POST['success'])) {
    $orderId = $_POST['orderID'];
    $updateStatusQuery = "UPDATE order_table SET status_id = 1 WHERE id = '$orderId'";
    mysqli_query($conn, $updateStatusQuery);
    $_SESSION['success_message'] = "จัดส่งสำเร็จ";
    header("Location: parcelManage.php");
    exit();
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
<style>
    th {
        white-space: nowrap;
    }
</style>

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
                <div class="col-xl-3 col-md-6 mb-4" style="min-width: fit-content;">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        <h2 style="font-weight: bold;">ระบบจัดการสินค้า</h2>
                                    </div>
                                    <div class="container-fluid">
                                        <div class="mb-3">
                                            <input type="text" id="searchBox" class="form-control"
                                                placeholder="ค้นหาด้วยเบอร์, ผู้ให้บริการ, หรือ ราคา">
                                        </div>
                                        <div id="noResults" class="alert alert-warning" style="display: none;">
                                            ไม่พบสินค.
                                        </div>
                                        <div class="col-md-6">
                                            <h2>รายการสินค้าที่ต้องจัดส่ง</h2>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th style="white-space: nowrap;">ออเดอร์ที่</th>
                                                        <th>ชื่อ-นามสกุล</th>
                                                        <th>สินค้า</th>
                                                        <th>วันที่</th>
                                                        <th>ที่อยู่จัดส่ง</th>
                                                        <th>เบอร์โทร</th>
                                                        <th>กรอกรหัสพัสดุ</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $checkQuery = "SELECT * FROM order_table WHERE  parcel_code IS NULL and status_id = 1 or status_id = 3";
                                                    $checkResult = mysqli_query($conn, $checkQuery);
                                                    while ($orderRow = mysqli_fetch_assoc($checkResult)) {
                                                        $orderId = $orderRow['id'];
                                                        $user_id = $orderRow['user_id'];
                                                        $user_query = "SELECT firstname,lastname FROM user WHERE id = '$user_id'";
                                                        $user_result = mysqli_query($conn, $user_query);
                                                        $user_row = mysqli_fetch_assoc($user_result);

                                                        $order_id = $orderRow['id'];
                                                        $orderItem = "SELECT product_id FROM order_item WHERE order_id = '$order_id'";
                                                        $orderItemResult = mysqli_query($conn, $orderItem);

                                                        $products = [];
                                                        while ($orderItemData = mysqli_fetch_assoc($orderItemResult)) {
                                                            $product_id = $orderItemData['product_id'];
                                                            $product_query = "SELECT phonenumber FROM product WHERE id = '$product_id'";
                                                            $product_result = mysqli_query($conn, $product_query);
                                                            $product_row = mysqli_fetch_assoc($product_result);
                                                            $products[] = $product_row['phonenumber'];
                                                        }

                                                        $address_id = $orderRow['address_id'];
                                                        $address_query = "SELECT houseno 	,villageno 	,subdistrict 	,district 	,province ,	postcode 	 FROM location WHERE id = '$address_id'";
                                                        $address_result = mysqli_query($conn, $address_query);
                                                        $address_row = mysqli_fetch_assoc($address_result);

                                                        $phone_id = $orderRow['phone_number_id'];
                                                        $phone_query = "SELECT phone_number FROM user_phonenumbers WHERE  phone_number = '$phone_id'";
                                                        $phone_result = mysqli_query($conn, $phone_query);
                                                        $phone_row = mysqli_fetch_assoc($phone_result);


                                                        ?>
                                                        <tr class="product-row">
                                                            <td>
                                                                <?php echo $orderRow['id']; ?>
                                                            </td>
                                                            <td style="white-space: nowrap;">
                                                                <?php echo $user_row['firstname'] . " " . $user_row['lastname']; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo implode(', ', $products); ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $orderRow['date']; ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $orderRow['address_details']; ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $orderRow['phone_number_id']; ?>
                                                            </td>
                                                            <td>
                                                                <form method="post">
                                                                    <input type="hidden" name="orderID"
                                                                        value="<?php echo $orderRow['id']; ?>">
                                                                    <label for="percelcode">Parcel Code:</label>
                                                                    <input type="text" name="percelcode" id="percelcode">
                                                                    <button class="btn btn-primary" type="submit"
                                                                        name="submitOrder">Add Parcel</button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <div class="container mt-3">
                                                <h2>รายการสินค้าที่ต้องจัดส่งแล้ว</h2>
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>ออเดอร์ที่</th>
                                                            <th>ชื่อ-นามสกุล</th>
                                                            <th>สินค้า</th>
                                                            <th>วันที่</th>
                                                            <th>ที่อยู่จัดส่ง</th>
                                                            <th>เบอร์โทร</th>
                                                            <th>รหัสพัสดุ</th>
                                                            <th>succes</th>
                                                            <th>Cancel</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $query = "SELECT * FROM order_table 
                                                        WHERE payment_channel_id = 2 
                                                        AND status_id = 3 
                                                        AND parcel_code IS NOT NULL";
                                                        /*$query = "SELECT * FROM order_table 
                                                                                                  WHERE  parcel_code IS NOT NULL";*/
                                                        $result = mysqli_query($conn, $query);
                                                        while ($row = mysqli_fetch_assoc($result)) {
                                                            $parcelCode = $row['id'];


                                                            $user_id = $row['user_id'];
                                                            $user_query = "SELECT * FROM user WHERE id = '$user_id'";
                                                            $user_result = mysqli_query($conn, $user_query);
                                                            $user_row = mysqli_fetch_assoc($user_result);

                                                            $order_id = $row['id'];
                                                            $orderItem = "SELECT product_id FROM order_item WHERE order_id = '$order_id'";
                                                            $orderItemResult = mysqli_query($conn, $orderItem);

                                                            $products = [];
                                                            while ($orderItemData = mysqli_fetch_assoc($orderItemResult)) {
                                                                $product_id = $orderItemData['product_id'];
                                                                $product_query = "SELECT phonenumber FROM product WHERE id = '$product_id'";
                                                                $product_result = mysqli_query($conn, $product_query);
                                                                $product_row = mysqli_fetch_assoc($product_result);
                                                                $products[] = $product_row['phonenumber'];
                                                            }

                                                            $address_id = $row['address_id'];
                                                            $address_query = "SELECT * FROM location WHERE id = '$address_id'";
                                                            $address_result = mysqli_query($conn, $address_query);
                                                            $address_row = mysqli_fetch_assoc($address_result);

                                                            $phone_id = $row['phone_number_id'];
                                                            
                                                           
                                                            ?>
                                                            <tr class="product-row">
                                                                <td>
                                                                    <?php echo $row['id']; ?>
                                                                </td>
                                                                <td>
                                                                    <?php echo $user_row['firstname'] . "  " . "  " . $user_row['lastname']; ?>
                                                                </td>
                                                                <td>
                                                                    <?php echo implode(', ', $products); ?>
                                                                </td>
                                                                <td>
                                                                    <?php echo $row['date']; ?>
                                                                </td>
                                                                <td>
                                                                    บ้านเลขที่:
                                                                    <?php echo $address_row['houseno']; ?><br>
                                                                    หมู่:
                                                                    <?php echo $address_row['villageno']; ?><br>
                                                                    ตำบล:
                                                                    <?php echo $address_row['subdistrict']; ?><br>
                                                                    อำเภอ:
                                                                    <?php echo $address_row['district']; ?><br>
                                                                    จังหวัด:
                                                                    <?php echo $address_row['province']; ?>
                                                                </td>
                                                                <td>
                                                                    <?php echo $phone_id; ?>
                                                                </td>
                                                                <td>
                                                                    <?php echo $row['parcel_code']; ?>
                                                                </td>
                                                                <td>
                                                                    <form method="post">
                                                                        <input type="hidden" name="orderID"
                                                                            value="<?php echo $row['id']; ?>">
                                                                        <button class="btn btn-primary" type="submit"
                                                                            name="success">succes</button>
                                                                    </form>
                                                                </td>
                                                                <td>
                                                                    <form method="post">
                                                                        <input type="hidden" name="orderID"
                                                                            value="<?php echo $row['id']; ?>">
                                                                        <button class="btn btn-danger" type="submit"
                                                                            name="cancel">Cancel</button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Content Wrapper -->

                </div>
                <!-- End of Page Wrapper -->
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
                <!-- Scroll to Top Button-->
                <a class="scroll-to-top rounded" href="#page-top">
                    <i class="fas fa-angle-up"></i>
                </a>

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
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                <!-- Bootstrap core JavaScript-->
                <script src="vendor/jquery/jquery.min.js"></script>
                <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

                <!-- Core plugin JavaScript-->
                <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

                <!-- Custom scripts for all pages-->
                <script src="js/sb-admin-2.min.js"></script>

                <!-- Page level plugins -->
                <script src="vendor/datatables/jquery.dataTables.min.js"></script>
                <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

                <!-- Page level custom scripts -->
                <script src="js/demo/datatables-demo.js"></script>
                <!-- Footer -->
                <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="copyright text-center my-auto">
                            <span>Copyright &copy; Your Website 2020</span>
                        </div>
                    </div>
                </footer>
                <!-- End of Footer -->
</body>

</html>