<?php session_start(); ?>
<!DOCTYPE html>
<html>

<head>
    <title>Lucky Phone Number Shop</title>
    <link rel="icon" href="unnamed.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="shop.css">
</head>

<style>
    .btn-gradient-border {
        color: rgb(var(--text-color));
        border: 2px double transparent;
        background-image: linear-gradient(rgb(13, 14, 33), rgb(13, 14, 33)),
            radial-gradient(circle at left top, rgb(1, 110, 218), rgb(217, 0, 192));
        background-origin: border-box;
        background-clip: padding-box, border-box;
    }

    .text-glow {
        text-shadow: 0 0 80px rgb(192 219 255 / 75%), 0 0 32px rgb(65 120 255 / 24%);
    }

    .text-gradient {
        background: linear-gradient(to right, #30CFD0, #c43ad6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .input-group {
        width: 100%;
        max-width: 400px; /* Adjust the maximum width as needed */
        margin: 0 auto; /* Center the input box and button */
    }

    /* Input Box Width Adjustment */
    .form-control {
        width: 100%;
        padding: 15px; /* Adjust the padding as needed */
        font-size: 18px; /* Adjust the font size as needed */
        border-radius: 5px; /* Add some border-radius for a better appearance */
    }

    .custom-textbox {
        width: 100%; /* Set the width to 100% to fill the available space */
        max-width: 400px; /* Adjust the maximum width as needed */
        margin: 0 auto; /* Center the input box */
    }

    .form-control {
        height: 60px; /* Adjust the height as needed */
        padding: 15px; /* Adjust the padding as needed */
        font-size: 24px; /* Adjust the font size as needed */
    }

    .custom-button {
        text-align: center;
    }

    .btn-lg {
        
        padding: 15px 30px; /* Adjust padding for larger button size */
        font-size: 24px; /* Adjust font size for larger button */
    }


    /* Main Content Styles */
    main {
      
        flex: 1; /* Allow the main content to expand and fill available space */
        margin: 0 auto;
        max-width: 800px;
        text-align: center;
     
        padding: 20px;
        border-radius: 10px;
        height: 100vh;
   
    }

    /* Footer Styles */
    footer {
        text-align: center;
        padding: 20px;
        position: absolute;
        bottom: 0;
        width: 100%;
    }
</style>

<body style="padding-top: 0px;background-color: #111;color: white;">

    <?php if (!isset($_SESSION['userid'])) {
    include('navmenu.php');
   
} else {
    include('newnav.php');
    
} ?>

    <main style="padding-top: 200px;">
    <?php
        // Display success or error messages
        if (isset($_SESSION['success_message'])) {
            echo "<p class='success_message'>{$_SESSION['success_message']}</p>";
            unset($_SESSION['success_message']);
        }

        if (isset($_SESSION['error_message'])) {
            echo "<p class='error_message'>{$_SESSION['error_message']}</p>";
            unset($_SESSION['error_message']);
        }
        ?>
<script>
window.setTimeout(function() {
   document.querySelectorAll('.error_message, .success_message').forEach(function(message) {
     message.style.display = 'none';
   });
}, 3000);
</script>
        <div class="container">
           
            <div class="contact-info">
                <div>
                    <img src="ICON\LOGO2.jpg" alt="Your Shop Logo" width="200">
                </div>
                <div>
                    <h3>เกี่ยวกับเรา</h3>
                    <p>เราคือร้านหมายเลขโทรศัพท์ลัคกี้ ที่ให้บริการหมายเลขโทรศัพท์ที่ไม่ซ้ำใครพร้อมข้อเสนอที่ดีที่สุด ทีมงานของเราทุ่มเทเพื่อให้บริการลูกค้าและช่วยคุณค้นหาหมายเลขโทรศัพท์ที่สมบูรณ์แบบ</p>
                </div>
                 <!-- Display your shop's location on Google Maps -->
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12345.67890!2d-86.000000!3d40.000000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzDCsDQwJzUwLjciTiA4NsKwMjUnMDUuMCJX!5e0!3m2!1sen!2sus!4v1234567890123!5m2!1sen!2sus"
                width="500" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>

            </div>

            <form action="process_contact.php" method="post">
              
                <div class="form-group">
                    <label for="email">Your Email:</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="5" class="form-control" required></textarea>
                </div>
                <?php if (!isset($_SESSION['userid'])): ?>
                    <button type="submit" class="btn btn-primary" disabled>Submit</button>
                    <p id="loginMessage" style="color: red;">กรุณาเข้าสู่ระบบเพื่อใช้งาน</p>
                <?php else: ?>
                    <button type="submit" class="btn btn-primary">Submit</button>
                <?php endif; ?></form>
        </div>
    </main>

 
   

    
    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
 
    <!-- Core plugin JavaScript -->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script>
        window.onscroll = function () { myFunction() };

        var navbar = document.getElementById("navbar");
        var sticky = navbar.offsetTop;

        function myFunction() {
            if (window.pageYOffset >= sticky) {
                navbar.classList.add("sticky")
            } else {
                navbar.classList.remove("sticky");
            }
        }
    </script>
</body>

</html>
<script src="cartcount.js" >
   
</script>
