<?php
session_start();
require_once "connection.php";

// Check if the user is logged in
if (!isset($_SESSION['userid'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['userid'];
$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_location'])) {
    $locationId = mysqli_real_escape_string($conn, $_POST['location_id']);
    $houseno = mysqli_real_escape_string($conn, $_POST['houseno']);
    $villageno = mysqli_real_escape_string($conn, $_POST['villageno']);
    $subdistrict = mysqli_real_escape_string($conn, $_POST['subdistrict']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $province = mysqli_real_escape_string($conn, $_POST['province']);
    $postcode = mysqli_real_escape_string($conn, $_POST['postcode']);

    // Update the location data in the database
    $updateLocationQuery = "UPDATE location 
                            SET houseno = '$houseno', 
                                villageno = '$villageno', 
                                subdistrict = '$subdistrict', 
                                district = '$district', 
                                province = '$province', 
                                postcode = '$postcode' 
                            WHERE id = '$locationId' 
                            AND user_id = '$user_id'";

    if (mysqli_query($conn, $updateLocationQuery)) {
        // Location updated successfully
        $_SESSION['message'] = "Location updated successfully.";
       
        header("Location: add_location.php");
    } else {
        // Location update failed
        $errorMessage = "เกิดข้อผิดพลาดในการอัปเดตที่อยู่: " . mysqli_error($conn);
    }
}

// Retrieve the location data to be edited
if (isset($_GET['location_id'])) {
    $locationId = mysqli_real_escape_string($conn, $_GET['location_id']);

    $getLocationQuery = "SELECT subdistrict, district, province, houseno, villageno, postcode FROM location WHERE id = '$locationId' AND user_id = '$user_id'";
    $locationResult = mysqli_query($conn, $getLocationQuery);

    if (mysqli_num_rows($locationResult) > 0) {
        $locationData = mysqli_fetch_assoc($locationResult);
        // Assign subdistrict, district, and province values to variables
        $subdistrict = $locationData['subdistrict'];
        $district = $locationData['district'];
        $province = $locationData['province'];
        // Assign houseno, villageno, and postcode values to variables
        $houseno = $locationData['houseno'];
        $villageno = $locationData['villageno'];
        $postcode = $locationData['postcode'];
    } else {
        // Location not found or does not belong to the user
        header("Location: index.php");
        exit();
    }
} else {
    // Location ID not provided in the URL
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Edit Location</title>
    <link rel="icon" href="unnamed.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>

<?php include('newnav.php'); ?>
<header>
    <!-- Your header content goes here -->
</header>

<main style="padding-top: 200px;">
    <h1>แก้ไขที่อยู่</h1>
    <?php
    if (!empty($errorMessage)) {
        echo '<p class="error-message">' . $errorMessage . '</p>';
    } elseif (!empty($successMessage)) {
        echo '<p class="success-message">' . $successMessage . '</p>';
    }
    ?>
    <form method="post">
        <input type="hidden" name="location_id" value="<?php echo $locationId; ?>">
        <label for="houseno">บ้านเลขที่ (ตัวเลข):</label>
        <input type="text" name="houseno" value="<?php echo $houseno; ?>" required><br>

        <label for="villageno">หมู่ที่ (ตัวเลข):</label>
        <input type="text" name="villageno" value="<?php echo $villageno; ?>" required><br>
        <label for="provinceSelect" required>Province:</label>
<select name="province" id="provinceSelect" onchange="loadDistricts(); loadAmphures()">
    <option value="">Select Province</option>
    <?php
    // Fetch provinces from the database
    $provinceQuery = "SELECT * FROM provinces";
    $provinceResult = $conn->query($provinceQuery);

    // Check if query was successful
    if ($provinceResult) {
        // Loop through the results and create options for the select element
        while ($provinceRow = $provinceResult->fetch_assoc()) {
            $selected = ($provinceRow['name_th'] == $province) ? 'selected' : '';
            echo "<option value='{$provinceRow['id']}' $selected>{$provinceRow['name_th']}</option>";
        }
    }
    ?>
</select>

<!-- Select for District (Amphures) -->
<label for="districtSelect" required>District (Amphures):</label>
<select name="district" id="districtSelect" onchange="loadAmphures(); updatePostcode()">
    <option value="<?php echo htmlspecialchars($district); ?>" selected><?php echo htmlspecialchars($district); ?></option>
</select>

<!-- Select for Subdistrict -->
<label for="amphureSelect" required>Subdistrict:</label>
<select name="subdistrict" id="amphureSelect" onchange="loadSubdistrict()">
    <option value="<?php echo htmlspecialchars($subdistrict); ?>" selected><?php echo htmlspecialchars($subdistrict); ?></option>
</select>

<input type="hidden" name="subdistrict" id="subdistrictInput">
<input type="hidden" name="district" id="districtInput">
<input type="hidden" name="province" id="provinceInput">

<!-- Postcode --> 		
<label for="postcode">Postcode:</label>
<input type="text" name="postcode" id="postcode" value="<?php echo isset($postcode) ? htmlspecialchars($postcode) : ''; ?>" required readonly>

        <input type="submit" name="update_location" value="อัปเดต">
    </form>
</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="cartcount.js"></script>

<footer>
    <!-- Your footer content goes here -->
</footer>
<script>
var addressSelectorsChanged = false;

function loadDistricts() {
    // Load options for Districts based on the selected Province
    const provinceId = $('#provinceSelect').val();
    loadOptions('districtSelect', `load_districts.php?province=${encodeURIComponent(provinceId)}`);
    // Set the value of the hidden province input
    $('#provinceInput').val($('#provinceSelect option:selected').text());
    addressSelectorsChanged = true;
}

function loadAmphures() {
    // Load options for Amphures based on the selected District
    const districtId = $('#districtSelect').val();
    loadOptions('amphureSelect', `load_amphures.php?district=${encodeURIComponent(districtId)}`);
    // Set the value of the hidden district input
    $('#districtInput').val($('#districtSelect option:selected').text());
    addressSelectorsChanged = true;
}

function loadSubdistrict() {
    // Set the value of the hidden subdistrict input
    $('#subdistrictInput').val($('#amphureSelect option:selected').text());
    addressSelectorsChanged = true;
}

function loadOptions(elementId, endpoint, callback) {
    // Fetch options dynamically and update the select element
    $.ajax({
        type: 'GET',
        url: endpoint,
        dataType: 'json',
        success: function (response) {
            const selectElement = $('#' + elementId);
            selectElement.empty(); // Clear existing options

            // Add new options
            response.forEach(option => {
                const optionElement = $('<option>', {
                    value: option.id,
                    text: option.name_th // Change this based on your table structure
                });
                selectElement.append(optionElement);
            });

            // Call the callback function if provided
            if (typeof callback === 'function') {
                callback();
            }
        },
        error: function () {
            console.log(`Error loading options for ${elementId}.`);
        }
    });
}

function updatePostcode() {
    // Fetch the zip code based on the selected Amphure (Subdistrict)
    const amphureId = $('#districtSelect').val();
    $.ajax({
        type: 'GET',
        url: `get_zip_code.php?district=${encodeURIComponent(amphureId)}`, // Use 'district' instead of 'amphure'
        dataType: 'json',
        success: function (response) {
            // Update the postcode input field
            $('#postcode').val(response.zip_code);
        },
        error: function () {
            console.log('Error fetching zip code.');
        }
    });
}
$('form').submit(function (event) {
    // If address selectors have not changed, prevent updating address columns
    if (!addressSelectorsChanged) {
        $('#subdistrictInput').prop('disabled', true);
        $('#districtInput').prop('disabled', true);
        $('#provinceInput').prop('disabled', true);
    }
});
console.log("Subdistrict: ", $('select[name="subdistrict"]').val());
console.log("District: ", $('select[name="district"]').val());
console.log("Province: ", $('select[name="province"]').val());
console.log(addressSelectorsChanged);
</script>
<style>
    /* Add your CSS styles here */
    /* Style for the form container */
    /* Style for form labels and input fields */
    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    input[type="text"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 3px;
    }

    /* Style for the submit button */
    input[type="submit"] {
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 3px;
        padding: 10px 20px;
        cursor: pointer;
    }

    main {
        
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: #f9f9f9;
        padding-top: 20px;
    }
</style>
</body>
</html>
