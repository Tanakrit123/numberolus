<?php
session_start();
if (isset($_SESSION['userid'])) {
    require_once "connection.php";
    $userId = $_SESSION['userid'];
    $cartQuery = "SELECT p.* FROM product p INNER JOIN cart_item c ON p.id = c.product_id WHERE c.user_id = '$userId'";
    $cartResult = mysqli_query($conn, $cartQuery);
}

if (isset($_POST['delete_cart'])) {
    $cartItemId = $_POST['delete_cart'];
    $delete_query = "DELETE FROM cart_item WHERE user_id = '$userId' AND product_id = '$cartItemId'";
    mysqli_query($conn, $delete_query);
    echo json_encode(array('status' => 'success'));
    exit();
}

if (isset($_POST['submitCheckout'])) {
    // Set the session variable
    $_SESSION['selectedProducts'] = $_POST['selectedProducts'];
    // Redirect to the checkout page
    header("Location: checkout.php");
    exit();
}
function isProductAllowedToPurchase($productId, $conn)
{
    $orderStatusQuery = "SELECT * FROM product WHERE id = $productId AND status = 0 ";
    $result = mysqli_query($conn, $orderStatusQuery);
    if (mysqli_num_rows($result) > 0) {
        return false; // ถ้าพบสินค้าที่ถูกขายแล้ว ให้ส่งค่า false
    }

    return true; // ถ้าไม่พบสินค้าที่ถูกขายแล้ว ให้ส่งค่า true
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
                            confirmButtonText: 'ไปที่หน้าแรก'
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

    .input-group {
        padding-left: 50px;
        padding-bottom: 50%;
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

    .info-icon {
        cursor: pointer;
        font-size: 24px;
        color: blue;
    }

    .popup-message {
        display: none;
        position: fixed;
        background: white;
        border: 1px solid #ccc;
        padding: 10px;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .unavailable-product {
        color: gray;
        text-decoration: line-through;
    }
</style>

<body style="padding-top: 100px;background-color: #111;color: white;">
    <?php include ('newnav.php'); ?>
    <main>
        <h2>ตะกร้าสินค้า</h2>
        <div class="container" style="color: white;">
            <form action="cart_items.php" method="post">
                <table class="table table-dark dataTable" id="dataTable">
                    <thead>
                        <tr>
                            <th>เลือก</th>
                            <th>ผู้ให้บริการ</th>
                            <th>เบอร์โทรศัพท์</th>
                            <th>ราคา</th>
                            <th>ลบ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartResult as $cartRow): ?>
                            <tr>
                                <td>
                                    <?php if (isProductAllowedToPurchase($cartRow['id'], $conn)): ?>
                                        <input type="checkbox" name="selectedProducts[]" value="<?php echo $cartRow['id']; ?>"
                                            data-price="<?php echo $cartRow['Price']; ?>">
                                    <?php else: ?>
                                        <input type="checkbox" name="selectedProducts[]" value="<?php echo $cartRow['id']; ?>"
                                            data-price="<?php echo $cartRow['Price']; ?>" disabled>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $providerName = $cartRow['provider_id'];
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
                                <td <?php if (!isProductAllowedToPurchase($cartRow['id'], $conn)): ?>class="unavailable-product" <?php endif; ?>>
                                    <?php echo $cartRow['phonenumber']; ?>
                                </td>
                                <td <?php if (!isProductAllowedToPurchase($cartRow['id'], $conn)): ?>class="unavailable-product" <?php endif; ?>>
                                    <?php echo number_format($cartRow['Price']); ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger"
                                        onclick="confirmDelete(<?php echo $cartRow['id']; ?>)">Delete</button>

                                </td>
                            </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
                <h4 style="padding: 20px; border-radius: 10px; background-color: green; width: fit-content;">
                    รวมทั้งสิ้น: <span id="selectedTotalPrice">0</span>฿
                </h4>
                <!-- Checkout button -->
                <div class="cart-buttons">
                    <button type="submit" name="submitCheckout" class="btn btn-primary">checkout</button>
                    <a href="index.php" class="btn btn-light">กลับสู่หน้าซื้อ</a>
                </div>
                <div class="info-icon" id="infoIcon">&#9432;</div>
                <div class="popup-message" id="popupMessage">
                    <p style="color:red;">หากสินค้าหายนั้นหมายความว่าถูกขายออกไปแล้ว..ขออภัยด้วยครับ</p>
                </div>
            </form>
        </div>
    </main>
    <script>
        function confirmDelete(cartItemId) {
            // Check if cartItemId is correct
            Swal.fire({
                title: 'ยืนยันการลบ',
                text: 'คุณแน่ใจหรือไม่ที่ต้องการลบสินค้านี้ออกจากรถเข็น?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'ใช่, ลบ!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('cart_items.php', {
                        method: 'POST',
                        body: new URLSearchParams({
                            'delete_cart': cartItemId
                        })
                    }).then(response => {
                        if (response.ok) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Delete successfully",
                                icon: "success",
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                window.location.reload(); // Reload the page after successful deletion
                            });
                        }
                    }).catch(error => {
                        console.error('Error deleting item:', error);
                        Swal.fire({
                            title: "Error!",
                            text: "Delete fail",
                            icon: "error"
                        });
                    });
                }
            });
        }
        $(document).ready(function () {
            $.ajax({
                url: 'get_userid.php', // เส้นทางไปยังไฟล์ PHP ที่ใช้เพื่อดึงค่า session userid
                type: 'GET',
                success: function (response) {
                    let js_userid = response;
                    if (!js_userid) {
                        // ถ้าไม่มีค่า session userid
                        Swal.fire({
                            icon: 'error',
                            title: 'คุณไม่สามารถเข้ามาหน้านี้ได้',
                            text: 'กรุณาเข้าสู่ระบบเพื่อเข้าถึงหน้านี้',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'ไปที่หน้าแรก'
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
        // เมื่อหน้าเว็บโหลดเสร็จแล้ว
        document.addEventListener("DOMContentLoaded", function () {
            // รับ checkbox ที่มีชื่อ "selectedProducts[]"
            const checkboxes = document.querySelectorAll('input[name="selectedProducts[]"]');

            // เพิ่มการตรวจสอบเมื่อ checkbox ถูกเลือกหรือยกเลิก
            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    updateTotalPrice(); // เรียกฟังก์ชันอัปเดตราคารวม
                });
            });

            // ฟังก์ชันสำหรับอัปเดตราคารวม
            function updateTotalPrice() {
                let selectedTotalPrice = 0;

                // วนลูปผ่าน checkbox เพื่อคำนวณราคารวม
                checkboxes.forEach(function (checkbox) {
                    if (checkbox.checked) {
                        // ดึงราคาจาก data-price ที่คุณเพิ่มให้กับ input checkbox ได้
                        const price = parseFloat(checkbox.getAttribute('data-price'));
                        selectedTotalPrice += price;
                    }
                });

                // แสดงราคารวมที่ถูกคำนวณใน span
                document.getElementById('selectedTotalPrice').textContent = selectedTotalPrice.toFixed(2);
            }

            // อัปเดตราคารวมเมื่อหน้าเว็บโหลดเสร็จและเรียกฟังก์ชันอัปเดตราคารวมเริ่มต้น
            updateTotalPrice();
        });
        // Get the info icon and popup message elements
        const infoIcon = document.getElementById('infoIcon');
        const popupMessage = document.getElementById('popupMessage');
        // Add a click event listener to the info icon
        infoIcon.addEventListener('click', () => {
            // Toggle the display of the popup message
            if (popupMessage.style.display === 'block') {
                popupMessage.style.display = 'none';
            } else {
                popupMessage.style.display = 'block';
            }
        });
    </script>
    <script src="cartcount.js"> </script>
</body>

</html>