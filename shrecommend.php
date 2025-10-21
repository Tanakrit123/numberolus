<?php
session_start();

if (isset($_SESSION['userid'])) {
    require_once "connection.php";
    $providerOptionsQuery = "SELECT * FROM providers";
    $providerOptionsResult = mysqli_query($conn, $providerOptionsQuery);
    $providerOptions = mysqli_fetch_all($providerOptionsResult, MYSQLI_ASSOC);

    $typesOptionsQuery = "SELECT * FROM types WHERE id BETWEEN 6 AND 27";
    $typesOptionsResult = mysqli_query($conn, $typesOptionsQuery);
    $typesOptions = mysqli_fetch_all($typesOptionsResult, MYSQLI_ASSOC);
}
function calculateGrade($score)
{
    if ($score >= 80 && $score <= 100) {
        return 'A';
    } elseif ($score >= 75 && $score <= 79) {
        return 'B+';
    } elseif ($score >= 70 && $score <= 74) {
        return 'B';
    } elseif ($score >= 65 && $score <= 69) {
        return 'C+';
    } elseif ($score >= 60 && $score <= 64) {
        return 'C';
    } elseif ($score >= 55 && $score <= 59) {
        return 'D+';
    } elseif ($score >= 50 && $score <= 54) {
        return 'D';
    } else {
        return 'F';
    }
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
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="shop.css">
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
</style>

<body style="padding-top: 0px;background-color: #111;color: white;">

    <?php

    if (!isset($_SESSION['userid'])) {
        include ('navmenu.php');

    } else {
        require_once ('newnav.php');
    }
    ?>
    <?php include ('bannerslide.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Auto slide the carousel every 2 seconds
        $('#carouselExample').carousel({
            interval: 3500
        });
    </script>
    <?php include ('searchform.php'); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-2 ">
                <?php include ('sidebar.php'); ?>
            </div>
            <div class="col-xl-10 pl-5">
                <div class="container-fluid">
                    <?php include ('recommend.php'); ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="color: black; z-index: 9999;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <a class="btn btn-primary" href="logout.php">Logout</a>
            </div>
        </div>
    </div>
    </div>


    <footer>
        <p>&copy; 2023 Lucky Phone Number Shop. All rights reserved.</p>
    </footer>

    <script src="cartcount.js"></script>
    <script>
        $(document).ready(function () {
            $(".add-to-cart-button").click(function () {
                var button = $(this);
                if (!button.hasClass("disabled")) {
                    button.addClass("disabled").text("Added to Cart");
                    // Make an AJAX request to add the product to the cart
                    var productID = button.data("product-id");
                    $.ajax({
                        type: "POST",
                        url: "add_to_cart.php",
                        data: {
                            product_id: productID
                        },
                        success: function (response) {
                            // Handle the success response, if needed

                            // After successfully adding to the cart, call the cart count update function
                            updateCartCount();
                        },
                        error: function (xhr, status, error) {
                            // Handle errors that occur during the AJAX request
                            console.log("AJAX error: " + error);
                            // You can display an error message or take other actions here
                            alert("An error occurred while adding to the cart.");
                        }
                    });
                }
            });
        });
    </script>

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

</html><!-- Include Bootstrap CSS -->