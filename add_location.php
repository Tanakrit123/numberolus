<?php
session_start();
require_once "connection.php";

// Check if the user is logged in
if (isset($_SESSION['userid'])) {



    $user_id = $_SESSION['userid'];
    $errorMessage = "";
    $successMessage = "";

    // Function to add a location
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_location'])) {
        $houseno = $_POST['houseno'];
        $villageno = $_POST['villageno'];
        $subdistrict = $_POST['subdistrict'];
        $district = $_POST['district'];
        $province = $_POST['province'];
        $postcode = $_POST['postcode'];


        // Check if the location already exists for the user
        $checkLocationQuery = "SELECT * FROM location 
                            WHERE user_id = '$user_id' 
                            AND houseno = '$houseno' 
                            AND villageno = '$villageno' 
                            AND subdistrict = '$subdistrict' 
                            AND district = '$district' 
                            AND province = '$province' 
                            AND postcode = '$postcode'";

        $existingLocationResult = mysqli_query($conn, $checkLocationQuery);

        if (mysqli_num_rows($existingLocationResult) > 0) {
            // Location already exists
            $errorMessage = "ไม่สามารถเพิ่มที่อยู่ซ้ำได้";
        } else {

            // Example in PHP script
            $insertLocationQuery = "INSERT INTO location (user_id, houseno, villageno, subdistrict, district, province, postcode)
                        VALUES ('$user_id', '$houseno', '$villageno', '$subdistrict', '$district', '$province', '$postcode')";

            if (mysqli_query($conn, $insertLocationQuery)) {
                // Location added successfully
                $successMessage = "ที่อยู่ถูกเพิ่มสำเร็จ!";
            } else {
                // Location insertion failed
                $errorMessage = "เพิ่มที่อยู่ไม่สำเร็จเนื่องจาก: " . mysqli_error($conn);
            }
        }
    }

    // Function to delete a location
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_location'])) {
        // Check if the user has at least one location before allowing deletion
        $checkLocationCountQuery = "SELECT COUNT(*) as location_count FROM location WHERE user_id = '$user_id'";
        $locationCountResult = mysqli_query($conn, $checkLocationCountQuery);

        if ($locationCountResult && $row = mysqli_fetch_assoc($locationCountResult)) {
            $locationCount = $row['location_count'];
            if ($locationCount > 1) {
                // The user has more than one location, proceed with deletion
                $delete_houseno = mysqli_real_escape_string($conn, $_POST['delete_houseno']);
                $delete_villageno = mysqli_real_escape_string($conn, $_POST['delete_villageno']);
                $delete_subdistrict = mysqli_real_escape_string($conn, $_POST['delete_subdistrict']);
                $delete_district = mysqli_real_escape_string($conn, $_POST['delete_district']);
                $delete_province = mysqli_real_escape_string($conn, $_POST['delete_province']);
                $delete_postcode = mysqli_real_escape_string($conn, $_POST['delete_postcode']);

                // Construct and execute the DELETE query
                $deleteLocationQuery = "DELETE FROM location 
                                WHERE user_id = '$user_id' 
                                AND houseno = '$delete_houseno' 
                                AND villageno = '$delete_villageno' 
                                AND subdistrict = '$delete_subdistrict' 
                                AND district = '$delete_district' 
                                AND province = '$delete_province' 
                                AND postcode = '$delete_postcode'";

                if (mysqli_query($conn, $deleteLocationQuery)) {
                    // Location deleted successfully
                    $successMessage = "ลบที่อยู่สำเร็จ!";
                } else {
                    // Location deletion failed
                    $errorMessage = "เกิดข้อผิดพลาด: " . mysqli_error($conn);
                }
            } else {
                // The user has only one location, cannot delete
                $errorMessage = "ต้องมีขั้นต่ำ 1 ที่อยู่";
            }
        }
    }

    // Retrieve all user locations
    $getLocationsQuery = "SELECT * FROM location WHERE user_id = '$user_id'";
    $locationsResult = mysqli_query($conn, $getLocationsQuery);

    if (!$locationsResult) {
        die("Database error: " . mysqli_error($conn));
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Add Location</title>
    <link rel="icon" href="unnamed.png">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="shop.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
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
                            confirmButtonText: 'ไปที่หน้าแรก',
                            backdrop: 'rgba(0, 0, 0, 1)'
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

<body>
    <style>
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 3px;
            padding: 10px 20px;
            cursor: pointer;
        }

        main {
            display: flex;
            justify-content: space-between;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        .column {
            width: 48%;
        }

        /* Style for success and error messages */
        .success-message {
            color: green;
        }

        .error-message {
            color: red;
        }

        /* Style for location list */
        .location-list {
            list-style-type: none;
            padding: 0;
        }

        .location-item {
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
        }

        /* Style for delete button */
        .delete-button {
            background-color: red;
            color: white;
            border: none;
            border-radius: 3px;
            padding: 5px 10px;
            cursor: pointer;
            margin-top: 10px;
        }

        .edit-button {
            background-color: green;
            color: white;
            border: none;
            border-radius: 3px;
            padding: 5px 10px;
            cursor: pointer;
            margin-right: 20px;
        }

        /* Style the form container */
        #locationForm {
            width: 400px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;

        }

        /* Style form labels */
        label {
            display: block;
            margin-bottom: 5px;
        }

        /* Style form inputs */
        input[type="text"],
        select {
            width: calc(100% - 10px);
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }

        /* Style submit button */
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4caf50;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        /* Optional: Hide dropdown arrows for select elements */
        select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>');
            background-repeat: no-repeat;
            background-position: right 8px center;
            padding-right: 30px;
        }

        @media (max-width: 1333px) {
            main {
                flex-direction: column;
                margin-top: 10%;
            }

            .column {
                width: 100%;
                margin-bottom: 20px;
            }

            #locationForm {
                width: 100%;
            }
        }

        @media (max-width: 427px) {
            main {
                padding-top: 20%;
            }
        }
    </style>
    <?php include ('newnav.php'); ?>

    <main style="padding-top: 10%;">
        <div class="column">
            <h1>เพิ่มที่อยู่</h1>
            <form method="post" id="locationForm">
                <label for="houseno">บ้านเลขที่(ตัวเลข):</label>
                <input type="text" name="houseno" required><br>

                <label for="villageno">หมู่ที่(ตัวเลข):</label>
                <input type="text" name="villageno" required><br>

                <label for="provinceSelect">จังหวัด:</label>
                <select name="provinceSelect" id="provinceSelect" onchange="loadDistricts()">
                    <!-- Options will be dynamically loaded using AJAX -->
                </select>

                <!-- Select for District (Amphures) -->
                <label for="districtSelect">อำเภอ:</label>
                <select name="districtSelect" id="districtSelect" onchange="loadAmphures(); updatePostcode()">
                    <!-- Options will be dynamically loaded using AJAX -->
                </select>

                <!-- Select for Subdistrict -->
                <label for="amphureSelect">ตำบล:</label>
                <select name="amphureSelect" id="amphureSelect" onchange="loadSubdistrict()">
                    <!-- Options will be dynamically loaded using AJAX -->
                </select>

                <input type="hidden" name="subdistrict" id="subdistrictInput">
                <input type="hidden" name="district" id="districtInput">
                <input type="hidden" name="province" id="provinceInput"><br>

                <!-- Postcode -->
                <label for="postcode">Postcode:</label>
                <input type="text" name="postcode" id="postcode" required readonly>
                <input type="submit" name="submit_location" value="บันทึก">
            </form>
        </div>



        </div>
        <?php echo $errorMessage; ?>

        <div class="column">

            <!-- Display user locations with checkboxes for choosing the main location -->
            <h2>ที่อยู่ของคุณ</h2>
            <!-- Display success or error messages for location submission -->

            <?php

            if (isset($_SESSION['message'])) {
                echo "<div Style='margin-left: 500px;width:600px;' class='alert alert-success'>" . $_SESSION['message'] . "</div>";
                // Use JavaScript to hide the error message after 2 seconds
                echo "<script>
            setTimeout(function() {
                document.querySelector('.alert-success').style.display = 'none';
            }, 2000);
        </script>";
                // Unset the session message after displaying
                unset($_SESSION['message']);
            }
            ?>
            <form method="post">
                <ul class="location-list">
                    <?php
                    while ($row = mysqli_fetch_assoc($locationsResult)) {
                        echo '<li class="location-item">';
                        echo 'บ้านเลขที่: ' . $row['houseno'] . '<br>';
                        echo 'หมู่: ' . $row['villageno'] . '<br>';
                        echo 'ตำบล: ' . $row['subdistrict'] . '<br>';
                        echo 'อำเภอ: ' . $row['district'] . '<br>';
                        echo 'จังหวัด: ' . $row['province'] . '<br>';
                        echo 'รหัสไปรษณีย์: ' . $row['postcode'] . '<br>';

                        // Edit button
                        echo '<button type="button"  class="edit-button" onclick="editLocation(' . $row['id'] . ')">แก้ไข</button>';




                        // Hidden inputs for deletion
                        echo '<input type="hidden" name="delete_houseno" value="' . $row['houseno'] . '">';
                        echo '<input type="hidden" name="delete_villageno" value="' . $row['villageno'] . '">';
                        echo '<input type="hidden" name="delete_subdistrict" value="' . $row['subdistrict'] . '">';
                        echo '<input type="hidden" name="delete_district" value="' . $row['district'] . '">';
                        echo '<input type="hidden" name="delete_province" value="' . $row['province'] . '">';
                        echo '<input type="hidden" name="delete_postcode" value="' . $row['postcode'] . '">';

                        echo '<button type="submit" class="delete-button" name="delete_location">ลบ</button>';
                        echo '</li>';
                    }
                    ?>

                </ul>

            </form>

        </div>
    </main>

    <script>
        $(document).ready(function () {
            // Load options for Provinces on page load
            loadOptions('provinceSelect', 'load_provinces.php');
        });

        function loadDistricts() {
            // Load options for Districts based on the selected Province
            const provinceId = $('#provinceSelect').val();
            loadOptions('districtSelect', `load_districts.php?province=${encodeURIComponent(provinceId)}`);

            // Set the value of the hidden province input
            $('#provinceInput').val($('#provinceSelect option:selected').text());

        }

        function loadAmphures() {
            // Load options for Amphures based on the selected District
            const districtId = $('#districtSelect').val();
            loadOptions('amphureSelect', `load_amphures.php?district=${encodeURIComponent(districtId)}`);

            // Set the value of the hidden district input
            $('#districtInput').val($('#districtSelect option:selected').text());




        }
        function loadSubdistrict() {
            // Set the value of the hidden subdistrict input
            $('#subdistrictInput').val($('#amphureSelect option:selected').text());
        }
        function loadOptions(elementId, endpoint) {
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
    </script>


    <script>
        function editLocation(locationId) {
            // Redirect to the edit_location.php page with the location ID as a parameter
            window.location.href = 'edit_location.php?location_id=' + locationId;
        }
    </script>
    <script src="cartcount.js"></script>

</body>

</html>