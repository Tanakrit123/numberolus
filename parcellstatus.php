<?php
session_start();
require_once "connection.php";
if (isset($_SESSION['userid'])) {
    $user_id = $_SESSION['userid'];
    // Pagination
    $itemsPerPage = 10;
    $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
    $offset = ($currentPage - 1) * $itemsPerPage;

    // Fetch order information with details and apply pagination
    $query = "SELECT
    ot.id AS OrderID,
    ot.date AS OrderDate,
    s.status_name AS PaymentStatus,
    ot.payment_channel_id AS PaymentChannelID,
    ot.transport_id AS TransportID,
    ot.order_time AS Odtime,
    SUM(p.Price) AS SumPrice,
    GROUP_CONCAT(DISTINCT pr.providerlogo, ' หมายเลข ', p.phonenumber, ' ราคา ', p.Price ORDER BY oi.id ASC SEPARATOR '<br>') AS Products,
    CONCAT(l.houseno, ', ', l.villageno, ', ', l.subdistrict, ', ', l.district, ', ', l.province, ' ', l.postcode) AS Location,
    ot.parcel_code AS ParcelCode
FROM order_table ot
LEFT JOIN order_item oi ON ot.id = oi.order_id
LEFT JOIN product p ON oi.product_id = p.id
LEFT JOIN status s ON ot.status_id = s.id
LEFT JOIN location l ON ot.address_id = l.id
LEFT JOIN providers pr ON p.provider_id = pr.id
WHERE ot.user_id = $user_id
GROUP BY ot.id, ot.date, ot.payment_channel_id, ot.transport_id, l.houseno, l.villageno, l.subdistrict, l.district, l.province, l.postcode, s.status_name
ORDER BY ot.id DESC LIMIT $offset, $itemsPerPage";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Database error: " . mysqli_error($conn));
    }

    // Fetch the total number of orders for pagination
    $totalOrdersQuery = "SELECT COUNT(DISTINCT ot.id) AS totalOrders FROM order_table ot WHERE ot.user_id = $user_id";
    $totalOrdersResult = mysqli_query($conn, $totalOrdersQuery);
    $totalOrdersData = mysqli_fetch_assoc($totalOrdersResult);
    $totalOrders = $totalOrdersData['totalOrders'];
    $totalPages = ceil($totalOrders / $itemsPerPage);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Add Location</title>
    <link rel="icon" href="unnamed.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="shop.css">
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
                            confirmButtonText: 'ไปที่หน้าแรก',
                            backdrop: 'rgba(0, 0, 0, 1)'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = 'index.php';
                            }
                        });
                    } else {
                        console.log(sessionStorage.getItem(js_userid));
                    }
                }
            });
        });
    </script>
</head>

