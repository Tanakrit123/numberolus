<?php
session_start();
require_once "connection.php";

$sql = "SELECT orders_invoice.ID AS id, orders_invoice.Order_Date AS date ,orders_invoice.Total_Price AS price,order_invoice_items.Quantity AS Quantity ,order_invoice_items.Price AS price_item, GROUP_CONCAT(providers.option_value) AS provider_names
        ,GROUP_CONCAT(order_invoice_items.Sequence)  AS sequence
        FROM orders_invoice
        INNER JOIN order_invoice_items ON orders_invoice.ID = order_invoice_items.Order_ID
        INNER JOIN providers ON order_invoice_items.Provider_ID = providers.id
        WHERE Status = 0 
        GROUP BY orders_invoice.ID";
$result = mysqli_query($conn, $sql);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $proposer = $_SESSION['userid'];
    $idInvoice = mysqli_real_escape_string($conn, $_POST['idinvoice']);
    $checkOrderedQuery = "SELECT * FROM order_invoice_items WHERE Order_ID = '$idInvoice'";
    $checkOrderedResult = mysqli_query($conn, $checkOrderedQuery);
    if (mysqli_num_rows($checkOrderedResult) > 0) {
        $totalReceivedMap = array();
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'quantity_') !== false) {
                $parts = explode('_', $key);
                $sc_value = $parts[count($parts) - 1];
                if ($value == null) {
                    $value = 0;
                }
                $checkReceivedQuery = "SELECT SUM(amount_received) AS total_received FROM goods_receipt_item WHERE number = $sc_value";
                $receivedResult = mysqli_query($conn, $checkReceivedQuery);
                $receivedRow = mysqli_fetch_assoc($receivedResult);
                $totalReceived = $receivedRow['total_received'];
                if (array_key_exists($sc_value, $totalReceivedMap)) {
                    $totalReceivedMap[$sc_value] += $value + $totalReceived;
                } else {
                    $totalReceivedMap[$sc_value] = $value + $totalReceived;
                }
            }
        }
        $allEqual = true;
        $check = true;
        foreach ($totalReceivedMap as $number => $totalReceived) {
            $checkOrderQuantityQuery = "SELECT SUM(Quantity) AS total_ordered FROM order_invoice_items WHERE Sequence = '$number'";
            $orderQuantityResult = mysqli_query($conn, $checkOrderQuantityQuery);
            $orderQuantityRow = mysqli_fetch_assoc($orderQuantityResult);
            $totalOrdered = $orderQuantityRow['total_ordered'];
            if ($totalReceived > $totalOrdered) {
                $allEqual = false;
                break;
            }
            if ($totalReceived != $totalOrdered) {
                $check = false;
                break;
            }
        }
        if ($allEqual) {
            $goods_receiptIDQuery = "SELECT MAX(ID) as maxID FROM goods_receipt"; // ค้นหาค่า ID ที่มากที่สุดในตาราง invoices
            $goods_receiptIDResult = mysqli_query($conn, $goods_receiptIDQuery);
            $goods_receiptIDRow = mysqli_fetch_assoc($goods_receiptIDResult);
            $maxgoods_receiptID = $goods_receiptIDRow['maxID']; // รับค่า ID ที่มากที่สุด
            $goods_receiptSuffix = intval(substr($maxgoods_receiptID, 10)); // แยกเลขท้ายของ ID และแปลงเป็นตัวเลข
            $newgoods_receiptSuffix = $goods_receiptSuffix + 1; // เพิ่มค่าของเลขท้ายไป 1
            $goods_receiptID = 'vc' . date('Ymd') . str_pad($newgoods_receiptSuffix, 5, '0', STR_PAD_LEFT);
            $goods_receiptQuery = "INSERT INTO goods_receipt (ID,Date, Proposer, Total_Price) VALUES ('$goods_receiptID',NOW(), $proposer, 0)";
            mysqli_query($conn, $goods_receiptQuery);
            $invoiceID = mysqli_insert_id($conn);
            $totalPrice = 0;
            foreach ($_POST as $key => $value) {
                if (strpos($key, 'quantity_') !== false) {
                    $parts = explode('_', $key);
                    $sc_value = $parts[count($parts) - 1];
                    if ($value == null) {
                        $value = 0;
                    }
                    $priceQuery = "SELECT Price FROM order_invoice_items WHERE Order_ID = '$idInvoice'";
                    $priceResult = mysqli_query($conn, $priceQuery);
                    $priceRow = mysqli_fetch_assoc($priceResult);
                    $price = $priceRow['Price'];
                    $totalPrice += $value * $price;
                    $insertItemQuery = "INSERT INTO goods_receipt_item (amount_received, number, receipt_ID,order_id) 
                                    VALUES ('$value', '$sc_value', '$goods_receiptID', '$idInvoice')";
                    mysqli_query($conn, $insertItemQuery);
                }
            }
            $updateTotalPriceQuery = "UPDATE goods_receipt SET Total_Price = '$totalPrice' WHERE ID = '$goods_receiptID'";
            mysqli_query($conn, $updateTotalPriceQuery);
            $selectprovider_Query = "SELECT providers.id as providerid , sum(goods_receipt_item.amount_received) AS sumprovider,order_invoice_items.Price as pricee FROM goods_receipt_item
            INNER JOIN order_invoice_items on goods_receipt_item.number = order_invoice_items.Sequence
            INNER JOIN providers on order_invoice_items.Provider_ID = providers.id
            WHERE  goods_receipt_item.order_id = '$idInvoice' and goods_receipt_item.receipt_ID = '$goods_receiptID'
            GROUP BY goods_receipt_item.number";
            $resultProviders = mysqli_query($conn, $selectprovider_Query);
            $lot = "A" . date("YmdHis");
            $insertlotQuery = "INSERT INTO lot (lots, id_receipt, date) VALUES ('$lot', '$goods_receiptID', NOW())";
            mysqli_query($conn, $insertlotQuery);
            foreach ($resultProviders as $item) {
                if ($item['sumprovider'] > 0) {
                    $insertlotitemQuery = "INSERT INTO lot_item (lot_id, provider_id , amount,price) VALUES ('$lot', '{$item['providerid']}', '{$item['sumprovider']}', '{$item['pricee']}')";
                    mysqli_query($conn, $insertlotitemQuery);
                }
            }
            if ($check) {
                $updateInvoiceQuery = "UPDATE orders_invoice SET Status = 1 WHERE ID = '$idInvoice'";
                mysqli_query($conn, $updateInvoiceQuery);
            }
        }
    }
    $_SESSION['success_message'] = "รับสำเร็จ";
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
                <div class="container-fluid">
                    <div class="row">
                        <br /><br />
                        <h1>ใบรับสินค้า</h1>
                        <table class="table table-bordered">
                            <thead>
                                <th>รหัสใบสั่งซื้อ</th>
                                <th>วันที่</th>
                                <th>แสดงเพิ่มเติม</th>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                    <tr>
                                        <td>
                                            <?php echo $row['id'] ?>
                                        </td>
                                        <td>
                                            <?php echo $row['date'] ?>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                                data-target="#myModal<?php echo $row['id']; ?>">แสดงเพิ่มเพิม</button>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="myModal<?php echo $row['id']; ?>" tabindex="-1"
                                        role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="myModalLabel">ข้อมูลใบเสนอสั่งซื้อรหัส:
                                                        <?php echo $row['id']; ?>
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form method="post">
                                                    <div class="modal-body">
                                                        <p>รหัสใบสั่งซื้อ:
                                                            <?php echo $row['id']; ?>
                                                        </p>
                                                        <p>วันที่:
                                                            <?php echo $row['date']; ?>
                                                        </p>
                                                        <?php
                                                        $providers = explode(',', $row['provider_names']);
                                                        $sc = explode(',', $row['sequence']);

                                                        // Iterate through each provider
                                                        for ($i = 0; $i < count($providers); $i++):

                                                            $totalReceived = 0;
                                                            $totalOrdered = 0;
                                                            // Calculate total received and total ordered for this sequence
                                                            $checkReceivedQuery = "SELECT SUM(amount_received) AS total_received FROM goods_receipt_item WHERE number = $sc[$i]";
                                                            $receivedResult = mysqli_query($conn, $checkReceivedQuery);
                                                            $receivedRow = mysqli_fetch_assoc($receivedResult);
                                                            $totalReceived = $receivedRow['total_received'];

                                                            $checkOrderQuantityQuery = "SELECT SUM(Quantity) AS total_ordered FROM order_invoice_items WHERE Sequence = '$sc[$i]'";
                                                            $orderQuantityResult = mysqli_query($conn, $checkOrderQuantityQuery);
                                                            $orderQuantityRow = mysqli_fetch_assoc($orderQuantityResult);
                                                            $totalOrdered = $orderQuantityRow['total_ordered'];

                                                            // Calculate the quantity needed
                                                            $quantityNeeded = max(0, $totalOrdered - $totalReceived);
                                                            ?>
                                                            <div class="row">
                                                                <label for="" class="col-4">จำนวนที่สั่งซื้อ
                                                                    <?php echo $providers[$i]; ?>:
                                                                </label>
                                                                <div class="col-4">
                                                                    <p>
                                                                        <?php echo $totalOrdered; ?>
                                                                    </p>
                                                                </div>
                                                                <div class="col-4">
                                                                    <p>ราคา:
                                                                        <?php echo $row['price_item']; ?>
                                                                    </p>
                                                                </div>
                                                                <label for="quantity_<?php echo $row['id'] ?>"
                                                                    class="col-4">จำนวนที่ได้รับ
                                                                    <?php echo $providers[$i]; ?>:
                                                                </label>
                                                                <div class="col-4">
                                                                    <input type="number" id="quantity_<?php echo $row['id']; ?>"
                                                                        name="quantity_<?php echo $row['id'] ?>_ <?php echo $sc[$i] ?>"
                                                                        min="0" max="<?php echo $quantityNeeded; ?>"
                                                                        class="form-control">
                                                                    <br>
                                                                </div>
                                                                <div class="col-4">
                                                                    <p>ขาดอยู่:
                                                                        <?php echo $quantityNeeded; ?> ชิ้น
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        <?php endfor; ?>
                                                    </div>
                                                    <input type="hidden" name="idinvoice" value="<?php echo $row['id']; ?>">

                                                    <div class="modal-footer">
                                                        <!-- ปุ่มยืนยันการสั่งซื้อ -->
                                                        <button type="submit" name="submit"
                                                            class="btn btn-primary">ยืนยันสินค้าที่ได้รับ</button>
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
    <script src="aaw.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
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

</body>

</html>