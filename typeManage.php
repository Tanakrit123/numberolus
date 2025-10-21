<?php
session_start();
include 'connection.php';
if (isset($_POST['addtypes'])) {
    if (!empty($_POST['types_name'])) {
        $types_name = $_POST['types_name'];
        $addSql = "INSERT INTO types (types_name) VALUES ('$types_name')";
        if ($conn->query($addSql) === true) {
            $_SESSION['success_message'] = "เพิ่มหมวดหมู่เรียบร้อยแล้ว";
        } else {
            $_SESSION['error_message'] = "Error adding types: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = "กรุณาใส่ให้ครบทุกช่อง";
    }
}
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $deleteId = $_GET['id'];
    $checkdelete = "SELECT * from auspicious_value where number in (select Pair from numbermeanings where type_id = $deleteId)";
    $result = $conn->query($checkdelete);
    $checkdelete2 = "SELECT * from numbermeanings where type_id = $deleteId";
    $result2 = $conn->query($checkdelete2);
    if (($result->num_rows > 0) || ($result2->num_rows > 0)) {
        $_SESSION['error_message'] = "ไม่สามารถลบ";
    } else {
        $deleteSql = "DELETE FROM types WHERE id = $deleteId";
        if ($conn->query($deleteSql) === true) {
            $_SESSION['success_message'] = "ลบประเภทเรียบร้อยแล้ว";
        } else {
            $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการลบประเภท: " . $conn->error;
        }
    }
}
if (isset($_POST['update_types'])) {
    $id = $_POST['edit_id'];
    if (!empty($_POST['types_name'])) {
        $types_name = $_POST['types_name'];
        $updateSql = "UPDATE types SET types_name = '$types_name' WHERE id = $id";
        if ($conn->query($updateSql) === true) {
            $_SESSION['success_message'] = "Type updated successfully.";
            header("location: typeManage.php");
            exit;
        } else {
            $_SESSION['error_message'] = "Error updating type: " . $conn->error;
            header("location: typeManage.php");
            exit;
        }
    } else {
        $_SESSION['error_message'] = "ใส่ให้ครบทุกช่อง";
    }
}
$listSql = "SELECT * FROM types";
$listResult = $conn->query($listSql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Types Management</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>

</head>

<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon rotate-n-15">

                </div>
            </a>
            <hr class="sidebar-divider my-0">
            <?php include ('menuli.php'); ?>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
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
            <div id="content">
                <div class="container-fluid">
                    <h1 class="mt-5">Types Management</h1>
                    <div class="mb-3">
                        <input type="text" id="search" class="form-control" style="width: 500px;"
                            placeholder="Search Transport Provider">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <h2>Add Type</h2>
                            <form method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="types_name">Types Name:</label>
                                    <input type="text" class="form-control" id="types_name" name="types_name" required>
                                    <!-- Add 'required' attribute to make the field mandatory -->
                                </div>
                                <button type="submit" class="btn btn-primary" name="addtypes">Add Types</button>
                            </form>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h2>Types</h2>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Type Name</th>
                                        <th>Delete</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($listResult->num_rows > 0) {
                                        while ($row = $listResult->fetch_assoc()) {
                                            echo "<tr>
                <td>" . $row['id'] . "</td>
                <td>" . $row['types_name'] . "</td>
                <td>
                    <a href='?action=delete&id=" . $row['id'] . "' class='btn btn-danger'>Delete</a>  
                </td>
                <td>
                <a href='#' class='editPaymentMethod btn btn-info' data-id='" . $row['id'] . "' data-type='" . $row['types_name'] . "' data-toggle='modal' data-target='#editPaymentMethodModal'>Edit</a>

                </td>
            </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='3'>No types found.</td></tr>";
                                    }
                                    ?>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editPaymentMethodModal" tabindex="-1" role="dialog"
        aria-labelledby="editPaymentMethodModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPaymentMethodModalLabel">Edit
                        Type Method</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editPaymentMethodForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                        <div class="form-group">
                            <label for="edited_paymethod">Type Method:</label>
                            <input type="text" class="form-control" id="edited_paymethod" name="types_name" required>
                            <!-- แก้ชื่อฟิลด์เป็น types_name -->
                        </div>
                        <input type="hidden" name="edit_id" id="edit_id">
                        <input type="hidden" name="update_types" value="1">

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveEditedPaymentMethod">Save</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            $('.editPaymentMethod').click(function () {
                var id = $(this).data('id');
                var type = $(this).data('type'); // แก้ไขจาก paymethod เป็น type
                $('#edited_paymethod').val(type); // แก้ไขจาก paymethod เป็น type
                $('#edit_id').val(id);
            });
            $('#saveEditedPaymentMethod').click(function () {
                $('#editPaymentMethodForm').submit();
            });
        });
    </script>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <script>
        document.getElementById("search").addEventListener("input", function () {
            var searchText = this.value.toLowerCase();
            var rows = document.getElementsByTagName("tbody")[0].getElementsByTagName("tr");
            for (var i = 0; i < rows.length; i++) {
                var rowData = rows[i].textContent.toLowerCase();
                rows[i].style.display = rowData.includes(searchText) ? "" : "none";
            }
        });
    </script>
    <script>
        setTimeout(function () {
            var alert = document.querySelector('.alert');
            if (alert) {
                alert.style.display = 'none';
            }
        }, 2000);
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
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>

</html>