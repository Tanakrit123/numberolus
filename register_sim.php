<?php
session_start();
require_once "connection.php";
// ตรวจสอบว่ามีการส่งข้อมูลมาหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (ctype_digit($_POST["citizenId"]) && strlen($_POST["citizenId"]) === 13) {
        $firstName = $_POST["firstName"];
        $lastName = $_POST["lastName"];
        $citizenId = $_POST["citizenId"];

        // ตรวจสอบว่ามีการอัปโหลดไฟล์ภาพมาหรือไม่
        if (isset($_FILES["formFile"])) {
            $target_dir = "citizen/";
            $currentDateTime = date('YmdHis');
            $fileExtension = strtolower(pathinfo($_FILES["formFile"]["name"], PATHINFO_EXTENSION));
            $newFileName = $currentDateTime . "_" . $_SESSION["userid"] . "_" . $lastName . "." . $fileExtension;
            $target_file = $target_dir . $newFileName;
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // เช็คว่าไฟล์เป็นไฟล์ภาพหรือไม่
            $check = getimagesize($_FILES["formFile"]["tmp_name"]);
            if ($check !== false) {
                $uploadOk = 1;
            } else {
                $uploadOk = 0;
            }
            if (file_exists($target_file)) {
                $uploadOk = 0;
            }
            if ($_FILES["formFile"]["size"] > 500000) {
                $uploadOk = 0;
            }

            // อัปโหลดไฟล์
            if ($uploadOk == 0) {
                $_SESSION['error_message'] = "Sorry, your file was not uploaded.";

            } else {
                if (move_uploaded_file($_FILES["formFile"]["tmp_name"], $target_file)) {
                    $sql = "INSERT INTO citizen_info (user_id, first_name, last_name, citizen_id, image_path)
                    VALUES ('" . $_SESSION['userid'] . "', '$firstName', '$lastName', '$citizenId', '$target_file')";
                    if ($conn->query($sql) === TRUE) {
                        $_SESSION['success_message'] = "New record created successfully";

                    } else {
                        $_SESSION['error_message'] = "Error: " . $sql . "<br>" . $conn->error;

                    }
                } else {
                    $_SESSION['error_message'] = "Sorry, there was an error uploading your file.";

                }
            }
        }
    } else {
        $_SESSION['error_message'] = "ใส่ข้อมูลให้ถูกต้อง";
    }

}
function getStatusText($status)
{
    switch ($status) {
        case 1:
            return "รอการตรวจสอบ";
        case 2:
            return "อนุมัติสำเร็จ";
        case 3:
            return "ไม่อนุมัติ";
        default:
            return "ไม่ทราบสถานะ";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Register SIM</title>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#formFile').change(function () {
                var input = this;
                var url = $(this).val();
                var ext = url.substring(url.lastIndexOf('.') + 1).toLowerCase();
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function (e) {
                        $('#imgPreview').attr('src', e.target.result);
                        $('#imgPreview').removeClass('d-none'); // Show the image preview
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            });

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

<body>
    <?php
    if (!isset($_SESSION['userid'])) {
        include ('navmenu.php');

    } else {
        require_once ('newnav.php');
    }
    ?>
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
      <div class="container w-75 rounded py-2" style="background-image: url(BG.png);background-size: cover;
        background-position: center;">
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
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
            <div class="text-center">
                <h2 class="mt-5">กรอกข้อมูล</h2>
            </div>

            <div class="mb-3">
                <label for="firstName" class="form-label">ชื่อ:</label>
                <input type="text" class="form-control shadow" name="firstName" id="firstName" placeholder="กรอกชื่อ"
                    required>
            </div>
            <div class="mb-3">
                <label for="lastName" class="form-label">นามสกุล:</label>
                <input type="text" class="form-control shadow" name="lastName" id="lastName" placeholder="กรอกนามสกุล"
                    required>
            </div>

            <div class="mb-3">
                <label for="citizenId" class="form-label">เลขบัตรประชาชน</label>
                <input type="text" class="form-control shadow" name="citizenId" id="citizenId"
                    placeholder="กรอกเลขบัตรประชาชน" maxlength="13" required
                    oninput="this.value = this.value.replace(/[^0-9]/g, '');">
            </div>

            <div class="mb-3">
                <label for="formFile" class="form-label">รูปบัตรประชาชน</label>
                <input class="form-control shadow" type="file" name="formFile" id="formFile" accept="image/*" required>
            </div>
            <div class="mb-3 text-center">
                <img id="imgPreview" src="#" alt="Image Preview" style="max-width: 300px; max-height: 300px;"
                    class="d-none">
            </div>
            <a href="index.php" class="btn btn-danger">ย้อนกลับ</a>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</body>

</html>