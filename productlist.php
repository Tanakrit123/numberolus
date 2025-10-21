<style>
a {
  color: white;
  text-decoration: none;
}
</style>
<main>
        <div class="border-silver box-snum">
            <section class="product-listings">
                <?php
                if (isset($_SESSION['userid'])) {
                    // The user is logged in
                    $user_id = $_SESSION['userid'];
                    $cartQuery = "SELECT product_id FROM cart_item WHERE user_id = $user_id";
                    $cartResult = mysqli_query($conn, $cartQuery);
                    $cartItems = [];
                    while ($row = mysqli_fetch_assoc($cartResult)) {
                        $cartItems[] = $row['product_id'];
                    }
                } else {
                    // The user is a guest
                    $cartItems = []; // or any other logic for handling guest users
                }
                while ($row = mysqli_fetch_assoc($result)):
                    $avgScore = $row['avg_score'];
                    $gradeText = calculateGrade($avgScore);

                    $providerId = isset($row['provider_id']) ? $row['provider_id'] : null;
                    if ($providerId !== null) {
                        $providerQuery = "SELECT option_value, providerlogo FROM providers WHERE id = $providerId";
                        $providerResult = mysqli_query($conn, $providerQuery);
                        $providerRow = mysqli_fetch_assoc($providerResult);
                        $providerName = $providerRow['option_value'];
                        $providerImage = $providerRow['providerlogo'];
                    }

                    $productId = $row['id'];
                    $productName = $row['phonenumber'];
                    $productPrice = $row['Price'];
                    $provider_Id = $row['provider_id'];
                    // Check if the product is in the cart
                    $packageDetail = "";
                    if (isset($row['pacid'])) {
                        $pacid = $row['pacid'];
                        $packageQuery = "SELECT detail FROM package WHERE id = $pacid";
                        $packageResult = mysqli_query($conn, $packageQuery);
                        $packageRow = mysqli_fetch_assoc($packageResult);
                        if ($packageRow) {
                            $packageDetail = $packageRow['detail'];
                        }
                    }
                    $isInCart = in_array($productId, $cartItems);

                    ?>
                    <div class="product" style="width: 300px; max-height: fit-content; border-radius: 20px;  background-image: url(BG.png);text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4); background-size: cover;
        background-position: center;">
                        <?php if (isset($providerImage)): ?>
                            <img style="width: 80px;" src="provider/<?php echo $providerImage; ?>"
                                alt="<?php echo $providerName; ?>">
                            <h3 style="position: absolute; top: 1; right: 4; font-weight: bolder; font-style: italic; color: greenyellow; 
                        text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
                                <?php echo $gradeText; ?>
                            </h3>
                        <?php endif; ?>

                        <div class="text"
                            style="text-align: center; font-family: Arial, Helvetica, Arial, Helvetica, sans-serif;">
                            <h2><b><a href="product_info.php?product_id=<?php echo $row['id']; ?>" target="_blank">
                                        <?php echo $row['phonenumber']; ?>
                                    </a></b></h2>
                        </div>
                        <div class="package-detail" style="color: white;">
        <?php echo $packageDetail; ?>
    </div>
                        <div class="text"
                            style="text-align: right; font-family: Arial, Helvetica, Arial, Helvetica, sans-serif;">
                            <h6><b>ราคา:
                                    <?php echo number_format($row['Price']); ?> ฿
                                </b></h6>
                        </div>
                        <!-- Add to Cart Button with AJAX -->
                        <?php
                        $isInCart = in_array($row['id'], $cartItems);
                        $isJobIdNotSet = !isset($_SESSION['job_id']);

                        // Display the "Add to Cart" button only if $_SESSION['job_id'] is not set
                        if ($isJobIdNotSet) {
                            $buttonClass = $isInCart ? "btn btn-gradient-border disabled" : "btn btn-gradient-border btn-glow add-to-cart-button";
                            $buttonText = $isInCart ? "Added to Cart" : "Add to Cart";
                        } else {
                            // If $_SESSION['job_id'] is set, do not display the "Add to Cart" button
                            $buttonClass = "btn btn-gradient-border disabled";
                            $buttonText = "Not Available";
                        }
                        
                        ?>

    <?php
$isInCart = in_array($row['id'], $cartItems);
$isJobIdNotSet = !isset($_SESSION['job_id']);

                    // Display the "Add to Cart" button only if $_SESSION['job_id'] is not set
                    if ($isJobIdNotSet) {
                        $buttonClass = $isInCart ? "btn btn-gradient-border disabled" : "btn btn-gradient-border btn-glow add-to-cart-button";
                        $buttonText = $isInCart ? "Added to Cart" : "Add to Cart";
                    } else {
                        // If $_SESSION['job_id'] is set, do not display the "Add to Cart" button
                        $buttonClass = "btn btn-gradient-border disabled";
                        $buttonText = "Not Available";
                    }
                    
// Check if the user is logged in
if (isset($_SESSION['userid'])) {
    $isUserLoggedIn = true;
} else {
    $isUserLoggedIn = false;
}
?>
<button class="<?php echo $buttonClass; ?>"
    data-product-id="<?php echo $row['id']; ?>"
    data-product-name="<?php echo $row['phonenumber']; ?>"
    data-product-price="<?php echo $row['Price']; ?>"
    data-provider-id="<?php echo $row['provider_id']; ?>"
    data-in-cart="<?php echo $isInCart; ?>"
    <?php if (!$isUserLoggedIn) echo 'disabled'; ?>>
    <?php echo $buttonText; ?>
</button>
                    </div>
                <?php endwhile; ?>
            </section>

        </div>
    </main>
