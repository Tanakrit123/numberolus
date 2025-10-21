<?php
session_start();
require_once "connection.php";

// Check if the user is logged in
if (!isset($_SESSION['userid'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['userid'];

// Fetch employee data with job position from the jobposition table
// Fetch employee data with job position and additional information from the jobposition table
$employeesQuery = "SELECT e.firstname, e.lastname, jp.position, e.birthdate, e.gender, e.house_no, e.village, e.subdistrict, e.district, e.province, e.postcode
                  FROM employee e
                  INNER JOIN jobposition jp ON e.Job_id = jp.id
                  WHERE e.id = '$user_id'";

$employeesResult = mysqli_query($conn, $employeesQuery);

// Check if there are any employees
if (mysqli_num_rows($employeesResult) > 0) {
    // Fetch employee data as an associative array
    $employees = mysqli_fetch_assoc($employeesResult);
} else {
    $employees = []; // No employee found
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Profile</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="unnamed.png">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include('menuli.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <header>
                    <!-- Your header content goes here -->
                </header>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Employee Profile</h1>

                    <div class="row">
                        <div class="col-lg-6">

                            <div class="card shadow mb-4">
                                <!-- Card Header - Accordion -->
                                <a href="#collapseCardExample" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapseCardExample">
                                    <h6 class="m-0 font-weight-bold text-primary">Employee Information</h6>
                                </a>
                                <!-- Card Content - Collapse -->
                                <div class="collapse show" id="collapseCardExample">
                                    <div class="card-body">
                                        <?php if (!empty($employees)): ?>
                                            <p><strong>ชื่อ-นามสกุล: </strong> <?php echo $employees['firstname'] . ' ' . $employees['lastname']; ?></p>
                                            <p><strong>ตำแหน่งงาน: </strong> <?php echo $employees['position']; ?></p>
                                            <button type="button" class="btn btn-primary" id="showAddressBtn">Show more</button>
                                            <div id="addressInfo" style="display: none;">
                                                <p><strong>วันเกิด: </strong> <?php echo $employees['birthdate']; ?></p>
                                                <p><strong>เพศ: </strong> <?php echo ($employees['gender'] == 'M') ? 'ชาย' : 'หญิง'; ?></p>

                                                <p><strong>บ้านเลขที่: </strong> <?php echo $employees['house_no']; ?></p>
                                                <p><strong>หมู่บ้าน: </strong> <?php echo $employees['village']; ?></p>
                                                <p><strong>ตำบล/แขวง: </strong> <?php echo $employees['subdistrict']; ?></p>
                                                <p><strong>อำเภอ/เขต: </strong> <?php echo $employees['district']; ?></p>
                                                <p><strong>จังหวัด: </strong> <?php echo $employees['province']; ?></p>
                                                <p><strong>รหัสไปรษณีย์: </strong> <?php echo $employees['postcode']; ?></p>
                                            </div>
                                        <?php else: ?>
                                            <p>No employee data available.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <!-- Your footer content goes here -->
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <script>
        $(document).ready(function() {
            $("#showAddressBtn").click(function() {
                $("#addressInfo").toggle();
            });
        });
    </script>

</body>

</html>