<body style="background-color: black;">
    <style>
        /* Style for the form container */

        /* Style for form labels and input fields */
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }

        /* Style for the submit button */
        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 3px;
            padding: 10px 20px;
            cursor: pointer;
        }

        /* Style for the table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            color: #fff;
            border: 1px solid #ccc;
            padding: 5px;

        }

        th {
            background-color: #f2f2f2;

            color: #fff;
        }
    </style>
    <?php
    if (!isset($_SESSION['userid'])) {
        include ('navmenu.php');

    } else {
        require_once ('newnav.php');
    }
    ?>
    <main>
        <div class="container text-center">
            <div style="margin-top:8%;background-color: #313133;" class="p-2 rounded">
                <h1 class="text-white">สถานะพัสดุ</h1>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="color: #fff;">พัสดุ</th>
                            <th style="color: #fff;">วันและเวลาสั่งซื้อ</th>
                            <th style="color: #fff;">ที่อยู่ในการจัดส่ง</th>
                            <th style="color: #fff;">สถานะการจัดส่ง</th>
                            <th style="color: #fff;">สถานะการชำระ</th>
                            <th style="color: #fff;">เลขพัสดุ</th>
                            <th style="color: #fff;">ช่องทางการชำระ</th>
                            <th style="color: #fff;">ราคารวม</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $previousOrderId = null; // Initialize a variable to track the previous order ID
                        
                        while ($row = mysqli_fetch_assoc($result)) {
                            $order_id = $row['OrderID'];
                            $date = $row['OrderDate'];
                            $paymentStatus = $row['PaymentStatus'];
                            $paymentChannel = $row['PaymentChannelID'];
                            $transportID = $row['TransportID'];
                            $sumPrice = $row['SumPrice'];
                            $products = $row['Products'];
                            $location = $row['Location'];
                            $odTime = $row['Odtime'];
                            $parcelCode = $row['ParcelCode'];

                            $status = 'กำลังเตรียมสินค้า'; // Default status
                        
                            // Check the status_id from the order_table
                            $statusQuery = "SELECT status_id,parcel_code FROM order_table WHERE id = '$order_id'";
                            $statusResult = mysqli_query($conn, $statusQuery);
                            if ($statusResult) {
                                $statusData = mysqli_fetch_assoc($statusResult);
                                $status_id = $statusData['parcel_code'];
                                $status2 = $statusData['status_id'];
                                // Check the status_id and update $status accordingly
                                if ($status_id != null) {
                                    $status = "จัดส่งแล้ว";
                                }
                                if ($status2 == 4) {
                                    $status = "ยกเลิก";
                                }
                            }

                            // Display the "Products" column only once for each order
                            if ($order_id !== $previousOrderId) {
                                ?>
                                <tr>
                                    <td style="color: #fff; white-space: nowrap;">
                                        <?php
                                        // Explode the products into an array
                                        $productLines = explode('<br>', $products);

                                        // Loop through the product lines and extract product name and price
                                        foreach ($productLines as $productLine) {
                                            $productInfo = explode(' หมายเลข ', $productLine);
                                            $productName = $productInfo[0];
                                            $productPrice = $productInfo[1];
                                            // Extract the image name
                                            $imageName = preg_replace('/^.*\s/', '', $productName);

                                            // Display the image and product details
                                            echo '<img style="width: 80px;" src="provider/' . $imageName . '" alt="' . $productName . '">
                                        <div style="border-radius:10px; background-color: #97bd6c; display: inline-block; padding: 5px;">
                                            ' . $productPrice . '
                                        </div>
                                        <br>';
                                        }
                                        ?>
                                    </td>
                                    <td style="color: #fff;">
                                        <?php echo $date . '<br>' . $odTime; ?>
                                    </td>
                                    <td style="color: #fff;">
                                        <?php echo $location; ?>
                                    </td>
                                    <td style="color: #fff;">
                                        <?php echo $status; ?>
                                    </td>
                                    <td style="color: #fff;">
                                        <?php echo $paymentStatus; ?>
                                    </td>
                                    <td style="color: #fff;">
                                        <?php
                                        if ($parcelCode !== null) {
                                            echo $parcelCode;
                                        } else {
                                            echo "ยังไม่มีเลขพัสดุ";
                                        }
                                        ?>
                                    </td>
                                    <td style="color: #fff;">
                                        <?php
                                        // Fetch the Payment Method name from the "payments" table
                                        $paymentMethodID = $paymentChannel; // Assuming paymentChannel is the ID
                                        $paymentMethodQuery = "SELECT Paymethod FROM payment WHERE id = $paymentMethodID";
                                        $paymentMethodResult = mysqli_query($conn, $paymentMethodQuery);

                                        if ($paymentMethodResult) {
                                            $paymentMethodData = mysqli_fetch_assoc($paymentMethodResult);
                                            $paymentMethodName = $paymentMethodData['Paymethod'];

                                            echo $paymentMethodName; // Display the Payment Method name
                                        } else {
                                            // Handle the case where the query fails or no matching method is found
                                            echo "Unknown Payment Method";
                                        }
                                        ?>
                                    </td>
                                    <td style="color: #fff;">
                                        <?php echo number_format($sumPrice); ?>
                                    </td>
                                </tr>
                                <?php
                                $previousOrderId = $order_id; // Update the previous order ID
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <script src="cartcount.js"></script>
</body>

</html>