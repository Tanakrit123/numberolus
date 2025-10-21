<?php
session_start();
require_once "connection.php";
require_once "calculate.php";
function getProviderPackages($providerId, $conn)
{
    $query = "SELECT id, detail FROM package WHERE pid = '$providerId'";
    $result = mysqli_query($conn, $query);

    $packageOptions = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $packageOptions[] = $row;
    }

    return $packageOptions;
}
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $lotQuery = "SELECT lots, total_items, IFNULL(product_c, 0) AS product_c 
    FROM lot INNER JOIN ( SELECT lot_id, SUM(amount) AS total_items FROM lot_item GROUP BY lot_id ) AS item_count ON lot.lots = item_count.lot_id 
    LEFT JOIN ( SELECT lot_id , COUNT(product.lot_id) AS product_c , product.id AS prid FROM product GROUP BY lot_id ) AS product_count ON lot.lots = product_count.lot_id 
    GROUP BY lot.lots 
    HAVING (product_c != total_items OR product_c IS NULL) OR lot.lots IN ( SELECT lot_id FROM product WHERE id = '$product_id' );  ";
    $lotResult = mysqli_query($conn, $lotQuery);
    $lotOptions = mysqli_fetch_all($lotResult, MYSQLI_ASSOC);

    $query = "SELECT * FROM product WHERE id = $product_id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $phonenumber = $_POST['phonenumber'];
        if (!empty($_POST['phonenumber']) && strlen($_POST['phonenumber']) === 10) {
            $provider_id = $_POST['provider'];
            $price = $_POST['price'];
            $lot = $_POST['lot'];

            $product_query = "SELECT * FROM product WHERE id = $product_id";
            $product_result = mysqli_query($conn, $product_query);
            $product = mysqli_fetch_assoc($product_result);
            $oldPhonenumber = $product['phonenumber'];

            $updateQuery = "UPDATE product SET phonenumber = '$phonenumber', provider_id = $provider_id, Price = $price ,lot_id= '$lot' WHERE id = $product_id";
            $updateResult = mysqli_query($conn, $updateQuery);
            if ($phonenumber != $oldPhonenumber) {
                $delete_auspicious_sql = "DELETE FROM auspicious_value WHERE id_product = '$product_id'";
                $delete = mysqli_query($conn, $delete_auspicious_sql);
                $delete_birthday_sql = "DELETE FROM product_birth_info WHERE product_id = '$product_id'";
                mysqli_query($conn, $delete_birthday_sql);
                $pairNumbersQuery = "SELECT Pair FROM numbermeanings";
                $pairNumbersResult = mysqli_query($conn, $pairNumbersQuery);

                $phonenumber2 = substr($phonenumber, 3);
                $foundPairs = array();
                if ($pairNumbersResult) {
                    while ($row = mysqli_fetch_assoc($pairNumbersResult)) {
                        $numberMeaning = $row['Pair'];
                        $pos = 0;
                        while (($pos = strpos($phonenumber2, $numberMeaning, $pos)) !== false) {
                            $foundPairs[] = $numberMeaning;
                            $pos += strlen($numberMeaning); // ใช้ strlen แทน 1 เพื่อให้สามารถข้ามไปยังตำแหน่งถัดไปอย่างถูกต้อง
                        }
                    }
                    foreach ($foundPairs as $number) {
                        $number = mysqli_real_escape_string($conn, $number); // Sanitize input to prevent SQL injection
                        $insertAuspiciousQuery = "INSERT INTO auspicious_value (id_product, number) 
                                                                    VALUES ('$product_id', '$number')";
                        $insertAuspiciousResult = mysqli_query($conn, $insertAuspiciousQuery);

                        if (!$insertAuspiciousResult) {
                            echo "Error inserting data into auspicious_value table: " . mysqli_error($conn);
                            exit;
                        }
                    }
                } else {
                    echo "เกิดข้อผิดพลาดในการดึงข้อมูลจากตาราง 'numbermeanings': " . mysqli_error($conn);
                }
                $birthInfoQuery = "SELECT * FROM birth_info
                            WHERE lucky_number REGEXP CONCAT('[', SUBSTRING('$phonenumber', 4, 10), ']')
                            AND unlucky_number NOT REGEXP CONCAT('[', SUBSTRING('$phonenumber', 8, 3), ']')";

                $birthInfoResult = mysqli_query($conn, $birthInfoQuery);
                if ($birthInfoResult && mysqli_num_rows($birthInfoResult) > 0) {
                    while ($row = mysqli_fetch_assoc($birthInfoResult)) {
                        $day = $row['day'];
                        $insertProductBirthInfoQuery = "INSERT INTO product_birth_info (product_id, day)
                                                VALUES ('$product_id', '$day')";
                        $insertProductBirthInfoResult = mysqli_query($conn, $insertProductBirthInfoQuery);
                        if (!$insertProductBirthInfoResult) {
                            $_SESSION['error_message'] = "Error inserting data into product_birth_info table: " . mysqli_error($conn);
                            header('productmanage.php');

                        }
                    }
                } else {
                    $_SESSION['error_message'] = "Error retrieving birth info data: " . mysqli_error($conn);
                    header('productmanage.php');

                }
            }
            if ($updateResult) {
                echo $_SESSION['success_message'] = "Product updated successfully";
                header("Location: productmanage.php");
                exit();
            } else {
                $_SESSION['error'] = "Something went wrong";
                exit();
            }
        } else {
            $_SESSION['error_message'] = "ใส่ตัวเลขให้ครบ 10 ตัว";
            header('Location: edit_product.php?id=' . $_GET['id']); // กลับไปยังหน้าแก้ไขสินค้า
            exit();
        }
    }

}

