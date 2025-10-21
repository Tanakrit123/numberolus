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
$sql = "SELECT * FROM citizen_info where status = 1";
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
                            <h2 class="mt-5">ข้อมูลที่ลงทะเบียนที่ยังไม่ได้อนุมัติ</h2>
                            <div class="mb-3">
                                <input type="text" id="searchBox" class="form-control" placeholder="ค้นหาด้วยชื่อ, รหัส"
                                    name="searchText">
                            </div>
                            <div id="noResults" class="alert alert-warning" style="display: none;">
                                ไม่พบรายการ
                            </div>
                            <table class="table ">
                                <thead>
                                    <tr>
                                        <th>ชื่อ</th>
                                        <th>นามสกุล</th>
                                        <th>ดูเพิ่มเติม</th>
                                        <th>ลบข้อมูล</th>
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
                                                <?php
                                                $current_file = basename($_SERVER['PHP_SELF']);
                                                ?>
                                                <a href="delete_data_sim.php?id=<?php echo $row['id']; ?>&filename=<?php echo $current_file; ?>"
                                                    class="btn btn-danger"
                                                    onclick="return confirm('คุณต้องการลบใช่ไหม?')">ลบ</a>

                                            </td>
                                        </tr>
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
                                                        <!-- Additional Information Here -->
                                                        <p><strong>รหัสผู้ใช้:</strong>
                                                            <?php echo $row['user_id']; ?>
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
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-primary"
                                                            onclick="updateStatus(<?php echo $row['id']; ?>,2)">
                                                            อนุมัติ
                                                        </button>
                                                        <button type="button" class="btn btn-danger"
                                                            onclick="updateStatus(<?php echo $row['id']; ?>,3)">
                                                            ไม่อนุมัติ
                                                        </button>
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
        function updateStatus(Id, status) {
            $.ajax({
                url: 'update_status.php',
                type: 'post',
                data: {
                    id: Id,
                    status: status
                },
                success: function (response) {
                    if (response === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'อัปเดตสถานะสำเร็จ',
                            showConfirmButton: false,
                            timer: 1500
                        }).then((result) => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'มีข้อผิดพลาดเกิดขึ้น',
                            text: 'ไม่สามารถอัปเดตสถานะได้'
                        });
                    }
                }
            });
        }
    </script>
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