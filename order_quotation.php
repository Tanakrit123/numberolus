<?php
session_start();
require_once "connection.php";
$provider = "SELECT * FROM providers";
$providerQuery = mysqli_query($conn, $provider);
$providerOptions = mysqli_fetch_all($providerQuery, MYSQLI_ASSOC);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ตรวจสอบว่ามีการส่งข้อมูลมาจากฟอร์มหรือไม่
    if (isset($_POST['submit'])) {
        // เพิ่มข้อมูลลงในตาราง invoices และ invoice_items
        $proposer = $_SESSION['userid']; // ID ของผู้เสนอ
        $invoiceIDQuery = "SELECT MAX(ID) as maxID FROM invoices"; // ค้นหาค่า ID ที่มากที่สุดในตาราง invoices
        $invoiceIDResult = mysqli_query($conn, $invoiceIDQuery);
        $invoiceIDRow = mysqli_fetch_assoc($invoiceIDResult);
        $maxInvoiceID = $invoiceIDRow['maxID']; // รับค่า ID ที่มากที่สุด
        $invoiceSuffix = intval(substr($maxInvoiceID, 10)); // แยกเลขท้ายของ ID และแปลงเป็นตัวเลข
        $newInvoiceSuffix = $invoiceSuffix + 1; // เพิ่มค่าของเลขท้ายไป 1
        $invoiceID = 'iv' . date('Ymd') . str_pad($newInvoiceSuffix, 5, '0', STR_PAD_LEFT);
        $insertInvoiceQuery = "INSERT INTO invoices (ID,Status, Date, Proposer) VALUES ('$invoiceID',0, NOW(), $proposer)";
        if (mysqli_query($conn, $insertInvoiceQuery)) {
            foreach ($_POST as $key => $value) {
                if (strpos($key, 'price_') !== false && $value > 0) {
                    $providerId = substr($key, 6); // ดึง ID ของผู้ให้บริการออกจากชื่อฟิลด์
                    $quantity = $_POST[$providerId]; // จำนวนสินค้า
                    // เพิ่มข้อมูลลงในตาราง invoice_items
                    $insertItemQuery = "INSERT INTO invoice_items (Invoice_ID, Quantity, Net_Price, Provider_ID) VALUES ('$invoiceID', '$quantity', '$value', '$providerId')";
                    mysqli_query($conn, $insertItemQuery);
                }
            }
            $_SESSION['success_message'] = "เพิ่มสำเร็จ";
        }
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
    <link rel="icon" href="unnamed.png">
    <title>order quotation</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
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
                        timer: 1500 // 3 seconds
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
                        timer: 1500 // 3 seconds
                    }).then(() => {
                        <?php unset($_SESSION['error_message']); ?>
                    });
                <?php endif; ?>
            });
        </script>
    <?php endif; ?>
    <?php include ('menuli.php') ?>
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <div class="row">
                        <br /><br />
                        <div class="container mt-5 w-50">
                            <h1>ใบเสนอสั่งซื้อ</h1>
                            <form method="post">
                                <?php foreach ($providerOptions as $result): ?>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1">
                                            <?php echo $result['option_value']; ?>
                                        </span>
                                        <input type="number" class="form-control" aria-describedby="basic-addon1"
                                            name="<?php echo $result['id']; ?>">
                                        <input type="number" class="form-control" aria-describedby="basic-addon2"
                                            name="price_<?php echo $result['id']; ?>" placeholder="ราคา">
                                    </div>
                                <?php endforeach; ?>
                                <button type="submit" class="btn btn-primary" name="submit">ส่งข้อมูล</button>
                            </form>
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