<?php
session_start();
require_once "connection.php";
require_once "visit.php";
$providerOptionsQuery = "SELECT * FROM providers";
$providerOptionsResult = mysqli_query($conn, $providerOptionsQuery);
$providerOptions = mysqli_fetch_all($providerOptionsResult, MYSQLI_ASSOC);



// Function to calculate the grade based on a score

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
    <link rel="stylesheet" href="shop.css">
</head>

<body style="padding-top: 0px;background-color: #111;color: white;">
    <?php
    if (!isset($_SESSION['userid'])) {
        include ('navmenu.php');

    } else {
        require_once ('newnav.php');
    }
    ?>
    <?php include ('bannerslide.php'); ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $('#carouselExample').carousel({
            interval: 3500
        });
    </script>
    <?php include ('searchform.php'); ?>
    <div class="modal fade text-center" id="promotionModal" tabindex="-1" aria-labelledby="promotionModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel" style="color: black;">
                        Special Promotion!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="promotionModalBody">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
   <div class="container-fluid">
        <div class="row">
            <div class="col-xl-2 ">
                <?php include ('sidebar.php'); ?>
            </div>
            <div class="col-xl-10 pl-5">
                <div class="container-fluid">
                    <?php include ('xxxx.php'); ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true" style="color: black; z-index: 9999;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Select "Logout" below if you are ready to end your current session.
            </div>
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

                    var productID = button.data("product-id");
                    $.ajax({
                        type: "POST",
                        url: "add_to_cart.php",
                        data: {
                            product_id: productID
                        },
                        success: function (response) {
                            updateCartCount();
                        },
                        error: function (xhr, status, error) {
                            console.log("AJAX error: " + error);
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
    <script>
        if (!sessionStorage.getItem('promotionModalShown')) {
            $.ajax({
                type: "GET",
                url: "get_promotion.php",
                success: function (data) {
                    try {
                        var promotionData = JSON.parse(data);
                        if (promotionData && promotionData.start_date) {
                            var startDate = new Date(promotionData.start_date);
                            var endDate = new Date(promotionData.end_date);
                            var options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                            var promotionModalBody = $("#promotionModalBody");
                            promotionModalBody.html(
                                '<p style="color: black;"><strong>เพียงสั่งซื้อขั้นต่ำเพียง</strong> ' + promotionData.min_order_amount + '฿</p>' +
                                '<p style="color: black;"><strong>รับส่วนลดทันที</strong> ' + promotionData.discount + ' ' + ((promotionData.unit == 'percent') ? '%' : '฿') + '</p>' +
                                '<p style="color: black;"><strong>ตั้งแต่วันที่</strong> ' + startDate.toLocaleDateString('th-TH', options) + ' ถึง ' + endDate.toLocaleDateString('th-TH', options) + ' นี้เท่านั้น</p>'
                            );
                            $('#promotionModal').modal('show');
                            sessionStorage.setItem('promotionModalShown', 'true');
                        }
                    } catch (error) {
                        console.log("Error parsing JSON: " + error);
                    }
                },
                error: function (xhr, status, error) {
                    console.log("AJAX error: " + error);
                }
            });
        }
    </script>
</body>

</html>