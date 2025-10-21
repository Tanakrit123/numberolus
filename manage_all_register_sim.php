<?php
session_start();
require_once "connection.php";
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

$user_id = $_SESSION['userid'];
$sql = "SELECT * FROM citizen_info where status = 2";
$result = $conn->query($sql);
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
    <title>manage register sim</title>
    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
</head>

<body id="page-top">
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

    <?php include ('menuli.php') ?>
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="container-fluid mt-4">
                            <h2 class="mt-5">ข้อมูลที่ลงทะเบียนที่อนุมัติ</h2>
                            <div class="mb-3">
                                <input type="text" id="searchBox" class="form-control" placeholder="ค้นหาด้วยชื่อ, รหัส"
                                    name="searchText">
                            </div>
                            <div id="noResults" class="alert alert-warning" style="display: none;">
                                ไม่พบรายการ
                            </div>
                            <table class="table text-center">
                                <thead>
                                    <tr>
                                        <th>ชื่อ</th>
                                        <th>นามสกุล</th>
                                        <th>ดูเพิ่มเติม</th>
                                        <th>แก้ไขข้อมูล</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($result as $row): ?>
                                        <tr class="register-row">

                                            <td>
                                                <?php echo $row['first_name']; ?>
                                            </td>
                                            <td>
                                                <?php echo $row['last_name']; ?>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                    data-bs-target="#detailModal<?php echo $row['id']; ?>">
                                                    ดูเพิ่มเติม
                                                </button>
                                            </td>

                                            <td>
                                                <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#editModal<?php echo $row['id']; ?>">
                                                    แก้ไข
                                                </button>
                                            </td>
                                        </tr>
                                        <script
                                            src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
                                        <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1"
                                            aria-labelledby="editModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="editModalLabel">แก้ไขข้อมูล</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <!-- ส่วนของฟอร์มแก้ไข -->
                                                        <form action="edit_process.php" method="post">

                                                            <input type="hidden" name="id"
                                                                value="<?php echo $row['id']; ?>">
                                                            <div class="mb-3">
                                                                <label for="editFirstName" class="form-label">ชื่อ:</label>
                                                                <input type="text" class="form-control" name="editFirstName"
                                                                    id="editFirstName"
                                                                    value="<?php echo $row['first_name']; ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="editLastName"
                                                                    class="form-label">นามสกุล:</label>
                                                                <input type="text" class="form-control" name="editLastName"
                                                                    id="editLastName"
                                                                    value="<?php echo $row['last_name']; ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="editCitizenId"
                                                                    class="form-label">เลขบัตรประชาชน:</label>
                                                                <input type="number" class="form-control"
                                                                    name="editCitizenId" id="editCitizenId"
                                                                    value="<?php echo $row['citizen_id']; ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="c_register"
                                                                    class="form-label">จำนวนที่สามารถลงทะเบียนได้:</label>
                                                                <input type="number" min="0" max="5" class="form-control"
                                                                    name="c_register" id="c_register"
                                                                    value="<?php echo $row['c_register']; ?>" required>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary">บันทึก</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal fade" id="detailModal<?php echo $row['id']; ?>" tabindex="-1"
                                            aria-labelledby="detailModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header ">
                                                        <h5 class="modal-title " id="detailModalLabel">ข้อมูลเพิ่มเติม</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><strong>รหัสผู้ใช้:</strong>
                                                            <?php echo $row['user_id']; ?>
                                                        </p>
                                                        <p><strong>ชื่อ:</strong>
                                                            <?php echo $row['first_name']; ?>
                                                        </p>
                                                        <p><strong>นามสกุล:</strong>
                                                            <?php echo $row['last_name']; ?>
                                                        </p>
                                                        <p><strong>เลขบัตรประชาชน:</strong>
                                                            <?php echo $row['citizen_id']; ?>
                                                        </p>
                                                        <p><strong>สถานะ:</strong>
                                                            <?php echo getStatusText($row['status']); ?>
                                                        </p>
                                                        <p><strong>คงเหลือในการลงทะเบียน:</strong>
                                                            <?php echo $row['c_register']; ?>
                                                        </p>
                                                        <div class="text-center">
                                                            <img src="<?php echo $row['image_path']; ?>" alt="รูปภาพ"
                                                                style="max-width: 40%;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#searchBox").keyup(function () {
                var searchText = $(this).val().toLowerCase();
                $(".register-row").each(function () {
                    var rowData = $(this).text().toLowerCase();
                    if (rowData.includes(searchText)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });

                if ($(".register-row:visible").length === 0) {
                    $("#noResults").show();
                } else {
                    $("#noResults").hide();
                }
            });
        });
    </script>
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