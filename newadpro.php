<?php
session_start();
require_once "connection.php";
require_once "calculate.php";
$providerOptionsQuery = "SELECT * FROM providers";
$providerOptionsResult = mysqli_query($conn, $providerOptionsQuery);
$providerOptions = mysqli_fetch_all($providerOptionsResult, MYSQLI_ASSOC);

$lotQuery = "SELECT lots, total_items, IFNULL(product_c, 0) AS product_c
FROM lot 
INNER JOIN ( SELECT lot_id, SUM(amount) AS total_items 
            FROM lot_item GROUP BY lot_id ) AS item_count 
            ON lot.lots = item_count.lot_id 
LEFT JOIN ( SELECT lot_id ,COUNT(product.lot_id) AS product_c 
           FROM product 
           GROUP BY lot_id ) AS product_count ON lot.lots = product_count.lot_id 
GROUP BY lot.lots 
HAVING product_c != total_items OR product_c IS NULL; ";
$lotResult = mysqli_query($conn, $lotQuery);
$lotOptions = mysqli_fetch_all($lotResult, MYSQLI_ASSOC);
if (isset ($_POST['submit'])) {
    $provider = $_POST['Provider'];
    $package_id = $_POST['Package']; // Capture the selected package ID
    $price_option = $_POST['price_option'];
    $cost = $_POST['cost'];
    $lot = $_POST['lot'];
    foreach ($_POST['phonenumber'] as $phonenumber) {
        if (!empty ($phonenumber)) {
            $phonenumber2 = substr($phonenumber, 3);
            $packageIdQuery = "SELECT pid FROM package WHERE pid = '$package_id'";
            $packageIdResult = mysqli_query($conn, $packageIdQuery);
            $packageIdRow = mysqli_fetch_assoc($packageIdResult);
            if ($price_option === 'auto') {
                $calculationResult = calculateAverageScoreAndPrice($phonenumber, $conn);
                $price = $calculationResult['price'];
            } else {
                $price = $_POST['price'];
            }

            $calculationResult = calculateAverageScoreAndPrice($phonenumber, $conn);
            $averageScore = $calculationResult['averageScore'];

            // Check if the phone number already exists
            $checkPhoneNumberQuery = "SELECT phonenumber FROM product WHERE phonenumber = '$phonenumber'";
            $checkPhoneNumberResult = mysqli_query($conn, $checkPhoneNumberQuery);

            if (mysqli_num_rows($checkPhoneNumberResult) > 0) {
                // Phone number already exists, set an error message in PHP
                $_SESSION['error_message'] = "เบอร์ที่ต้องการเพิ่มมีอยู่ในฐานข้อมูลอยู่แล้ว!!!";
            } else {
                // Phone number does not exist, proceed with insertion
                $insertQuery = "INSERT INTO product (phonenumber, provider_id, pacid, Price, avg_score, cost, lot_id)
                                                VALUES ('$phonenumber', '$provider', '$package_id', '$price', '$averageScore', '$cost','$lot')";
                $_SESSION['success_message'] = "เพิ่มสำเร็จ";


                if (mysqli_query($conn, $insertQuery)) {
                    $lastProductId = mysqli_insert_id($conn);

                    // Insert into 'auspicious_value' table
                    $pairNumbersQuery = "SELECT Pair FROM numbermeanings";
                    $pairNumbersResult = mysqli_query($conn, $pairNumbersQuery);

                    $foundPairs = array();

                    if ($pairNumbersResult) {
                        while ($row = mysqli_fetch_assoc($pairNumbersResult)) {
                            $numberMeaning = $row['Pair']; // ตัวแปรนี้อาจจะเป็นเลขเดี่ยว, เลขคู่, หรือเลข 3 ตัวติดกัน
                            $pos = 0;
                            while (($pos = strpos($phonenumber2, $numberMeaning, $pos)) !== false) {
                                $foundPairs[] = $numberMeaning;
                                $pos += strlen($numberMeaning); // ใช้ strlen แทน 1 เพื่อให้สามารถข้ามไปยังตำแหน่งถัดไปอย่างถูกต้อง
                            }
                        }
                        foreach ($foundPairs as $number) {
                            $number = mysqli_real_escape_string($conn, $number); // Sanitize input to prevent SQL injection
                            $insertAuspiciousQuery = "INSERT INTO auspicious_value (id_product, number) 
                                                                    VALUES ('$lastProductId', '$number')";
                            $insertAuspiciousResult = mysqli_query($conn, $insertAuspiciousQuery);

                            if (!$insertAuspiciousResult) {
                                echo "Error inserting data into auspicious_value table: " . mysqli_error($conn);
                                exit;
                            }
                        }
                    } else {
                        echo "เกิดข้อผิดพลาดในการดึงข้อมูลจากตาราง 'numbermeanings': " . mysqli_error($conn);
                    }

                    // Insert into 'product_birth_info' table
                    $birthInfoQuery = "SELECT * FROM birth_info
                                            WHERE lucky_number REGEXP CONCAT('[', SUBSTRING('$phonenumber', 4, 10), ']')
                                            AND unlucky_number NOT REGEXP CONCAT('[', SUBSTRING('$phonenumber', 8, 3), ']')";

                    $birthInfoResult = mysqli_query($conn, $birthInfoQuery);

                    if ($birthInfoResult && mysqli_num_rows($birthInfoResult) > 0) {
                        while ($row = mysqli_fetch_assoc($birthInfoResult)) {
                            $day = $row['day'];
                            $insertProductBirthInfoQuery = "INSERT INTO product_birth_info (product_id, day)
                                                                VALUES ('$lastProductId', '$day')";
                            $insertProductBirthInfoResult = mysqli_query($conn, $insertProductBirthInfoQuery);

                            if (!$insertProductBirthInfoResult) {
                                echo "Error inserting data into product_birth_info table: " . mysqli_error($conn);
                                exit;
                            }
                        }
                    } else {
                        echo "Error retrieving birth info data: " . mysqli_error($conn);
                        exit;
                    }
                } else {
                    // An error occurred during insertion, set an error message in PHP
                    $error_message = "An error occurred while adding the product. Please try again later.";
                }
            }
        }
    }
}
$lotResult = mysqli_query($conn, $lotQuery);
$lotOptions = mysqli_fetch_all($lotResult, MYSQLI_ASSOC);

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
    <title>Product&Users Management</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
	<link href="css/sb-admin-2.min.css" rel="stylesheet">
 <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   

