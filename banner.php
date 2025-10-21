<?php
session_start();
require_once "connection.php";
// Set the timezone to GMT+7
/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/

date_default_timezone_set('Asia/Bangkok');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_btn'])) {

    $uploadDir = 'fileupload/';
    $uploadedFileTmp = $_FILES['uploaded_picture']['tmp_name'];
    $originalFileName = $_FILES['uploaded_picture']['name']; // Get the original filename
    // Get the file extension
    $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);
    $currentDateTime = date('dmY-His'); // Format: ddmmyy-hhmmss
    $newFileName = $currentDateTime . '_' . $originalFileName; // Combine date-time and original filename
    if (move_uploaded_file($uploadedFileTmp, $uploadDir . $newFileName)) {
        $query = "INSERT INTO uploadfile (fileupload) VALUES ('$newFileName')";
        if ($conn->query($query) === TRUE) {
            $_SESSION['success_message'] = "เพิ่มสำเร็จ";
        } else {
            echo "Error uploading picture: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = "เพิ่มไม่สำเร็จ";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Banner</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
 <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
</head>

<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <?php include ('menuli.php') ?>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid mt-2">
                    <div class="col-xl-4 col-md-6 mb-4 ">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div
                                            class="text-xs font-weight-bold text-success text-uppercase mb-1 text-center">
                                            <h2 style="font-weight: bold;">แก้ใขBanner</h2>
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <form action="delete_selected.php" method="POST">
                                                        <?php if (isset($_SESSION['success_message']) || isset($_SESSION['error_message'])): ?>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function () {
                                                                    <?php if (isset($_SESSION['success_message'])): ?>
                                                                        Swal.fire({
                                                                            title: 'Success!',
                                                                            text: '<?php echo $_SESSION['success_message']; ?>',
                                                                            icon: 'success',
                                                                            showConfirmButton: false,
                                                                            timer: 1500 // 3 seconds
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
                                                                            timer: 1500 // 3 seconds
                                                                        }).then(() => {
                                                                            <?php unset($_SESSION['error_message']); ?>
                                                                        });
                                                                    <?php endif; ?>
                                                                });
                                                            </script>
                                                        <?php endif; ?>
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Picture</th>
                                                                    <th>Select</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                require_once "connection.php";

                                                                $query = "SELECT * FROM uploadfile";
                                                                $result = $conn->query($query);

                                                                while ($row = $result->fetch_assoc()) {
                                                                    echo '<tr>';
                                                                    echo '<td><img src="fileupload/' . $row['fileupload'] . '?' . time() . '" class="img-thumbnail"></td>';
                                                                    echo '<td><input type="checkbox" name="selected_files[]" value="' . $row['fileupload'] . '"></td>';
                                                                    echo '</tr>';
                                                                }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                        <button type="submit" class="btn btn-danger m-2"
                                                            onclick="return confirmDelete()">ลบรูปที่เลือก</button>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <form action="banner.php" method="POST"
                                                        enctype="multipart/form-data">
                                                        <?php if (isset($_SESSION['success_message']) || isset($_SESSION['error_message'])): ?>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function () {
                                                                    <?php if (isset($_SESSION['success_message'])): ?>
                                                                        Swal.fire({
                                                                            title: 'Success!',
                                                                            text: '<?php echo $_SESSION['success_message']; ?>',
                                                                            icon: 'success',
                                                                            showConfirmButton: false,
                                                                            timer: 1500 // 3 seconds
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
                                                                            timer: 1500 // 3 seconds
                                                                        }).then(() => {
                                                                            <?php unset($_SESSION['error_message']); ?>
                                                                        });
                                                                    <?php endif; ?>
                                                                });
                                                            </script>
                                                        <?php endif; ?>
                                                        <input type="file" name="uploaded_picture" accept="image/*"
                                                            class="m-2">
                                                        <button type="submit" name="upload_btn"
                                                            class="btn btn-primary m-2">อัพโหลดรูป</button>
                                                    </form>
                                                </div>
                                            </div>
                                            <script>
                                                function confirmDelete() {
                                                    var selectedCheckboxes = document.querySelectorAll('input[name="selected_files[]"]:checked');
                                                    if (selectedCheckboxes.length === 0) {
                                                        alert("กรุณาเลือกรูปก่อนลบ");
                                                        return false;
                                                    }
                                                    return confirm("แน่ใจใช่ไหมว่าจะลบ?");
                                                }   
                                            </script>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2020</span>
                    </div>
                </div>
            </footer>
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
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="js/demo/datatables-demo.js"></script>
</body>

</html>