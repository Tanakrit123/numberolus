<?php
session_start();
require_once "connection.php";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $promotionId = $_GET['id'];
    $promotionName = $_POST['couponName'];
    $couponCode = $_POST['couponCode'];
    $discountType = $_POST['discountType'];
    $discountAmount = $_POST['discountAmount'];
    $minOrderAmount = $_POST['minOrderAmount'];
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];
    if (strtotime($startDate) <= strtotime($endDate)) {
        if (!empty($promotionName) && !empty($couponCode) && !empty($discountType) && !empty($discountAmount) && !empty($minOrderAmount) && !empty($startDate) && !empty($endDate)) {
            $overlapQuery = "SELECT * FROM promotion WHERE 
                (start_date BETWEEN '$startDate' AND '$endDate' OR
                end_date BETWEEN '$startDate' AND '$endDate' OR
                ('$startDate' BETWEEN start_date AND end_date) OR
                ('$endDate' BETWEEN start_date AND end_date)) AND
                id <> $promotionId";
            $overlapResult = mysqli_query($conn, $overlapQuery);
            if (mysqli_num_rows($overlapResult) == 0 && $discountAmount > 0 && $minOrderAmount > 0) {
                $updateQuery = "UPDATE promotion 
                    SET promotion_name = '$promotionName', 
                        coupon_code = '$couponCode', 
                        unit = '$discountType', 
                        discount = '$discountAmount', 
                        min_order_amount = '$minOrderAmount', 
                        start_date = '$startDate', 
                        end_date = '$endDate' 
                    WHERE id = $promotionId";
                if (mysqli_query($conn, $updateQuery)) {
                    $_SESSION['success_message'] = "Successfully updated promotion";
                    header("Location: adddiscount.php");
                    exit;
                } else {
                    $_SESSION['error_message'] = "Error updating promotion: " . mysqli_error($conn);
                }
            } else {
                $_SESSION['error_message'] = "ช่วงเวลาที่เลือกมีการโปรโมชั่นที่ทับซ้อนกัน หรือข้อมูลไม่ถูกต้อง";
            }
        } else {
            $_SESSION['error_message'] = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
        }
    } else {
        $_SESSION['error_message'] = "วันแก้ไขสิ้นสุดต้องมากกว่าหรือเท่ากับวันเริ่มต้น";
    }
}
if (isset($_GET['id'])) {
    $promotionId = $_GET['id'];
    $query = "SELECT * FROM promotion WHERE id = $promotionId";
    $result = mysqli_query($conn, $query);
    $promotion = mysqli_fetch_assoc($result);

    if (!$promotion) {
        $_SESSION['error_message'] = "Promotion not found.";
        header("Location: adddiscount.php");
        exit;
    }
} else {
    $_SESSION['error_message'] = "ID parameter is missing.";
    header("Location: adddiscount.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Edit Product</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="container">
        <h1 class="h3 mb-4 text-gray-800">Edit Promotion</h1>
        <form action="<?php echo $_SERVER['PHP_SELF'] . '?id=' . $promotion['id']; ?>" method="POST">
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
            <div class="form-group">
                <label for="couponName">Promotion Name</label>
                <input type="text" class="form-control" id="couponName" name="couponName"
                    value="<?php echo $promotion['promotion_name']; ?>" required>
            </div>
            <div class="form-group">
                <label for="couponCode">Coupon Code</label>
                <input type="text" class="form-control" id="couponCode" name="couponCode"
                    value="<?php echo $promotion['coupon_code']; ?>" required>
            </div>
            <div class="form-group">
                <label for="discountType">Discount Type</label>
                <select class="form-control" id="discountType" name="discountType" required>
                    <option value="percent" <?php if ($promotion['unit'] === 'percent')
                        echo 'selected'; ?>>
                        Percent</option>
                    <option value="amount" <?php if ($promotion['unit'] === 'amount')
                        echo 'selected'; ?>>Amount</option>
                </select>
            </div>
            <div class="form-group">
                <label for="discountAmount">Discount Amount</label>
                <input type="number" class="form-control" id="discountAmount" name="discountAmount"
                    value="<?php echo $promotion['discount']; ?>" required>
            </div>
            <div class="form-group">
                <label for="minOrderAmount">Minimum Order Amount</label>
                <input type="number" class="form-control" id="minOrderAmount" name="minOrderAmount"
                    value="<?php echo $promotion['min_order_amount']; ?>" required>
            </div>
            <div class="form-group">
                <label for="startDate">Start Date</label>
                <input type="date" class="form-control" id="startDate" name="startDate"
                    value="<?php echo $promotion['start_date']; ?>" required>
            </div>
            <div class="form-group">
                <label for="endDate">End Date</label>
                <input type="date" class="form-control" id="endDate" name="endDate"
                    value="<?php echo $promotion['end_date']; ?>" required>
            </div>
            <a href="adddiscount.php" class="btn btn-danger">Back</a>
            <button type="submit" class="btn btn-primary" name="submit">Save Changes</button>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>

</html>