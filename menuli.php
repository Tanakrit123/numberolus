<?php
if (!isset($_SESSION['userid'])) {
    header("Location: index.php");
    exit();
}

require_once "connection.php";




$emp_id  = $_SESSION['userid'];

// Function to display user information and phone numbers
$userQuery = "SELECT e.*, j.position
              FROM employee AS e
              JOIN jobposition AS j ON e.Job_id = j.id
              WHERE e.id = '$emp_id' ";


$userResult = mysqli_query($conn, $userQuery);

if (!$userResult) {
    die("Database error: " . mysqli_error($conn));
}

$userData = mysqli_fetch_assoc($userResult);

if (!$userData) {
    die("User not found.");
}

// Check user's permissions
$permissionQuery = "SELECT p.pname, p.pagesrc
                    FROM access_permission AS ap
                    JOIN permission AS p ON ap.permis_id = p.id
                    WHERE ap.job_id = {$userData['Job_id']}";

$permissionResult = mysqli_query($conn, $permissionQuery);

if (!$permissionResult) {
    die("Database error: " . mysqli_error($conn));
}

$permissions = [];
while ($row = mysqli_fetch_assoc($permissionResult)) {
    $permissions[] = $row;
}

$countQuery = "SELECT COUNT(*) AS notificationCount FROM order_table WHERE parcel_code IS NULL and status_id !=4";
$countResult = $conn->query($countQuery); 

if ($countResult) {
    $row = $countResult->fetch_assoc();
    $notificationCount = $row['notificationCount'];
    
} else {
    echo "Error fetching notification count: " . $conn->error;
}


if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch the count of records from the contact_messages table
$countQuery = "SELECT COUNT(*) as count FROM contact_messages WHERE status=1" ;
$countResult = $conn->query($countQuery);

if ($countResult) {
  $rowCount = $countResult->fetch_assoc()['count'];
} else {
  $rowCount = 0;
}


?>


<!-- Google Fonts -->

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">
<style>/* Add this CSS to your stylesheet */
.navbar-nav {
    position: fixed;
    top: 0;
    width: 250px; /* Adjust the width as needed */
    height: 100%; /* Adjust the height as needed */
    background-color: #f8f9fc; /* Set the desired background color */
    overflow-y: auto; /* Add scroll if the menu items exceed the height */
}

/* Adjust the main content margin to make space for the fixed sidebar */
#content {
    margin-left: 250px; /* Same as the width of the sidebar */
}
/* Style for the user icon */
.user-icon {
    width: 50px; /* Adjust the size as needed */
    height: 50px; /* Adjust the size as needed */
}
#acc{
background-color: bisque;
border-radius: 5px;
border:2px solid black;
}
.notification-count,
.email-count {
    background-color: red;
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    position: absolute;
    top: -8px;
    right: -10px;
}
</style>
 <!-- Page Wrapper -->
 <div id="wrapper">

   <!-- Sidebar -->
   <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<!-- Sidebar - Brand -->
<a class="sidebar-brand d-flex align-items-center justify-content-center" href="mainback.php">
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

<li id="acc" class="nav-item dropdown pe-3 ">
    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img style="border: solid 1px black; height: 50px;" src="<?php echo isset($userData) ? 'profileicon/2206368.png' : ''; ?>" class=" rounded-circle">
        <h4 style="color:black; padding-left:20px;  "><?php echo $userData['firstname']; ?>
     </h4>
    
    </a>
   <h6 style="padding-left: 20px;">ตำแหน่ง: <?php echo $userData['position']; ?></h6>
<!-- Container for notification bell and mail icons -->
<div class="nav-item" style="display: flex; align-items: center;">
    <!-- Notification bell icon as a link to parcelManage.php -->
    <a class="nav-link" href="parcelManage.php">
    <i class="fas fa-bell" style="font-size: 20px; color: blue; position: relative;">
        <span class="notification-count"><?php echo $notificationCount;?></span>
    </i>
</a>

<a class="nav-link" href="admin_messages.php">
    <i class="fas fa-envelope" style="font-size: 20px; color: blue; margin-left: 20px; position: relative;">
        <span class="email-count"><?php echo $rowCount; ?></span> <!-- Update with the actual email count -->
    </i>
</a>

</div>
<ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
  <li class="dropdown-header" style="color:black;">
 
    <span>สวัสดี   <?php echo $userData['firstname']." "." ".$userData['lastname']; ?></span>
  </li>

  
 
 
  <li>
    <hr class="dropdown-divider">
  </li>


    
    <li>
    <a class="dropdown-item d-flex align-items-center" href="index.php">
      <i class="bi bi-shop"></i>
      <span>หน้าร้าน</span>
    </a>
  </li>
  <li>
    <hr class="dropdown-divider">
  </li>

 
  <li>
   
    <a class="dropdown-item d-flex align-items-center" href="#" data-toggle="modal" data-target="#logoutModal">
    <i class="bi bi-box-arrow-right"></i>
     ออกจากระบบ
          </a>
  </li>
  <hr class="sidebar-divider">
</ul><!-- End Profile Dropdown Items -->
</li><!-- End Profile Nav -->
<!-- Nav Item - Dashboard -->
<?php
// Sort the permissions array by permission name
usort($permissions, function($a, $b) {
    return strcmp($a['pname'], $b['pname']);
});

// Display navigation links based on permissions
foreach ($permissions as $permission) {
    echo '<li class="nav-item active">';
    echo '<a class="nav-link" href="' . $permission['pagesrc'] . '">';
    echo '<i class="fas fa-fw fa-cogs"></i>';
    echo '<span>' . $permission['pname'] . '</span></a>';
    echo '</li>';
    echo '<hr class="sidebar-divider">';
}
?>

      </ul>
<!-- Include Bootstrap CSS -->
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Include Bootstrap JavaScript and jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
