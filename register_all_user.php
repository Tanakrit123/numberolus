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

// ดึงข้อมูลจากฐานข้อมูล
$user_id = $_SESSION['userid'];
$sql = "SELECT * FROM citizen_info where user_id = $user_id";
$result = $conn->query($sql);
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
    <?php
    if (!isset($_SESSION['userid'])) {
        include ('navmenu.php');

    } else {
        require_once ('newnav.php');
    }
    ?>
    <div class="container  rounded py-2 shadow" style="margin-top: 12%;">
        <div class="text-center">
            <h2 class=" mt-5">ข้อมูลที่ลงทะเบียน</h2>
        </div>
        <div class="mb-3 container w-50">
            <input type="text" id="searchBox" class="form-control shadow" placeholder="ค้นหาด้วยชื่อ, รหัส"
                name="searchText">
        </div>
        <div id="noResults" class="alert alert-warning" style="display: none;">
            ไม่พบรายการ
        </div>
        <table class="table text-center">
            <thead class="table-dark">
                <tr>
                    <th scope="col">เลขบัตรประชาชน</th>
                    <th scope="col">สถานะ</th>
                    <th scope="col">คงเหลือในการลงทะเบียน</th>
                    <th scope="col">เพิ่มเติม</th>
                    <th scope="col">ลบ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($result as $row): ?>
                    <tr class="register-row">
                        <td>
                            <?php echo $row['citizen_id']; ?>
                        </td>
                        <td>
                            <?php echo getStatusText($row['status']); ?>
                        </td>
                        <td>
                            <?php echo $row['c_register']; ?>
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
                                class="btn btn-danger" onclick="return confirm('คุณต้องการลบใช่ไหม?')">ลบ</a>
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
                                        <img src="<?php echo $row['image_path']; ?>" alt="รูปภาพ" style="max-width: 40%;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </tbody>
        </table>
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

</body>

</html>