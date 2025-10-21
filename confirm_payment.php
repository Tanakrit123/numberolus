<?php
session_start();
require_once "connection.php";
if (isset($_SESSION['userid'])) {
    $userId = $_SESSION['userid'];

    if (isset($_GET['order_id'])) {
        $orderId = $_GET['order_id'];
        // Handle the button click to update the order status using AJAX
        if (isset($_GET['updateStatus']) && $_GET['updateStatus'] == '1') {
            $updateStatusQuery = "UPDATE order_table SET status_id = 1 WHERE id = $orderId";
            mysqli_query($conn, $updateStatusQuery);
            // Redirect to a success page or perform other actions after updating the status
            header("Location: Shop.php");
            exit();
        } elseif (isset($_GET['updateStatus']) && $_GET['updateStatus'] == '4') {
            $updateStatusQuery = "UPDATE order_table SET status_id = 4 WHERE id = $orderId";
            mysqli_query($conn, $updateStatusQuery);
            // Delete order_item and order_table if the countdown is complete
            if (isset($_GET['countdownExpired']) && $_GET['countdownExpired'] == '1') {
                $deleteOrderItemQuery = "DELETE FROM order_item WHERE order_id = $orderId";
                $deleteOrderTableQuery = "DELETE FROM order_table WHERE id = $orderId";
                mysqli_query($conn, $deleteOrderItemQuery);
                mysqli_query($conn, $deleteOrderTableQuery);
            }

            // Redirect to a success page or perform other actions after updating the status
            header("Location: index.php");
            exit();
        }
    }

    require_once 'gbprimepay.php';
    $token = "aCv0uQwZsAQ+uO7+wj8DFq9xWkX2KEQjcfnfSCQkk1VqNL0I9tvmVIl2nG7XVHDOe/uRPeXwZ2i3Jrh8hxChQDQpBfLekd8W9Z7a1smMnIy3cwVW9EPdqYX+IOjpxpLfZU+aN7rs0t3TDtF59SOon9vgo6BWLWGBF391PF8ebQfWK7du";
    $order_id = mysqli_real_escape_string($conn, $_GET['order_id']); // เพื่อป้องกัน SQL injection
    $orderQuery = "SELECT reference_no FROM order_table WHERE id = '$order_id'";
    $orderResult = mysqli_query($conn, $orderQuery);
    $orderData = mysqli_fetch_assoc($orderResult);
    $selectedTotalPrice = $_GET['price'];
    $referenceNo = $orderData['reference_no'];
    $gbprimepay = new GBPrimePay();
    $qrcode = $gbprimepay->promptpay([
        'amount' => $selectedTotalPrice,
        'referenceNo' => $referenceNo,
        'backgroundUrl' => 'https://numberplus.shop/gbprimepay.webhook.php',
    ], $token);
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Confirm Payment</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

        var stats = 0;
        setInterval(() => {
            axios.post('conjob.php', {
                ref: '<?php echo $referenceNo ?>'
            })
                .then(function (response) {
                    var status = response.data.status_id;
                    if (status == '1') {
                        stats = 1; // เปลี่ยนค่าของตัวแปร stats เมื่อสถานะเป็น 1
                        updateProductStatus();
                    }
                    else if (status == '4') {
                        Swal.fire({
                            title: 'Cancel!',
                            text: 'Payment cancel',
                            icon: 'error',
                            showConfirmButton: false,
                            timer: 1500 // 1.5 seconds
                        }).then(function () {
                            // Redirect to index.php after 1.5 seconds
                            window.location.href = 'index.php';
                        });

                    }
                })
                .catch(function (error) {
                    // Handle error console.log(error);
                })
                .then(function () {
                    // always executed
                });
        }, 1000);

        var orderId = <?php echo json_encode($orderId); ?>;
        var countdownTime;

        // Check if there is remaining time in sessionStorage
        if (sessionStorage.getItem('countdownTime')) {
            countdownTime = parseInt(sessionStorage.getItem('countdownTime'));
        } else {
            // If there is no remaining time, set it to the default value (2 minutes)
            countdownTime = 2 * 60;
            sessionStorage.setItem('countdownTime', countdownTime); // Set initial countdown time
        }

        var countdown = setInterval(function () {
            var minutes = Math.floor(countdownTime / 60);
            var seconds = countdownTime % 60;
            document.getElementById("countdown").innerHTML = minutes + "m " + seconds + "s ";
            if (countdownTime <= 0) {
                updateOrderStatus(4);
                clearInterval(countdown);
            } else {
                countdownTime--;
                sessionStorage.setItem('countdownTime', countdownTime);
            }
        }, 1000); // Update every 1 second (1000 milliseconds)
        function updateOrderStatus(status) {
            var updateStatus = status;
            axios.get('updateOrderStatus.php', {
                params: {
                    order_id: orderId,
                    updateStatus: updateStatus
                }
            })
                .then(function (response) {
                    console.log(response.data);

                })
                .catch(function (error) {
                    console.error(error);
                });
        }
        function updateProductStatus() {
            var referenceNo = "<?php echo $referenceNo; ?>";
            axios.get('update_product_status.php', {
                params: {
                    reference_no: referenceNo,
                    id_citizen: '<?php echo $_GET['id_citizen'] ?>',
                    countregister: '<?php echo $_GET['count'] ?>'
                }
            })
                .then(function (response) {
                    if (response.data.message == "success") {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Payment has been made.',
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(function () {
                            window.location.href = 'index.php';
                        });

                    }
                })
                .catch(function (error) {
                    console.error('Error updating product status:', error);
                });
        }

    </script>
    <style>
        body {
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .background {
            position: absolute;
            width: 100%;
            height: 100%;
            background: url(https://lh4.googleusercontent.com/proxy/gdKMsKqzMFQ1xEVJf9lNNfL7pw_HG3DaHZij1yJPHGPLQYzY_FXqVrSsC0Q2VK49HPML25NGCls545UIGYmTs6y11TAXtLcKAv_HmKA=w3840-h2160-p-k-no-nd-mv);
            background-position: center center;
            background-size: cover;
            animation: zoom 100s infinite alternate;
            animation-timing-function: linear;
        }

        #app {
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        #countdown {
            position: absolute;
            top: 10px;
            right: 10px;
            color: white;
            font-size: 24px;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        .btn-cancel {
            margin-top: 20px;
        }

        @keyframes zoom {
            from {
                transform: scale(1.01)
            }

            to {
                transform: scale(1.50)
            }
        }

        .btn-gradient-border {
            color: white;
            border: 2px double transparent;
            background-image: linear-gradient(rgb(13, 14, 33), rgb(13, 14, 33)),
                radial-gradient(circle at left top, rgb(1, 110, 218), rgb(217, 0, 192));
            background-origin: border-box;
            background-clip: padding-box, border-box;

        }

        .custom-button {
            text-align: center;
        }


        .btn:hover {
            color: darkmagenta;
        }
    </style>
</head>

<body>
    <div class="background"></div>
    <div id="app">
        <div class="container text-center mt-2">
            <div id="countdown"></div>
            <img src="<?php echo $qrcode; ?>" alt="QR Code">
            <form>
                <button type="button" class="btn btn-gradient-border btn-glow btn-lg mt-2 "
                    onclick="updateOrderStatus(4)">ยกเลิก</button>
                <!--<button type="button" class="btn btn-danger mt-2" onclick="updateOrderStatus(4)">ยกเลิก</button>-->
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>


        // เพิ่ม event listener เมื่อมีการกดปุ่มย้อนกลับ

       /*window.addEventListener('unload', handlePageUnload);

        window.addEventListener('beforeunload', handlePageLeave);

        function handlePageLeave(event) {
            if (stats !== 1) {
                // If the stats variable is not 1, delete data
                deleteData();
                // For modern browsers, you may need to use a delay for the redirec

            }
        }
        function handlePageUnload(event) {
            if (stats !== 1) {
                // If the stats variable is not 1, delete data
                deleteData();
            }
        }
        function deleteData() {
            // ดึง referenceNo จากตาราง order_table หรือจากตัวแปรที่เกี่ยวข้อง
            var referenceNo = "<?php echo $referenceNo; ?>";

        // ส่งคำขอ AJAX เพื่อลบข้อมูลในตาราง
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'delete_data.php?reference_no=' + referenceNo, true);
        xhr.send();
        window.location.href = 'index.php';
        }* /
    </script>
</body>

</html>