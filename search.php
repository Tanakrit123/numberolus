<?php
require_once "connection.php";
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $positions = $_POST["positions"];
    $conditions = [];

    // Construct conditions for each specified position
    foreach ($positions as $index => $value) {
        if (!empty($value)) {
            $conditions[] = "SUBSTRING(phonenumber, " . ($index + 1) . ", 1) = '$value'";
        }
    }
    // Check if network provider is selected
    if (!empty($_POST["Provider"])) {
        $provider = mysqli_real_escape_string($conn, $_POST["Provider"]);
        // Get provider_id based on selected provider_name
        $providerQuery = "SELECT id FROM providers WHERE option_value = '$provider'";
        $providerResult = mysqli_query($conn, $providerQuery);
        if ($providerRow = mysqli_fetch_assoc($providerResult)) {
            $providerId = $providerRow['id'];
            $conditions[] = "provider_id = $providerId";
        }
    }
    // Check if price range is specified
    if (isset($_POST["price_low"]) && isset($_POST["price_high"])) {
        $priceLow = intval($_POST["price_low"]);
        $priceHigh = intval($_POST["price_high"]);
        if ($priceLow >= 0 && $priceHigh > 0 && $priceLow <= $priceHigh) {
            $conditions[] = "(Price BETWEEN $priceLow AND $priceHigh)";
        }
    }

    if (isset($_POST["Set_of_numbers"]) && !empty($_POST["Set_of_numbers"])) {
        $setOfNumbersInput = $_POST["Set_of_numbers"];
        $setOfNumbers = explode(",", $setOfNumbersInput);
        $numberConditions = [];
        foreach ($setOfNumbers as $number) {
            $number = mysqli_real_escape_string($conn, trim($number));
            $numberConditions[] = "SUBSTRING(phonenumber, -7) LIKE '%$number%'";

        }
        // Add number conditions to the main conditions array
        if (!empty($numberConditions)) {
            $conditions[] = "(" . implode(" OR ", $numberConditions) . ")";
        }
    }
    if (isset($_POST["selected_numbers"]) && !empty($_POST["selected_numbers"])) {
        $selected_numbers = $_POST["selected_numbers"];
        $selectofnumber = explode(",", $selected_numbers);
        $numberConditions = [];
        foreach ($selectofnumber as $number) {
            $number = mysqli_real_escape_string($conn, trim($number));
            $numberConditions[] = "SUBSTRING(phonenumber, -7) LIKE '%$number%'";
        }
        // Add number conditions to the main conditions array
        if (!empty($numberConditions)) {
            $conditions[] = "(" . implode(" OR ", $numberConditions) . ")";
        }
    }
    if (isset($_POST["disliked_numbers"]) && !empty($_POST["disliked_numbers"])) {
        $dislikedNumbers = $_POST["disliked_numbers"];
        $dislikedNumbersArray = explode(",", $dislikedNumbers);
        $dislikedNumberConditions = [];
        foreach ($dislikedNumbersArray as $number) {
            $number = mysqli_real_escape_string($conn, trim($number));
            $dislikedNumberConditions[] = "SUBSTRING(phonenumber, -7) NOT LIKE '%$number%'";
        }
        if (!empty($dislikedNumberConditions)) {
            $conditions[] = "(" . implode(" AND ", $dislikedNumberConditions) . ")";
        }
    }
    if (isset($_SESSION['selected_numbers'])) {
        $selectedNumbers = $_SESSION['selected_numbers'];
    }

    // Create the SQL query with dynamic conditions
    $query = "SELECT p.*
    FROM product p
    WHERE status = 1";

    if (!empty($conditions)) {
        // Prefix 'Price' with the table name 'p'
        $conditions = array_map(function ($condition) {
            return str_replace('Price', 'p.Price', $condition);
        }, $conditions);

        $query .= " AND (" . implode(" AND ", $conditions) . ")";
    }

    $result = mysqli_query($conn, $query);
    $typesOptionsQuery = "SELECT * FROM types WHERE id BETWEEN 6 AND 27";
    $typesOptionsResult = mysqli_query($conn, $typesOptionsQuery);
    $typesOptions = mysqli_fetch_all($typesOptionsResult, MYSQLI_ASSOC);

    $providerOptionsQuery = "SELECT * FROM providers";
    $providerOptionsResult = mysqli_query($conn, $providerOptionsQuery);
    $providerOptions = mysqli_fetch_all($providerOptionsResult, MYSQLI_ASSOC);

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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<body style="padding-top: 0px;background-color: #111;color: white;">
    <?php
    if (!isset($_SESSION['userid'])) {
        include ('navmenu.php');

    } else {
        include ('newnav.php');

    }
    ?>
    <?php include ('bannerslide.php'); ?>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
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
                    <?php include ('productlist.php'); ?>
                </div>
            </div>
        </div>
    </div>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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