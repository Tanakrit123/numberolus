
<?php
session_start();
require_once "connection.php";

// Fetch blog data from the 'new_blogs' table
$blogs = array();
$query = "SELECT * FROM news_blogs";
$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $blogs[] = $row;
    }
} else {
    echo "Error fetching blog data: " . mysqli_error($conn);
}
?>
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

    <main style=" background-size: cover; background-repeat: no-repeat; background-attachment: fixed; padding-top: 200px;">
    
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <div class="container-fluid">
                <h1 class="h3 mb-2 text-gray-800">ข่าวสาร</h1>
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <?php foreach ($blogs as $blog) { ?>
                            <img src="blogspic/<?php echo $blog['pic_name']; ?>" alt="" style="max-width: 100%; height: auto;">
                            <h3><?php echo $blog['headline']; ?></h3>
                            <p><?php echo $blog['story']; ?></p>
                            
                            <hr>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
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