$queryProviders = "SELECT * FROM providers";
$resultProviders = mysqli_query($conn, $queryProviders);

$providerOptions = [];
while ($row = mysqli_fetch_assoc($resultProviders)) {
    $providerOptions[] = $row;
}

// Fetch package information based on the selected provider
$selectedProviderId = $product['provider_id'];
$packageOptions = getProviderPackages($selectedProviderId, $conn);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Edit Product</title>
    <!-- Include necessary CSS files from startbootstrap-sb-admin-2-gh-pages -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</head>

<body>
    <div class="container">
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
        <h1 class="h3 mb-4 text-gray-800">Edit Product</h1>
        <form method="post">
            <div class="form-group">
                <label for="phonenumber">Phone Number</label>
                <input type="text" class="form-control" name="phonenumber"
                    value="<?php echo $product['phonenumber']; ?>" required>
            </div>
            <div class="form-group">
                <label for="lot">LOT</label>
                <select class="form-control" name="lot" id="lot" required>
                    <?php foreach ($lotOptions as $lotOption): ?>
                        <option value="<?php echo $lotOption['lots']; ?>" <?php if ($product['lot_id'] === $lotOption['lots'])
                               echo "selected"; ?>>
                            <?php echo $lotOption['lots']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="provider">Provider</label>
                <select class="form-control" name="provider" id="Provider" required>

                </select>
            </div>
            <div class="form-group">
                <label for="package">Package</label>
                <select class="form-control" name="package" required>
                    <?php foreach ($packageOptions as $packageOption): ?>
                        <option value="<?php echo $packageOption['id']; ?>" <?php if ($product['pacid'] === $packageOption['id'])
                               echo "selected"; ?>>
                            <?php echo $packageOption['detail']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="price">Price</label>
                <input type="text" class="form-control" name="price" value="<?php echo $product['Price']; ?>" required>
            </div>
            <input type="hidden" name="productid" id="productid" value="<?php echo $_GET['id']; ?>">
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>

    <!-- Include necessary JS files from startbootstrap-sb-admin-2-gh-pages -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>


    <script>
        // เมื่อเอกสาร HTML โหลดเสร็จสมบูรณ์
        $(document).ready(function () {
            // ส่ง request เมื่อหน้าเว็บโหลดเสร็จสมบูรณ์
            $.ajax({
                url: 'get_lot_edit.php', // ตั้งค่า URL ของเซิร์ฟเวอร์ที่ต้องการส่ง request ไป
                type: 'POST', // หรือ 'GET' ตามที่ต้องการ
                data: {
                    lotid: $('#lot').val(), // ส่งค่า lot id จาก dropdown 'lot'
                    productid: $('#productid').val() // ส่งค่า product id
                },
                success: function (response) {
                    // การดำเนินการหลังจากที่ได้รับข้อมูลจากเซิร์ฟเวอร์
                    $('#Provider').html(response); // อัปเดต dropdown 'Provider' ด้วยข้อมูลที่ได้รับ
                },
                error: function (xhr, status, error) {
                    // การดำเนินการเมื่อเกิดข้อผิดพลาดในการส่ง request
                    console.error('เกิดข้อผิดพลาดในการส่ง request: ', error);
                }
            });

            // เมื่อค่าใน dropdown 'lot' เปลี่ยนแปลง
            $('#lot').on('change', function () {
                // ส่ง request เมื่อค่าใน dropdown 'lot' เปลี่ยนแปลง
                $.ajax({
                    url: 'get_lot_edit.php', // ตั้งค่า URL ของเซิร์ฟเวอร์ที่ต้องการส่ง request ไป
                    type: 'POST', // หรือ 'GET' ตามที่ต้องการ
                    data: {
                        lotid: $(this).val(), // ส่งค่า lot id ใหม่จาก dropdown 'lot'
                        productid: $('#productid').val() // ส่งค่า product id เดิม
                    },
                    success: function (response) {
                        // การดำเนินการหลังจากที่ได้รับข้อมูลจากเซิร์ฟเวอร์
                        $('#Provider').html(response); // อัปเดต dropdown 'Provider' ด้วยข้อมูลที่ได้รับ
                    },
                    error: function (xhr, status, error) {
                        // การดำเนินการเมื่อเกิดข้อผิดพลาดในการส่ง request
                        console.error('เกิดข้อผิดพลาดในการส่ง request: ', error);
                    }
                });
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            $('select[name="provider"]').change(function () {
                var selectedProviderId = $(this).val();
                $.ajax({
                    url: 'get_packages.php',
                    type: 'POST',
                    data: { providerId: selectedProviderId },
                    success: function (response) {
                        $('select[name="package"]').html(response);
                    }
                });
            });
        });
    </script>


</body>

</html>