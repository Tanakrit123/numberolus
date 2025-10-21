<?php
session_start();

if (isset($_SESSION['userid'])) {
    if (!isset($_SESSION['selectedProducts']) || count($_SESSION['selectedProducts']) <= 0) {
        // Redirect the user back to the cart page
        header("Location: cart_items.php");
        exit();
    }
    require_once "connection.php";
    $userId = $_SESSION['userid'];
    $selectedProducts = $_SESSION['selectedProducts'];

    $selectedProductsQuery = "SELECT * FROM product WHERE id IN (" . implode(',', $selectedProducts) . ")";
    $selectedProductsResult = mysqli_query($conn, $selectedProductsQuery);

    $userQuery = "SELECT * FROM user";
    $userResult = mysqli_query($conn, $userQuery);

    $locationQuery = "SELECT * FROM location WHERE user_id = $userId";
    $locationResult = mysqli_query($conn, $locationQuery);

    $phoneNumberQuery = "SELECT * FROM user_phonenumbers WHERE user_id = $userId";
    $phoneNumberResult = mysqli_query($conn, $phoneNumberQuery);

    $locationData = mysqli_fetch_assoc($locationResult);
    $phoneNumberData = mysqli_fetch_assoc($phoneNumberResult);

    $transportQuery = "SELECT * FROM transport ";
    $transportResult = mysqli_query($conn, $transportQuery);
    $transportData = mysqli_fetch_assoc($transportResult);

    $promotionQuery = "SELECT * FROM promotion";
    $promotionResult = mysqli_query($conn, $promotionQuery);
    $promotionData = mysqli_fetch_assoc($promotionResult);

    $paymentQuery = "SELECT * FROM payment";
    $paymentResult = mysqli_query($conn, $paymentQuery);
    $paymentData = mysqli_fetch_assoc($paymentResult);

    $paymentQuery = "SELECT * FROM payment";
    $paymentResult = mysqli_query($conn, $paymentQuery);
    $paymentData = mysqli_fetch_assoc($paymentResult);

    $registersimQuery = "SELECT * FROM citizen_info where user_id = '$userId' and status = 2 and c_register > 0";
    $registersimResult = mysqli_query($conn, $registersimQuery);
    $registersimData = mysqli_fetch_assoc($registersimResult);

    $selectedTotalPrice = 0;
    mysqli_data_seek($selectedProductsResult, 0); // Reset to the first row
    while ($selectedProductRow = mysqli_fetch_assoc($selectedProductsResult)) {
        $selectedTotalPrice += $selectedProductRow['Price'];
    }
    $promotionQuery = "SELECT * 
FROM promotion 
WHERE min_order_amount <= $selectedTotalPrice
AND CURDATE() BETWEEN start_date AND end_date";
    $promotionResult = mysqli_query($conn, $promotionQuery);
    $promotionData = mysqli_fetch_assoc($promotionResult);
    if ($promotionData) {
        $minOrderAmount = $promotionData['min_order_amount'];
        $unit = $promotionData['unit'];
        $discount = $promotionData['discount'];

        if ($selectedTotalPrice >= $minOrderAmount) {
            if ($unit === 'percent') {
                // Apply percentage discount
                $discountAmount = ($selectedTotalPrice * $discount) / 100;
            } elseif ($unit === 'bath') {
                // Apply fixed amount discount
                $discountAmount = $discount;
            }
            $selectedTotalPrice -= $discountAmount;
        }
    }
    if (isset($_POST['submitOrder'])) {
        if (!empty($_POST['transport']) && !empty($_POST['payment']) && !empty($_POST['selected_phone_number']) && !empty($_POST['selected_location']) && !empty($_POST['selected_register_sim'])) {
            $query_count = "SELECT c_register FROM citizen_info  WHERE id = " . $_POST['selected_register_sim'];
            $result_count = mysqli_query($conn, $query_count);
            $row_count = mysqli_fetch_assoc($result_count);
            if (count($_SESSION['selectedProducts']) <= $row_count['c_register'] && $row_count['c_register'] != 0) {
                $countproduct = count($_SESSION['selectedProducts']);
                $transportId = $_POST['transport'];
                $transportQuery = "SELECT price FROM transport WHERE id = $transportId";
                $transportResult = mysqli_query($conn, $transportQuery);
                $transportData = mysqli_fetch_assoc($transportResult);
                $transportCost = $transportData['price'];
                $paymentChannelId = $_POST['payment'];
                $selectedPhoneNumberId = $_POST['selected_phone_number'];
                $selectedAddressId = $_POST['selected_location'];
                $selectedregissimId = $_POST['selected_register_sim'];
                $newProducts = $_SESSION['selectedProducts'];
                $price = $_POST['price'] + $transportCost;
                $referenceNo = $userId . date('YmdHis');
                $selctadrres = "SELECT * FROM location WHERE id = $selectedAddressId";
                $resultaddress = $conn->query($selctadrres);
                $addressDetailRow = $resultaddress->fetch_assoc();
                $addressDetails = "บ้านเลขที่:" . $addressDetailRow['houseno'] . "  หมู่ที่:" . $addressDetailRow['villageno'] . "  ตำบล:" . $addressDetailRow['subdistrict'] . "  อำเภอ:" . $addressDetailRow['district'] . "  จังหวัด:" . $addressDetailRow['province'] . "  ไปรษณีย์:" . $addressDetailRow['postcode'];
                $checkorder = "SELECT * from product 
        WHERE id IN (" . implode(',', $newProducts) . ")
        AND status = 0";
                $checkorderResult = mysqli_query($conn, $checkorder);
                if ($checkorderResult && mysqli_num_rows($checkorderResult) > 0) {
                    echo '<script>';
                    echo 'alert("ไม่สามารถสั่งซื้อได้ เนื่องจากสินค้าบางรายการอยู่ในสถานะที่ไม่สามารถสั่งซื้อได้");';
                    echo 'window.location.href = "cart_items.php";';
                    echo '</script>';
                    exit();
                } else {
                    $statusId = ($paymentChannelId == 1) ? 2 : 1;
                    // Check if the selected products exist in the order_item table for the user
                    $selectedPhoneNumbers = implode("', '", $_SESSION['selectedProducts']);
                    $duplicateOrderIds = array(); // เก็บ order_id ที่ซ้ำกัน

                    foreach ($_SESSION['selectedProducts'] as $productID) {
                        $checkProductQuery = "SELECT id, order_id FROM order_item WHERE product_id = $productID";
                        $checkProductResult = mysqli_query($conn, $checkProductQuery);

                        if ($checkProductResult && mysqli_num_rows($checkProductResult) > 0) {
                            $row = mysqli_fetch_assoc($checkProductResult);
                            $orderId = $row['order_id'];

                            if (!in_array($orderId, $duplicateOrderIds)) {
                                $duplicateOrderIds[] = $orderId;
                            }
                        }
                    }
                    if (!empty($duplicateOrderIds)) {
                        foreach ($duplicateOrderIds as $orderId) {
                            $deleteOrderItemQuery = "DELETE FROM order_item WHERE order_id = '$orderId'";
                            mysqli_query($conn, $deleteOrderItemQuery);
                            $deleteOrderTableQuery = "DELETE FROM order_table WHERE id = '$orderId'";
                            mysqli_query($conn, $deleteOrderTableQuery);
                        }
                    }
                    $promotionId = ($promotionData) ? $promotionData['id'] : 'NULL';
                    $ordeIDQuery = "SELECT MAX(id) as maxID FROM order_table"; // ค้นหาค่า ID ที่มากที่สุดในตาราง invoices
                    $ordeIDResult = mysqli_query($conn, $ordeIDQuery);
                    $ordeIDRow = mysqli_fetch_assoc($ordeIDResult);
                    $maxordeID = $ordeIDRow['maxID']; // รับค่า ID ที่มากที่สุด
                    $ordeSuffix = intval(substr($maxordeID, 10)); // แยกเลขท้ายของ ID และแปลงเป็นตัวเลข
                    $newordeSuffix = $ordeSuffix + 1; // เพิ่มค่าของเลขท้ายไป 1
                    $ordeID = 'OR' . date('Ymd') . str_pad($newordeSuffix, 5, '0', STR_PAD_LEFT);
                    $orderInsertQuery = "INSERT INTO order_table (id,date, order_time, status_id, transport_id, payment_channel_id, promotion_id, user_id, phone_number_id, address_id, price, reference_no,address_details,id_register_sim) 
    VALUES ('$ordeID',CURDATE(), CURTIME(), $statusId, $transportId, $paymentChannelId,  $promotionId, $userId, $selectedPhoneNumberId, $selectedAddressId, $price, '$referenceNo',' $addressDetails',$selectedregissimId)";

                    if (mysqli_query($conn, $orderInsertQuery)) {

                        $orderTableId = mysqli_insert_id($conn);
                        foreach ($_SESSION['selectedProducts'] as $productId) {
                            $updateStatusQuery = "
            UPDATE product
            SET status = 0
            WHERE id = $productId
        ";

                            mysqli_query($conn, $updateStatusQuery);
                            $orderItemInsertQuery = "INSERT INTO order_item (order_id, product_id) VALUES ('$ordeID', $productId)";
                            mysqli_query($conn, $orderItemInsertQuery);

                            // สร้างคำสั่ง SQL เพื่อลบข้อมูลจากตาราง cart_item
                            $delete_query = "DELETE FROM cart_item WHERE user_id = '$userId' AND product_id = '$productId'";
                            mysqli_query($conn, $delete_query);


                        }
                        unset($_SESSION['selectedProducts']);
                        if ($paymentChannelId == 1) {
                            $statusId = 2;
                            $updateStatusQuery = "UPDATE order_table SET status_id = $statusId WHERE id = '$ordeID'";
                            mysqli_query($conn, $updateStatusQuery);
                            header("Location: confirm_payment.php?order_id=" . $ordeID . "&price=" . $price . "&id_citizen=" . $_POST['selected_register_sim'] . "&count=" . $countproduct);
                        } else {
                            $statusId = 3;
                            $updateStatusQuery = "UPDATE order_table SET status_id = $statusId WHERE id = '$ordeID'";
                            mysqli_query($conn, $updateStatusQuery);
                            $count = $row_count['c_register'] - $countproduct;
                            $update_c_register = "UPDATE citizen_info SET c_register  = $count WHERE id =  " . $_POST['selected_register_sim'];
                            mysqli_query($conn, $update_c_register);
                            header("Location: index.php");
                        }
                    } else {
                        echo "Error: " . mysqli_error($conn);
                    }
                }
            } else {
                $_SESSION['error_message'] = "ไม่สามารถสั่งซื้อได้ เนื่องจากลงทะเบียนสามารถลงได้แค่ " . $row_count['c_register'] . " เท่านั้น ";
            }

        } else {
            $_SESSION['error_message'] = "โปรดใส่ข้อมูลให้ครบถ้วน";
        }

    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Lucky Phone Number Shop</title>
    <link rel="icon" href="unnamed.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="shop.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        $(document).ready(function () {
            $.ajax({
                url: 'get_userid.php',
                type: 'get',
                success: function (response) {
                    let js_userid = response;
                    if (!js_userid) {
                        // ถ้าไม่มีค่า session userid
                        Swal.fire({
                            icon: 'error',
                            title: 'คุณไม่สามารถเข้ามาหน้านี้ได้',
                            text: 'กรุณาเข้าสู่ระบบเพื่อเข้าถึงหน้านี้',
                            confirmButtonColor: '#3085d6',
                            showConfirmButton: false,
                            backdrop: 'rgba(0, 0, 0, 1)',
                            timer: 1500
                        }).then((result) => {
                            window.location.href = 'index.php';
                        });
                    } else {
                        console.log(sessionStorage.getItem(js_userid));
                    }
                }
            });
        });
    </script>
</head>

<style>
   body {
        padding-top: 0px;
        background-color: #111;
        color: white;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .btn-gradient-border {
        color: rgb(var(--text-color));
        border: 2px double transparent;
        background-image: linear-gradient(rgb(13, 14, 33), rgb(13, 14, 33)),
            radial-gradient(circle at left top, rgb(1, 110, 218), rgb(217, 0, 192));
        background-origin: border-box;
        background-clip: padding-box, border-box;
    }

    .text-glow {
        text-shadow: 0 0 80px rgb(192 219 255 / 75%), 0 0 32px rgb(65 120 255 / 24%);
    }

    .text-gradient {
        background: linear-gradient(to right, #30CFD0, #c43ad6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    tr th {
        text-align: center;
    }

    td {
        text-align: center;
    }

    table {
        border: 0px;
    }

    .grayed-out {
        background-color: rgba(128, 128, 128, 0.5);
        /* Gray with transparency */
    }

    main {
        padding-left: 10px;
    }

    .info-icon {
        cursor: pointer;
        font-size: 24px;
        color: blue;
    }

    /* Add these styles to your external CSS file */
    body {
        font-family: Arial, sans-serif;
        background-color: #111;
        color: white;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        padding: 0;
        margin: 0;
    }

    /* Header styles */
    h2 {
        color: #007bff;
        text-shadow: 2px 2px 4px #000;
    }

    /* Table styles */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        color: white;
    }

    table,
    th,
    td {
        border: 1px solid #333;
    }

    th,
    td {
        padding: 10px;
        text-align: center;
    }

    th {
        background-color: #007bff;
    }

    /* Button styles */
    button {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 10px 20px;
        cursor: pointer;
        border-radius: 5px;
    }

    button:hover {
        background-color: #0056b3;
    }

    /* Select styles */
    select {
        width: 100%;
        padding: 10px;
        border: 1px solid #333;
        border-radius: 5px;
        background-color: #333;
        color: white;
        font-size: 16px;
        margin-top: 10px;
    }

    /* Link styles */
    a {
        padding-top: 20px;
        color: #007bff;
        text-decoration: none;
    }

    a:hover {
        color: #0056b3;
    }

    /* Alert box styles */
    .alert {
        background-color: #ffcc00;
        color: #333;
        padding: 10px;
        margin-top: 20px;
        border-radius: 5px;
        display: none;
    }

    .product-image {
        width: 80px;
        height: 80px;
        border-radius: 50%;
    }

    main {
        padding: 20px;
    }

    select {
        width: 500px;
        font-size: 16px;
    }

    @media screen and (max-width: 800px) {
        select {
            width: 450px;
            font-size: 16px;
        }
    }

    @media screen and (max-width: 500px) {
        select {
            width: 300px;
            font-size: 16px;
        }
    }
</style>
</style>

<body style="padding-top: 130px;background-color: #111;color: white;">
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
    <?php include ('newnav.php'); ?>
    <main class="container">
        <h2 class="text-center mt-3">รายการสินค้าที่เลือก</h2>
        <table>
            <thead>
                <tr>
                    <th>ผู้ให้บริการ</th>
                    <th>เบอร์โทรศัพท์</th>
                    <th>ราคา</th>
                </tr>
            </thead>
            <tbody>
                <!-- Display data from the product table with IDs in $_SESSION['selectedProducts'] -->
                <?php
                $selectedProductsQuery = "SELECT * FROM product WHERE id IN (" . implode(',', $selectedProducts) . ")";
                $selectedProductsResult2 = mysqli_query($conn, $selectedProductsQuery);
                while ($selectedProductsRow = mysqli_fetch_assoc($selectedProductsResult2)):
                    ?>
                    <tr>
                        <td>
                            <?php

                            $providerName = $selectedProductsRow['provider_id'];
                            // Fetch and display the provider's image
                            $providerQuery = "SELECT providerlogo FROM providers WHERE id = '$providerName'";
                            $providerResult = mysqli_query($conn, $providerQuery);

                            if ($providerResult && mysqli_num_rows($providerResult) > 0) {
                                $providerData = mysqli_fetch_assoc($providerResult);
                                $providerImage = $providerData['providerlogo'];
                                echo '<img style="width: 80px;" src="provider/' . $providerImage . '" alt="Provider Image">';
                            } else {
                                echo 'Provider Image Not Found'; // Add an error message or default image here
                            }

                            ?>
                        </td>
                        <td>
                            <?php echo $selectedProductsRow['phonenumber']; ?>
                        </td>
                        <td>
                            <?php echo $selectedProductsRow['Price']; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Display total price of selected products -->

        <h2 class="mt-3">ราคารวมที่เลือก:
            <?php echo number_format($selectedTotalPrice, 2); ?> บาท
        </h2>
        <form method="POST" action="checkout.php">
            <div class="container">
                <div class="row">
                         <div class="col-md-12 col-xl-6">
                        <h2 class="mt-3">ช่องทางการส่ง</h2>
                        <select name="transport">
                            <?php
                            $transportResult = mysqli_query($conn, $transportQuery);
                            while ($transportRow = mysqli_fetch_assoc($transportResult)) {
                                echo "<option value='" . $transportRow['id'] . "'>" . $transportRow['transportname'] . " - " . $transportRow['price'] . " บาท</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <h2 class="mt-3">ช่องทางการชำระเงิน</h2>
                        <select name="payment">
                            <?php
                            // Fetch payment channel data for accurate looping
                            $paymentResult = mysqli_query($conn, $paymentQuery);
                            while ($paymentRow = mysqli_fetch_assoc($paymentResult)) {
                                echo "<option value='" . $paymentRow['id'] . "'>" . $paymentRow['Paymethod'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                         <div class="col-md-12 col-xl-6">
                        <h2 class="mt-3">เบอร์ติดต่อ</h2>
                        <select name="selected_phone_number" id="selected_phone_number">

                            <?php
                            // Fetch phone number data for accurate looping
                            $phoneNumberResult = mysqli_query($conn, $phoneNumberQuery);
                            while ($phoneRow = mysqli_fetch_assoc($phoneNumberResult)) {
                                echo "<option value='" . $phoneRow['phone_number'] . "'>" . $phoneRow['phone_number'] . "</option>";
                            }
                            ?>
                        </select>
                        <p id="phone_number_message" class="error-message"></p>
                    </div>

                    <div class="col-md-12 col-xl-6">
                        <h2 class="mt-3">ที่อยู่จัดส่ง</h2>
                        <select name="selected_location" id="selected_location">
                            <?php
                            // Fetch location data for accurate looping
                            $locationResult = mysqli_query($conn, $locationQuery);
                            while ($locationRow = mysqli_fetch_assoc($locationResult)) {
                                echo "<option value='" . $locationRow['id'] . "'>" . $locationRow['houseno'] . " " . $locationRow['villageno'] . " " . $locationRow['subdistrict'] . " " . $locationRow['district'] . " " . $locationRow['province'] . "" . $locationRow['postcode'] . "</option>";
                            }
                            ?>
                        </select>
                        <p id="location_message" class="error-message"></p>
                    </div>
                    <div class="col-md-12">
    <h2 class="mt-3">ข้อมูลการลงทะเบียนซิม</h2>
    <?php
    $registersimResult = mysqli_query($conn, $registersimQuery);
    if (mysqli_num_rows($registersimResult) > 0) {
        echo '<select name="selected_register_sim">';
        while ($registersimData = mysqli_fetch_assoc($registersimResult)) {
            echo "<option value='" . $registersimData['id'] . "'> ชื่อ:" . $registersimData['first_name'] . " " . $registersimData['last_name'] . " เลขบัตรประชาชน :" . $registersimData['citizen_id'] . "</option>";
        }
        echo '</select>';
    } else {
        echo '<a href="register_sim.php">No data available, click here to register SIM</a>';
    }
    ?>
</div>

                    </div>
                    <input type="hidden" name="price" id="price" value="<?php echo $selectedTotalPrice; ?>">
                    <div class="col-md-12 mt-4 ">
                        <button style="" type="submit" class="btn btn-success" name="submitOrder" id="submitOrder"
                            disabled>ยืนยันการสั่งซื้อ</button>
                        <a class="btn btn-danger" href="index.php">กลับไปหน้าขายสินค้า</a>
                    </div>

                </div>
            </div>

        </form>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const selectedPhoneNumber = document.getElementById('selected_phone_number');
                const selectedLocation = document.getElementById('selected_location');
                const submitOrderButton = document.getElementById('submitOrder');
                const phoneNumberMessage = document.getElementById('phone_number_message');
                const locationMessage = document.getElementById('location_message');
                selectedPhoneNumber.addEventListener('change', validateSelections);
                selectedLocation.addEventListener('change', validateSelections);

                function validateSelections() {
                    // Check if a phone number is selected
if (selectedPhoneNumber.value === '') {
    phoneNumberMessage.innerHTML = 'ไม่มีเบอร์มือถือ(<a href="my_profile.php">สามารถเพิ่มได้ที่เมนูโปรไฟล์ของฉัน</a>)';
} else {
    phoneNumberMessage.textContent = '';
}

// Check if a location is selected
if (selectedLocation.value === '') {
    locationMessage.innerHTML = 'ไม่มีที่อยู่จัดส่ง(<a href="add_location.php">สามารถเพิ่มได้ที่เมนูจัดการที่อยู่ในการส่ง</a>)';
} else {
    locationMessage.textContent = '';
}


                    // Enable or disable the "ยืนยันการสั่งซื้อ" button based on selections
                    if (selectedPhoneNumber.value !== '' && selectedLocation.value !== '') {
                        submitOrderButton.disabled = false;
                    } else {
                        submitOrderButton.disabled = true;
                    }
                }

                // Initial validation when the page loads
                validateSelections();
            });
            sessionStorage.setItem('countdownTime', 2 * 60);
        </script>

        <script src="cartcount.js">
        </script>
    </main>
</body>

</html>