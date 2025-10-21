<?php
session_start();
require_once "connection.php";

// Fetch user data from the database and store it in separate arrays for user level 'a' and 'm'
$usersA = array();
$usersM = array();
$query = "SELECT * FROM user";
$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        if ($row['userlevel'] == 'a') {
            $usersA[] = $row;
        } elseif ($row['userlevel'] == 'm') {
            $usersM[] = $row;
        }
    }
} else {
    echo "Error fetching user data: " . mysqli_error($conn);
}

// Count total users in the database for user level 'a' and 'm'
$countQueryA = "SELECT COUNT(id) AS total_users_a FROM user WHERE userlevel = 'a'";
$countResultA = mysqli_query($conn, $countQueryA);
$totalUsersA = mysqli_fetch_assoc($countResultA)['total_users_a'];

$countQueryM = "SELECT COUNT(id) AS total_users_m FROM user WHERE userlevel = 'm'";
$countResultM = mysqli_query($conn, $countQueryM);
$totalUsersM = mysqli_fetch_assoc($countResultM)['total_users_m'];

// Pagination
$usersPerPage = 10; // Change this to the number of users you want to display per page
$totalUsers = $totalUsersA + $totalUsersM;
$totalPages = ceil($totalUsers / $usersPerPage);

$currentpage = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($currentpage - 1) * $usersPerPage;

// Fetch users for the current page
$queryPage = "SELECT * FROM user LIMIT $offset, $usersPerPage";
$resultPage = mysqli_query($conn, $queryPage);

if (!$resultPage) {
    echo "Error fetching user data for the current page: " . mysqli_error($conn);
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

    <title>SB Admin 2 - Tables</title>

    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

    <head>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="">
<meta name="author" content="">

<title>SB Admin 2 - Tables</title>

<!-- Custom fonts for this template -->
<link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<link
    href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
    rel="stylesheet">

<!-- Custom styles for this template -->
<link href="css/sb-admin-2.min.css" rel="stylesheet">

<!-- Custom styles for this page -->
<link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

</head>

<body id="page-top">

<!-- Page Wrapper -->
<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- Sidebar - Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-wrench"></i>
            </div>
            <div class="sidebar-brand-text mx-3">ADMINISTRATION</div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider my-0">

        <!-- Nav Item - Dashboard -->
          <!-- Divider -->
          <hr class="sidebar-divider my-0">

<!-- Nav Item - Dashboard -->
<?php include('menuli.php') ?>
      

    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Main Content -->
        <div id="content">

      

                <!-- Begin Page Content -->
                <!-- Earnings (Monthly) Card Example -->
                
                        
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        <h2 style="font-weight: bold;">ค้นหาผู้ใช้</h2> 
                                        <br>
                                        <h6 style="padding-right: 20px; font-weight: bold;text-align: right;">ผู้ใช้ทั้งหมด: <?php echo $totalUsersM+$totalUsersA ?></h6>
                                        <h6 style="padding-right: 20px;font-weight: bold;text-align: right;color: green;">สมาชิก: <?php echo $totalUsersM ?></h6>
                                        <h6 style="padding-right: 20px;font-weight: bold;text-align: right;color: red;">ผู้ดูแลระบบ: <?php echo $totalUsersA ?></h6>
                                    </div>
                                    <div id="noResults" class="alert alert-warning" style="display: none;">
                                    No matching users found.
                                </div>
                                    <input type="text" class="form-control" placeholder="Search for users..."
                                        aria-label="Search" aria-describedby="basic-addon2" id="searchInput"
                                        onkeyup="searchUsers()">
                                   

                                        <h2 style="color: red;">ผู้ดูแลระบบ</h2>
<table class="table table-bordered dataTable" id="userTableA">
    <thead>
        <tr style="text-align: center;">
            <th>ID</th>
            <th>Username</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usersA as $user) { ?>
            <tr style="text-align: center;">
                <td><?= $user['id'] ?></td>
                <td><?= $user['username'] ?></td>
                <td><?= $user['firstname'] ?></td>
                <td><?= $user['lastname'] ?></td>
                <td><a href='edit_user.php?id=<?= $user['id'] ?>'>Edit</a></td>
                <td><a href='delete_user.php?id=<?= $user['id'] ?>' onclick="return confirm('ต้องการจะลบใช่หรือไม่!!')">Delete</a></td>
</tr>
        <?php } ?>
    </tbody>
