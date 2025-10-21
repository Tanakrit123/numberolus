<?php
session_start();
require_once "connection.php";
$sql = "SELECT invoices.ID AS invoice_id, invoices.Date, invoice_items.Quantity, invoice_items.Net_Price, GROUP_CONCAT(providers.option_value) AS provider_names
        FROM invoices
        INNER JOIN invoice_items ON invoices.ID = invoice_items.Invoice_ID
        INNER JOIN providers ON invoice_items.Provider_ID = providers.id
        WHERE status = 0
        GROUP BY invoices.ID";
$result = mysqli_query($conn, $sql);
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $proposer = $_SESSION['userid'];
    $idInvoice = mysqli_real_escape_string($conn, $_POST['idinvoice']);
    $order_invoiceIDQuery = "SELECT MAX(ID) as maxID FROM orders_invoice"; // ค้นหาค่า ID ที่มากที่สุดในตาราง invoices
    $order_invoiceIDResult = mysqli_query($conn, $order_invoiceIDQuery);
    $order_invoiceIDRow = mysqli_fetch_assoc($order_invoiceIDResult);
    $maxorder_invoiceID = $order_invoiceIDRow['maxID']; // รับค่า ID ที่มากที่สุด
    $order_invoiceSuffix = intval(substr($maxorder_invoiceID, 10)); // แยกเลขท้ายของ ID และแปลงเป็นตัวเลข
    $neworder_invoiceSuffix = $order_invoiceSuffix + 1; // เพิ่มค่าของเลขท้ายไป 1
    $order_invoiceID = 'ov' . date('Ymd') . str_pad($neworder_invoiceSuffix, 5, '0', STR_PAD_LEFT);
    $insertorder_invoiceQuery = "INSERT INTO orders_invoice (ID,Status, Total_Price, Order_Date, Approver_ID) VALUES ('$order_invoiceID',0, 0, NOW(), $proposer)";
    mysqli_query($conn, $insertorder_invoiceQuery);
    $invoiceID = mysqli_insert_id($conn);
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'quantity_') !== false && $value > 0) {
            $providerName = substr($key, strrpos($key, '_') + 1);
            $query = "SELECT id FROM providers WHERE option_value = '$providerName'";
            $providerResult = mysqli_query($conn, $query);
            $providerRow = mysqli_fetch_assoc($providerResult);
            $providerID = $providerRow['id'];
            $priceQuery = "SELECT Net_Price FROM invoice_items WHERE Invoice_ID = '$idInvoice' AND Provider_ID = '$providerID'";
            $priceResult = mysqli_query($conn, $priceQuery);
            $priceRow = mysqli_fetch_assoc($priceResult);
            $price = $priceRow['Net_Price'];
            $insertItemQuery = "INSERT INTO order_invoice_items (Order_ID, Provider_ID, Quantity, Price) 
                                VALUES ('$order_invoiceID', '$providerID', '$value', '$price')";
            mysqli_query($conn, $insertItemQuery);
            $updateInvoiceQuery = "UPDATE invoices SET Status = 1 WHERE ID = '$idInvoice'";
            mysqli_query($conn, $updateInvoiceQuery);
        }
    }
    $totalPriceQuery = "SELECT SUM(Price * Quantity) AS total_price FROM order_invoice_items WHERE Order_ID = '$order_invoiceID'";
    $totalPriceResult = mysqli_query($conn, $totalPriceQuery);
    $totalPriceRow = mysqli_fetch_assoc($totalPriceResult);
    $totalPrice = $totalPriceRow['total_price'];
    $updateTotalPriceQuery = "UPDATE orders_invoice SET Total_Price = '$totalPrice' WHERE ID = '$order_invoiceID'";
    mysqli_query($conn, $updateTotalPriceQuery);
    $_SESSION['success_message'] = "อนุมัติสำเร็จ";
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();


}
if (isset($_POST['reject'])) {
    $invoiceID = mysqli_real_escape_string($conn, $_POST['idinvoice']);
    $updateInvoiceStatusQuery = "UPDATE invoices SET Status = 2 WHERE ID = '$invoiceID'";
    mysqli_query($conn, $updateInvoiceStatusQuery);
    $_SESSION['error_message'] = "ไม่อนุมัติ";
    header('Location: ' . $_SERVER['PHP_SELF']);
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
    <link rel="icon" href="unnamed.png">
    <title>order quotation</title>
    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
   <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
</head>

<body id="page-top">
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            <?php if (isset($_SESSION['success_message'])): ?>
                Swal.fire({
                    title: 'Success!',
                    text: '<?php echo $_SESSION['success_message']; ?>',
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 1500 // 3 seconds
                });
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                Swal.fire({
                    title: 'Error!',
                    text: '<?php echo $_SESSION['error_message']; ?>',
                    icon: 'error',
                    showConfirmButton: false,
                    timer: 1500 // 3 seconds
                });
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>
        });
    </script>

    <?php include ('menuli.php') ?>
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="container mt-4">
                            <h1>อนุมัติสั่งซื้อ</h1>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>รหัสใบเสนอซื้อ</th>
                                        <th>วันที่</th>
                                        <th>แสดงเพิ่มเติม</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                        <tr>
                                            <td>
                                                <?php echo $row['invoice_id']; ?>
                                            </td>
                                            <td>
                                                <?php echo $row['Date']; ?>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#myModal<?php echo $row['invoice_id']; ?>">
                                                    แสดงเพิ่มเติม
                                                </button>
                                            </td>
                                        </tr>
                                        <script
                                            src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
                                        <div class="modal fade" id="myModal<?php echo $row['invoice_id']; ?>" tabindex="-1"
                                            role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="myModalLabel">ข้อมูลใบเสนอสั่งซื้อรหัส:
                                                            <?php echo $row['invoice_id']; ?>
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form method="POST" action="approve_quotation.php">
                                                        <div class="modal-body">
                                                            <p>รหัสใบเสนอซื้อ:
                                                                <?php echo $row['invoice_id']; ?>
                                                            </p>
                                                            <p>วันที่:
                                                                <?php echo $row['Date']; ?>
                                                            </p>
                                                            <?php
                                                            $providers = explode(',', $row['provider_names']);
                                                            foreach ($providers as $provider) {
                                                                echo '<p>ผู้ให้บริการ: ' . $provider . '</p>';
                                                                // Query จำนวนสินค้าที่มีในตารางรายการใบเสนอสั่งซื้อ
                                                                $query = "SELECT Quantity, Net_Price FROM invoice_items WHERE Invoice_ID = '{$row['invoice_id']}' AND Provider_ID = (SELECT id FROM providers WHERE option_value = '$provider')";
                                                                $quantity_result = mysqli_query($conn, $query);
                                                                $quantity_row = mysqli_fetch_assoc($quantity_result);
                                                                $quantity = isset($quantity_row['Quantity']) ? $quantity_row['Quantity'] : 0;
                                                                $price = isset($quantity_row['Net_Price']) ? $quantity_row['Net_Price'] : 0;
                                                                echo '<label for="quantity_' . $row['invoice_id'] . '_' . $provider . '">จำนวนที่ต้องการสั่งซื้อ ' . $provider .
                                                                    ':</label>';
                                                                echo '<input type="number" id="quantity_' . $row['invoice_id'] . '_' . $provider . '"
                            name="quantity_' . $row['invoice_id'] . '_' . $provider . '" min="0" value="' . $quantity . '"
                            class="form-control"><br>';
                                                                echo '<p>ราคา: ' . $price . '</p>';
                                                            }
                                                            ?>
                                                        </div>
                                                        <input type="hidden" name="idinvoice"
                                                            value="<?php echo $row['invoice_id']; ?>">
                                                        <div class="modal-footer">
                                                            <button type="submit" name="submit"
                                                                class="btn btn-primary">ยืนยันการสั่งซื้อ</button>
                                                            <button type="submit" name="reject"
                                                                class="btn btn-danger">ไม่อนุมัติ</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">ปิด</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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