</head>

<body id="page-top">
    <?php include ('menuli.php') ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">User and Product</h1>
                    <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                            class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                </div>
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4" style="min-width: 40%; max-width: 50%;">
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                            <div class="form-group">
                                <?php if (isset ($_SESSION['success_message']) || isset ($_SESSION['error_message'])): ?>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function () {
                                            <?php if (isset ($_SESSION['success_message'])): ?>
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

                                            <?php if (isset ($_SESSION['error_message'])): ?>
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
                                <script>
                                    window.setTimeout(function () {
                                        document.querySelectorAll('.error_message, .success_message').forEach(function (message) {
                                            message.style.display = 'none';
                                        });
                                    }, 3000);
                                </script>
                                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                                    <div class="form-group">
                                        <label for="lot">LOT</label>
                                        <select class="custom-select custom-select-sm form-control form-control-sm"
                                            id="lot" name="lot" required>
                                            <?php foreach ($lotOptions as $lotOption): ?>
                                                <option value="<?php echo $lotOption['lots']; ?>">
                                                    <?php echo $lotOption['lots']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div id="provider_name"></div>
                                    <div class="form-group">
                                        <label for="Provider">ผู้ให้บริการ</label>
                                        <select class="custom-select custom-select-sm form-control form-control-sm"
                                            id="Provider" name="Provider" required>
                                            <?php /*foreach ($providerOptions as $providerOption): ?>
<option value="<?php echo $providerOption['id']; ?>">
<?php echo $providerOption['option_value']; ?>
</option>
<?php endforeach;*/ ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="Package">แพ็กเกจ</label>
                                        <select class="custom-select custom-select-sm form-control form-control-sm"
                                            id="Package" name="Package">
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="cost">ต้นทุน</label>
                                        <input id="cost" type="text" class="form-control bg-light border-0 small"
                                            name="cost" placeholder="กรอกต้นทุน">
                                    </div>
                                    <div class="form-group">
                                        <label>ราคา</label><br>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="price_option"
                                                id="auto_price" value="auto" checked>
                                            <label class="form-check-label"
                                                for="auto_price">สร้างราคาโดยอัตโนมัติ</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="price_option"
                                                id="manual_price" value="manual">
                                            <label class="form-check-label" for="manual_price">กรอกราคาเอง</label>
                                        </div>
                                    </div>
                                    <div class="form-group" id="price_auto">
                                        <input type="hidden" name="auto_calculated_price" value="<?php echo $price; ?>">
                                    </div>
                                    <div class="form-group" id="price_manual" style="display: none;">
                                        <label for="price">ราคา</label>
                                        <input type="text" class="form-control bg-light border-0 small" name="price"
                                            placeholder="ราคา">
                                    </div>
                                    <button class="btn btn-success mt-2" type="submit" name="submit"
                                        id="submit_button_id">ยืนยัน</button>
                                    <div class="card text-left">
                                        <div id="additional_phone_numbers"></div>
                                    </div>
                                </form>
                                <div>
                                    <?php
                                    if (isset ($error_message)) {
                                        echo '<div style="padding: 10px; border-radius: 10px; background-color:bisque; width: fit-content; color: red;">' . $error_message . '</div>';
                                    }
                                    ?>
                                </div>
                                <script>
                                    const autoPriceRadio = document.getElementById("auto_price");
                                    const manualPriceRadio = document.getElementById("manual_price");
                                    const priceAutoDiv = document.getElementById("price_auto");
                                    const priceManualDiv = document.getElementById("price_manual");
                                    autoPriceRadio.addEventListener("change", function () {
                                        priceAutoDiv.style.display = "block";
                                        priceManualDiv.style.display = "none";
                                    });
                                    manualPriceRadio.addEventListener("change", function () {
                                        priceAutoDiv.style.display = "none";
                                        priceManualDiv.style.display = "block";
                                    });
                                </script>
                            </div>
                    </div>
                </div>
            </div>
        </div>
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>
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
        <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
        <script src="js/sb-admin-2.min.js"></script>
        <script>
            $(document).ready(function () {
                // ส่ง request เมื่อหน้าเว็บโหลดเสร็จสมบูรณ์
                $.ajax({
                    url: 'get_lot.php',
                    type: 'POST',
                    data: { lotid: $('#lot').val() },
                    success: function (response) {
                        // การดำเนินการหลังจากที่ได้รับข้อมูลจากเซิร์ฟเวอร์
                        $('#Provider').html(response);
                        // เรียก get_packages หลังจากที่ได้รับข้อมูลจาก get_lot
                        loadInitialPackage();
                        // เรียก get_cost หลังจากที่ได้รับข้อมูลจาก get_lot
                        loadCost();
                        addPhoneNumberInput();
                        get_lot_count();
                    },
                    error: function (xhr, status, error) {
                        console.error('เกิดข้อผิดพลาดในการส่ง request: ', error);
                    }
                });
                $('#lot').on('change', function () {
                    // ส่ง request เมื่อค่าใน dropdown 'lot' เปลี่ยนแปลง
                    $.ajax({
                        url: 'get_lot.php',
                        type: 'POST',
                        data: { lotid: $(this).val() },
                        success: function (response) {
                            // การดำเนินการหลังจากที่ได้รับข้อมูลจากเซิร์ฟเวอร์
                            $('#Provider').html(response);
                            // เรียก get_packages หลังจากที่ได้รับข้อมูลจาก get_lot
                            loadInitialPackage();
                            // เรียก get_cost หลังจากที่ได้รับข้อมูลจาก get_lot
                            loadCost();
                            addPhoneNumberInput();
                            get_lot_count();
                        },
                        error: function (xhr, status, error) {
                            console.error('เกิดข้อผิดพลาดในการส่ง request: ', error);
                        }
                    });
                });
                // จัดการการเปลี่ยนแปลง provider
                $('#Provider').change(function () {
                    loadInitialPackage();
                    loadCost();
                    addPhoneNumberInput()
                    get_lot_count();
                });
            });
            function addPhoneNumberInput() {
                var lot = $("#lot").val();
                var provider = $("#Provider").val();
                $.ajax({
                    url: "get_available_amount.php",
                    type: "GET",
                    data: { lot: lot, provider: provider },
                    success: function (response) {
                        var availableAmount = parseInt(response);
                        if (isNaN(availableAmount)) {
                            alert("Error: Failed to retrieve available amount.");
                            return;
                        }
                        console.log("Available amount for provider " + provider + " on lot " + lot + ": " + availableAmount);
                        var additionalPhoneNumbersDiv = $("#additional_phone_numbers");
                        additionalPhoneNumbersDiv.html("");
                        if (availableAmount === 0) {
                            var messageDiv = $("<div>").text("This provider for this lot is full.");
                            additionalPhoneNumbersDiv.append(messageDiv);
                            return;
                        }

                        for (var i = 0; i < availableAmount; i++) {
                            var inputContainer = $("<div>").addClass("input-group mb-3");
                            var numberLabel = $("<span>").addClass("input-group-text").text(i + 1);
                            inputContainer.append(numberLabel);
                            var input = $("<input>")
                                .attr({
                                    type: "text",
                                    class: "form-control bg-light border-0 small",
                                    name: "phonenumber[]",
                                    placeholder: "กรอกเบอร์โทร",
                                    required: false
                                })
                                .on('input', function () {
                                    var phoneNumber = $(this).val().replace(/\D/g, '');
                                    $(this).val(phoneNumber);
                                    if (phoneNumber.length !== 10) {
                                        $('#submit_button_id').prop('disabled', true);
                                    } else {
                                        $('#submit_button_id').prop('disabled', false);
                                    }
                                });

                            inputContainer.append(input);
                            additionalPhoneNumbersDiv.append(inputContainer);
                        }
                    },
                    error: function () {
                        alert("Error: Failed to retrieve available amount.");
                    }
                });
            }
            function get_lot_count() {
                $.ajax({
                    url: 'get_lot_count.php',
                    type: 'POST',
                    data: { lotid: $("#lot").val() },
                    success: function (response) {
                        $('#provider_name').html(response);
                        loadCost();
                        addPhoneNumberInput()

                    },
                    error: function (xhr, status, error) {
                        console.error('Error: ' + error);
                    }
                });
            }

            // ได้รับค่า provider id ที่ถูกเลือกเริ่มต้น
            var providerId = $('#Provider').val();

            function loadInitialPackage() {
                // ต้องไปดึงค่า providerId ภายในฟังก์ชัน
                var providerId = $('#Provider').val();

                // ได้รับค่า provider id ที่ถูกเลือกเริ่มต้น
                if (providerId) {
                    $.ajax({
                        url: 'get_packages.php',
                        type: 'POST',
                        data: { providerId: providerId },
                        success: function (data) {
                            $('#Package').html(data);
                        },
                        error: function (error) {
                            console.error('Error loading packages:', error);
                        }
                    });
                }
            }
            function loadCost() {
                var lotId = $('#lot').val();
                var providerId = $('#Provider').val();
                $.ajax({
                    type: 'POST',
                    url: 'get_cost.php',
                    data: {
                        lotId: lotId,
                        providerId: providerId
                    },
                    success: function (data) {
                        $('#cost').val(data);
                    }
                });
            }
        </script>
</body>

</html>