</table>

<!-- Create a table for User Level 'm' -->
<h2 style="color: green;">สมาชิก</h2>
<table class="table table-bordered dataTable" id="userTableM">
    <thead>
        <tr style="text-align: center;">
            <th>ID</th>
            <th>Username</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usersM as $user) { ?>
            <tr style="text-align: center;">
                <td><?= $user['id'] ?></td>
                <td><?= $user['username'] ?></td>
                <td><?= $user['firstname'] ?></td>
                <td><?= $user['lastname'] ?></td>
                <td><a href='edit_user.php?id=<?= $user['id'] ?>'>Edit</a></td>
                <td><a href='delete_user.php?id=<?= $user['id'] ?>' onclick="return confirm('ต้องการจะลบใช่หรือไม่!!')">Delete</a></td>

            </tr>
        <?php } ?>
    </tbody>
</table>
<div class="pagination">
    <?php
    if ($currentpage > 1) {
        echo "<a href='UserManage.php?page=" . ($currentpage - 1) . "'>Previous</a> ";
    }

    for ($i = 1; $i <= $totalPages; $i++) {
        echo "<a href='UserManage.php?page=$i'>$i</a> ";
    }

    if ($currentpage < $totalPages) {
        echo "<a href='UserManage.php?page=" . ($currentpage + 1) . "'>Next</a> ";
    }
    ?>
</div>

<script>
    function searchUsers() {
    var input = document.getElementById("searchInput");
    var filter = input.value.toUpperCase();

    // Search the 'User Level A' table
    var tableA = document.getElementById("userTableA");
    var foundA = filterTable(tableA, filter);

    // Search the 'User Level M' table
    var tableM = document.getElementById("userTableM");
    var foundM = filterTable(tableM, filter);

    // Show/hide the "Not Found" message based on the flags
    var noResults = document.getElementById("noResults");
    noResults.style.display = !(foundA || foundM) ? "block" : "none";
}

function filterTable(table, filter) {
    var rows = table.getElementsByTagName("tr");
    var found = false; // Flag to check if any user was found

    for (var i = 1; i < rows.length; i++) { // Start from index 1 to skip the header row
        var cells = rows[i].getElementsByTagName("td");
        var shouldDisplay = false;

        for (var j = 0; j < cells.length; j++) {
            var cell = cells[j];
            if (cell) {
                var cellText = cell.textContent || cell.innerText;
                if (cellText.toUpperCase().indexOf(filter) > -1) {
                    shouldDisplay = true;
                    found = true; // User found, set the flag to true
                    break;
                }
            }
        }

        rows[i].style.display = shouldDisplay ? "" : "none";
    }

    return found;
}


  // Show/hide the "Not Found" message based on the flag
  var noResults = document.getElementById("noResults");
        noResults.style.display = found ? "none" : "block";

</script>

                                    <div class="col-auto">
                                        <div class="col-auto">
                                            <i class="fas fa-search fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    </div>
                    </div>

                    <!-- Footer -->
                    <footer class="sticky-footer bg-white">
                        <div class="container my-auto">
                            <div class="copyright text-center my-auto">
                                <span>Copyright &copy; Your Website 2020</span>
                            </div>
                        </div>
                    </footer>
                    <!-- End of Footer -->

                </div>
                <!-- End of Content Wrapper -->

            </div>
            <!-- End of Page Wrapper -->

            <!-- Scroll to Top Button-->
            <a class="scroll-to-top rounded" href="#page-top">
                <i class="fas fa-angle-up"></i>
            </a>

          <!-- Logout Modal-->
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
                    <div class="modal-body" >คุณต้องการออกจากระบบไช่หรือไม่</div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" type="button" data-dismiss="modal">ยกเลิก</button>
                        <a class="btn btn-primary" href="logout.php">ไช่</a>
                    </div>
                </div>
            </div>
        </div>

            <!-- Bootstrap core JavaScript-->
            <script src="vendor/jquery/jquery.min.js"></script>
            <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

            <!-- Core plugin JavaScript-->
            <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

            <!-- Custom scripts for all pages-->
            <script src="js/sb-admin-2.min.js"></script>

            <!-- Page level plugins -->
            <script src="vendor/datatables/jquery.dataTables.min.js"></script>
            <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

            <!-- Page level custom scripts -->
            <script src="js/demo/datatables-demo.js"></script>

</body>

</html>