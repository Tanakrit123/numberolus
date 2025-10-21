<?php
require_once "connection.php";
$page = isset($_GET['page']) ? $_GET['page'] : 1;

$limit = 24; // Set the number of results per page
$start_from = ($page - 1) * $limit;

if (isset($_SESSION['userid'])) {
    $sql = "SELECT birthdate FROM user WHERE id = " . $_SESSION['userid'];
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $birthdate = date("Y-m-d", strtotime($row["birthdate"]));
        $dayOfWeekEnglish = date("l", strtotime($birthdate));
        $day = translateDayToThai($dayOfWeekEnglish);

        $query = "SELECT p.*
        FROM product p
        WHERE p.id IN (
            SELECT pb.product_id
            FROM product_birth_info pb
            WHERE pb.day = '$day'
        )
        AND p.status = 1 
        AND p.id NOT IN (
            SELECT id_product 
            FROM auspicious_value 
            WHERE number IN (
                SELECT Pair 
                FROM numbermeanings 
                WHERE type_id IN (
                    SELECT id 
                    FROM types  
                    WHERE types_name = 'เบอร์ธรรมดา'
                )
            )
        )
        LIMIT $start_from, $limit";
        $result2 = mysqli_query($conn, $query);
        if ($result2->num_rows > 0) {

        } else {

        }
    } else {
        $sql2 = "SELECT birthdate FROM employee WHERE id = " . $_SESSION['userid'];
        $result = $conn->query($sql2);
        $row = $result->fetch_assoc();
        $birthdate = date("Y-m-d", strtotime($row["birthdate"]));
        $dayOfWeekEnglish = date("l", strtotime($birthdate));
        $day = translateDayToThai($dayOfWeekEnglish);

        $query = "SELECT p.*
        FROM product p
        WHERE p.id IN (
            SELECT pb.product_id
            FROM product_birth_info pb
            WHERE pb.day = '$day'
        )
        AND status = 1
        LIMIT $start_from, $limit";
        $result2 = mysqli_query($conn, $query);
        if ($result2->num_rows > 0) {

        } else {

        }
    }
} else {
    header("login.php");
}

// Function to translate day to Thai
function translateDayToThai($day)
{
    $dayNames = array(
        'Monday' => 'จันทร์',
        'Tuesday' => 'อังคาร',
        'Wednesday' => 'พุธ',
        'Thursday' => 'พฤหัสบดี',
        'Friday' => 'ศุกร์',
        'Saturday' => 'เสาร์',
        'Sunday' => 'อาทิตย์'
    );

    return $dayNames[$day];
}
?>

<style>
    .pagination {
        display: flex;
        list-style: none;
        padding: 0;
        justify-content: center; /* จัดให้ปุ่มกลาง */
    }

    .pagination a {
        margin: 5px;
        padding: 5px 10px;

        text-decoration: none;
        border: 1px solid #ccc;
        color: #333;
    }

    .pagination a.active {
        background-color: #333;
        color: #fff;
    }

    a {
        color: white;
        text-decoration: none;
    }
</style>
<main>
    <div class="border-silver box-snum">
        <h1 class="text-center">สินค้าแนะนำ</h1>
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
            while ($row = mysqli_fetch_assoc($result2)):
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
                $isInCart = in_array($productId, $cartItems);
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

                    <button class="<?php echo $buttonClass; ?>" data-product-id="<?php echo $row['id']; ?>"
                        data-product-name="<?php echo $row['phonenumber']; ?>"
                        data-product-price="<?php echo $row['Price']; ?>"
                        data-provider-id="<?php echo $row['provider_id']; ?>" data-in-cart="<?php echo $isInCart; ?>" <?php if (!$isUserLoggedIn)
                                  echo 'disabled'; ?>>
                        <?php echo $buttonText; ?>
                    </button>
                </div>
            <?php endwhile; ?>
        </section>

        <!-- Add these buttons where you want to display pagination -->
        <div class="pagination">
            <?php
            // Calculate the total number of pages
            $total_pages_query = "SELECT COUNT(*) as total FROM product";
            $total_pages_result = mysqli_query($conn, $total_pages_query);
            $total_pages_row = mysqli_fetch_assoc($total_pages_result);
            $total_pages = ceil($total_pages_row['total'] / $limit);

            // Display previous button
            if ($page > 1) {
                echo '<a href="?page=' . ($page - 1) . '">Previous</a>';
            }

            // Display page numbers
            for ($i = 1; $i <= $total_pages; $i++) {
                // Display the previous, current, and next pages
                if ($i == $page - 1) {
                    echo '<a href="?page=' . ($i) . '">' . ($i) . '</a>';
                } elseif ($i == $page) {
                    echo '<a href="?page=' . $i . '" class="active">' . $i . '</a>';
                } elseif ($i == $page + 1) {
                    echo '<a href="?page=' . ($i) . '">' . ($i) . '</a>';
                }
            }

            // Display next button
            if ($page < $total_pages) {
                echo '<a href="?page=' . ($page + 1) . '">Next</a>';
            }
            ?>

        </div>
    </div>
</main>