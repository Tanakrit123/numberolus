<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Charts / ApexCharts - NiceAdmin Bootstrap Template</title>

  <!-- Favicons -->

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <style>
    /* Basic CSS styles for the navigation menu */
    ul.nav-menu {
      list-style-type: none;
      margin: 0;
      padding: 0;
      background-color: #1111;
      overflow: hidden;
      height: auto; /* Change the fixed height to 'auto' for responsiveness */
    }

    ul.nav-menu li {
      display: inline-block;
      margin: 0 10px; /* Add margin to space out menu items */
      position: relative; /* Add a position property */
      z-index: 999; /* Set a higher z-index value */
    }

    ul.nav-menu li a {
      display: block;
      text-align: center;
      padding: 14px 16px;
      text-decoration: none;
      font-weight: bolder;
      color: burlywood !important; /* Text color with !important */
      transition: border-radius 0.3s, background-color 0.3s, color 0.3s; /* Smooth transition */
    }

    ul.nav-menu li a:hover {
      background-color: #333; /* Background color on hover */
      border-radius: 5px; /* Add border radius on hover */
      color: white !important; /* Text color on hover with !important */
    }

    /* CSS to position the cart icon and user info to the right */
    .cart-icon {
      float: right;
    }

    .user-info {
      float: right;
      margin-top: 0px; /* Adjust the vertical alignment */
    }

    /* Media query for screens with a maximum width of 768px (e.g., tablets and phones) */
    @media (max-width: 768px) {
       
      .nav-menu {
        display: none;
      }
      .dropdown-menu {
        position: static;
        display: none;
        width: 100%;
        background-color: black; /* Change background color of dropdown menu */
        color: white; /* Change text color of dropdown menu */
      }
      .show-menu .nav-menu {
        display: block;
      }
      .close-dropdown {
        text-align: right;
        padding-right: 10px;
        cursor: pointer;
        display: block;
      }
      .nav-logo {
        display: block;
        text-align: center;
        margin-bottom: 20px;
      }
      .dropdown-menu {
  position: absolute; /* Change position to absolute */
  top: 100%; /* Position the dropdown menu below the nav menu */
  left: 0; /* Align the dropdown menu with the left side of the nav menu */
  z-index: 999; /* Ensure the dropdown menu appears above other content */
}

      .toggle-menu button {
        background-color: #111;
        color: #fff;
        border: none;
        padding: 60px 150px;
        cursor: pointer;
      }
    
    }
    .logo img {
            max-height: 80px;
            margin-right: 6px;
        }

    /* Media query for screens with a minimum width of 769px (larger screens) */
    @media (min-width: 769px) {
      .toggle-menu {
        display: none; /* Hide the toggle-menu div on larger screens */
      }
    }

    .dropdown-menu {
    display: none;
    position: absolute;
    background-color: black; /* Background color of the dropdown */
    color: white; /* Text color of the dropdown */
    border: none;
    border-radius: 5px;
    padding: 10px 20px;
    z-index: 999;
  }

  /* Style for the dropdown menu items */
  .dropdown-menu ul {
    list-style-type: none;
    padding: 0;
    margin: 0;
  }

  .dropdown-menu ul li {
    margin-bottom: 5px;
  }

  .dropdown-menu ul li a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 5px;
    border-radius: 3px;
    transition: background-color 0.3s;
  }

  .dropdown-menu ul li a:hover {
    background-color: #333; /* Background color on hover */
  }

  /* Style for the button to toggle the dropdown menu */
  .dropdown-toggle {
    background-color: black; /* Background color of the button */
    color: white; /* Text color of the button */
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  .dropdown-toggle:hover {
    background-color: #333; /* Background color on hover */
  }/* Media query for screens with a maximum width of 200px */
@media (max-width: 200px) {
  .nav-profile {
    position: absolute;
    top: 10px; /* Adjust the top position as needed */
    right: 10px; /* Adjust the right position as needed */
  }

  /* Optionally, you can adjust the size and padding of the profile icon */
  .nav-profile i {
    width: 40px !important;
    height: 40px !important;
    padding: 10px;
  }
}

</style>



</head>

<body>
  <!-- ======= Header ======= -->
  <header style="box-shadow: 0px 5px 7px rgba(0, 0, 0, 0.297); background-color:  #111;height: 140px;min-width:700px ;" id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.php" class="logo d-flex align-items-center">
        <img src="ICON/LOGO.png" alt="">
      </a>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <div class="nav-menu">

        <ul class="d-flex align-items-center">
          <li class="nav-item dropdown pe-3" style="margin-right: 10px;color:white;">
            <h5><a style="color:white;" href="index.php">หน้าหลัก</a></h5>
          </li>
          <li class="nav-item dropdown pe-3" style="margin-right: 10px;color:white;">
            <h5><a style="color:white;" href="blogs.php">ข่าวสาร</a></h5>
          </li>
          <li class="nav-item dropdown pe-3" style="margin-right: 10px;">
            <h5><a style="color:white;" href="predict.php">ทำนายเบอร์</a></h5>
          </li>
          <li class="nav-item dropdown pe-3" style="margin-right: 10px;">
            <h5><a style="color:white;" href="date.php">ค้นหาเบอร์จากวันเกิด</a></h5>
          </li>
          
          <li class="nav-item dropdown pe-3" style="margin-right: 10px;">
            <h5><a style="color:white;" href="contact.php">ติดต่อเรา</a></h5>
          </li>
          <li class="nav-item dropdown pe-3" style="margin-right: 10px;">
            <h5>
              <a class="nav-link" href="#" onclick="toggleCartMessage();" >
                <i class="fas fa-shopping-cart"></i> ตะกร้า
              </a>
            </h5>
          </li>
        </ul>
      </div>
    </nav>
    <div class="toggle-menu">
  <button onclick="toggleDropdown()"></button>
</div>



<div id="dropdownMenu" class="dropdown-menu">
    <ul>
      <li><a href="index.php">หน้าหลัก</a></li>
      <li><a href="blogs.php">ข่าวสาร</a></li>
      <li><a href="predict.php">ทำนายเบอร์</a></li>
      <li><a href="date.php">ค้นหาเบอร์จากวันเกิด</a></li>
      <li><a href="contact.php">ติดต่อเรา</a></li>
      <li><a href="loginpage.php">เข้าสู่ระบบ</a></li>
      <li><a href="register.php">สมัครสมาชิก</a></li>
      <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <i class="ri-account-circle-line" style="color: white; width: 60px !important; height: 60px !important; padding: 20px;"></i>
          </a><!-- End Profile Image Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li style="color:white;" class="dropdown-header">
              <h6 style="color:white;">ผู้เข้าชม</h6>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="loginpage.php">
                <i  style="color:white;" class="ri-door-open-line"></i>
                <span style="color:white;">เข้าสู่ระบบ</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="register.php">
                <i style="color:white;" class="ri-add-circle-fill"></i>
                <span style="color:white;">สมัครสมาชิก</span>
              </a>
            </li>
          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->
    </ul>
  </div>
    <script>
      function toggleDropdown() {
        var dropdownMenu = document.getElementById("dropdownMenu");
        dropdownMenu.style.display = dropdownMenu.style.display === "block" ? "none" : "block";
      }

      function toggleCartMessage() {
    var cartMessage = document.getElementById("cartMessage");
    cartMessage.style.display = "block"; // Always show the message when clicked
    setTimeout(function() {
      cartMessage.style.display = "none"; // Hide the message after 3 seconds
    }, 3000);
  }

  // Add event listener to the cart link
  document.querySelector('.nav-link.cart-link').addEventListener('click', function(event) {
    event.preventDefault(); // Prevent the default link behavior
    toggleCartMessage(); // Toggle the cart message display
  });
    </script>

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center" >
        <div id="cartMessage" class="alert alert-info" style="display: none;">
          กรุณาเข้าสู่ระบบเพื่อใช้ตะกร้า
        </div>
        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <i class="ri-account-circle-line" style="color: white; width: 60px !important; height: 60px !important; padding: 20px;"></i>
          </a><!-- End Profile Image Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li style="color:white;" class="dropdown-header">
              <h6 style="color:white;">ผู้เข้าชม</h6>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="loginpage.php">
                <i  style="color:white;" class="ri-door-open-line"></i>
                <span style="color:white;">เข้าสู่ระบบ</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="register.php">
                <i style="color:white;" class="ri-add-circle-fill"></i>
                <span style="color:white;">สมัครสมาชิก</span>
              </a>
            </li>
          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <script src="aaw.js"></script>
  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="vendor/chart.js/Chart.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="js/demo/chart-area-demo.js"></script>
  <script src="js/demo/chart-pie-demo.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <!-- Include Bootstrap JavaScript and jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
