<?php
session_start();
require_once ('connection.php');

/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/
function generateEmployeeID($conn)
{
    $date = date('ymd');
    $query = "SELECT MAX(id) AS max_id FROM employee";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $max_id = $row['max_id'];
    $running_number = intval(substr($max_id, 9)) + 1;
    $formatted_running_number = str_pad($running_number, 6, '0', STR_PAD_LEFT);
    $new_id = "EMP" . $date . $formatted_running_number;
    return $new_id;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST["username"]) && !empty($_POST["password"]) && !empty($_POST["firstname"]) && !empty($_POST["lastname"]) && !empty($_POST["birthdate"]) && !empty($_POST["gender"]) && !empty($_POST["jobposition"]) && !empty($_POST["house_no"]) && !empty($_POST["village"]) && !empty($_POST["amphureSelect"]) && !empty($_POST["districtSelect"]) && !empty($_POST["provinceSelect"]) && !empty($_POST["postcode"])) {
        $employee_id = generateEmployeeID($conn);
        $username = $_POST["username"];
        $password = $_POST["password"];
        $fname = $_POST["firstname"];
        $lname = $_POST["lastname"];
        $birthdate = $_POST["birthdate"];
        $gender = $_POST["gender"];
        $jobpositionId = $_POST["jobposition"];
        $status = 0;
        $house_no = $_POST["house_no"];
        $village = $_POST["village"];
        $subdistrict = $_POST["amphureSelect"];
        $district = $_POST["districtSelect"];
        $province = $_POST["provinceSelect"];
        $postcode = $_POST["postcode"];
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $query_employee = "INSERT INTO employee (id, username, password, firstname, lastname, birthdate, gender, Job_id, status, house_no, village, subdistrict, district, province, postcode) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_employee = mysqli_prepare($conn, $query_employee);
        mysqli_stmt_bind_param($stmt_employee, "sssssssisssssss", $employee_id, $username, $hashedPassword, $fname, $lname, $birthdate, $gender, $jobpositionId, $status, $house_no, $village, $subdistrict, $district, $province, $postcode);
        $result_employee = mysqli_stmt_execute($stmt_employee);
        if ($result_employee) {
            $_SESSION['success_message'] = "Employee added successfully!";

        } else {
            $_SESSION['error_message'] = "Error adding employee: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt_employee);
        mysqli_close($conn);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        $_SESSION['error_message'] = "Please fill in all required fields.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Permission</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="unnamed.png">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
</head>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f4f4;
        margin-left: auto;
        box-sizing: border-box;
        max-width: 70%;
    }

    .container {
        width: 80%;
        /* Adjust the width based on your design preferences */
        margin: 50px auto;
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        color: #333;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        margin-bottom: 8px;
    }

    input,
    select {
        padding: 10px;
        margin-bottom: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
        width: 100%;
        /* Make inputs and selects take full width */
    }

    input[type="submit"] {
        background-color: #4caf50;
        color: #fff;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }

    .success_message,
    .error_message {
        margin-top: 10px;
        /* Add some space between messages and form elements */
    }

    /* Adjustments for small screens */
    @media (max-width: 768px) {
        .container {
            width: 90%;
            /* Adjust width for small screens */
        }

        form {
            max-width: 100%;
            /* Ensure form takes full width on small screens */
        }
    }
</style>
<?php include ('menuli.php') ?>

<body>
    <div id="content">
        <div class="container">
            <?php if (isset($_SESSION['success_message']) || isset($_SESSION['error_message'])): ?>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        <?php if (isset($_SESSION['success_message'])): ?>
                            Swal.fire({
                                title: 'Success!',
                                text: '<?php echo $_SESSION['success_message']; ?>',
                                icon: 'success',
                                showConfirmButton: false,
                                timer: 3000 // 3 seconds
                            }).then(() => {
                                <?php unset($_SESSION['success_message']); ?>
                            });
                        <?php endif; ?>

                        <?php if (isset($_SESSION['error_message'])): ?>
                            Swal.fire({
                                title: 'Error!',
                                text: '<?php echo $_SESSION['error_message']; ?>',
                                icon: 'error',
                                showConfirmButton: false,
                                timer: 3000 // 3 seconds
                            }).then(() => {
                                <?php unset($_SESSION['error_message']); ?>
                            });
                        <?php endif; ?>
                    });
                </script>
            <?php endif; ?>
            <h2>Add Employee</h2>
            <form id="employeeForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                <!-- Employee Information -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-6">
                            <label for="username">Username:</label>
                            <input type="text" name="username" id="usernameInput" required>
                            <div class="feedback-message" id="usernameFeedback"></div>
                        </div>
                        <div class="col-6">
                            <label for="password">Password:</label>
                            <input type="password" name="password" id="passwordInput" required>
                            <div class="feedback-message" id="passwordFeedback"></div>
                        </div>
                        <div class="col-6">
                            <label for="firstname">First Name:</label>
                            <input type="text" name="firstname" id="fnameInput" required>
                            <div class="feedback-message" id="fnameFeedback"></div>
                        </div>
                        <div class="col-6">
                            <label for="lastname">Last Name:</label>
                            <input type="text" name="lastname" id="lnameInput" required>
                            <div class="feedback-message" id="lnameFeedback"></div>
                        </div>
                        <div class="col-6">
                            <label for="birthdate">Birthdate:</label>
                            <input type="date" name="birthdate" required>
                        </div>
                        <div class="col-6">
                            <label for="gender">Gender:</label>
                            <select name="gender" required>
                                <option value="M">Male</option>
                                <option value="F">Female</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="jobpositionSelect">Job Position:</label>

                            <select name="jobposition" id="jobpositionSelect">
                                <option value="" style="color: #555;">Select Job Position</option>
                                <!-- Options will be dynamically loaded using AJAX -->
                            </select>
                        </div>

                        <div class="col-6">
                            <label for="house_no">House Number:</label>
                            <input type="text" name="house_no" required>
                        </div>
                        <div class="col-6">
                            <label for="village">Village:</label>
                            <input type="text" name="village" required>
                        </div>
                        <!-- Address Information -->
                        <div class="col-6">
                            <!-- Select for Province -->
                            <label for="provinceSelect" required>Province:</label>
                            <select name="provinceSelect" id="provinceSelect" onchange="loadDistricts()">
                                <!-- Options will be dynamically loaded using AJAX -->
                            </select>
                        </div>
                        <div class="col-6">
                            <!-- Select for District (Amphures) -->
                            <label for="districtSelect" required>District (Amphures):</label>
                            <select name="districtSelect" id="districtSelect"
                                onchange="loadAmphures(); updatePostcode()">
                                <!-- Options will be dynamically loaded using AJAX -->
                            </select>
                        </div>
                        <div class="col-6">
                            <!-- Select for Subdistrict -->
                            <label for="amphureSelect" required>Subdistrict:</label>
                            <select name="amphureSelect" id="amphureSelect" onchange="loadSubdistrict()">
                                <!-- Options will be dynamically loaded using AJAX -->
                            </select>
                        </div>

                        <input type="hidden" name="subdistrict" id="subdistrictInput">
                        <input type="hidden" name="district" id="districtInput">
                        <input type="hidden" name="province" id="provinceInput">
                        <div class="col-12">
                            <!-- Postcode -->
                            <label for="postcode">Postcode:</label>
                            <input type="text" name="postcode" id="postcode" required readonly>
                            <div class="text-center"><input id="addEmployeeButton" type="submit" value="Add Employee"
                                    class="w-25 mt-2"></div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        $(document).ready(function () {
            // Load options for Job Positions on page load
            loadOptions('jobpositionSelect', 'load_jobpositions.php');

            // Function to load options
            function loadOptions(elementId, endpoint) {
                // Fetch job positions dynamically and update the select element
                $.ajax({
                    type: 'GET',
                    url: endpoint,
                    dataType: 'json',
                    success: function (response) {
                        const selectElement = $('#' + elementId);
                        const addEmployeeButton = $('#addEmployeeButton');
                        const selectedValue = selectElement.val(); // Store the selected value

                        selectElement.empty(); // Clear existing options

                        // Add a placeholder option
                        selectElement.append('<option value="" style="color: #555;">Select Job Position</option>');

                        // Add new options
                        response.forEach(option => {
                            const optionElement = $('<option>', {
                                value: option.id,
                                text: option.position // Use the job position text directly
                            });

                            // Set text color to a visible color
                            optionElement.css('color', '#333');

                            selectElement.append(optionElement);
                        });

                        // Restore the selected value
                        selectElement.val(selectedValue);

                        // Disable the button if the job position is not selected
                        if (!selectedValue) {
                            addEmployeeButton.prop('disabled', true);
                            addEmployeeButton.css('background-color', 'gray');
                        } else {
                            addEmployeeButton.prop('disabled', false);
                            addEmployeeButton.css('background-color', 'green');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.log('Error loading job positions:', error);
                    }
                });

                // Event listener for change in the job position select
                selectElement.on('change', function () {
                    const selectedValue = $(this).val();
                    const addEmployeeButton = $('#addEmployeeButton');

                    // Disable the button if the job position is not selected
                    if (!selectedValue) {
                        addEmployeeButton.prop('disabled', true);
                        addEmployeeButton.css('background-color', 'gray');
                    } else {
                        addEmployeeButton.prop('disabled', false);
                        addEmployeeButton.css('background-color', 'green');
                    }
                });
            }
        });
    </script>

    <script>
        $(document).ready(function () {
            const usernameInput = $('#usernameInput');
            const passwordInput = $('#passwordInput');
            const fnameInput = $('#fnameInput');
            const lnameInput = $('#lnameInput');
            const addEmployeeButton = $('#addEmployeeButton');

            const usernameFeedback = $('#usernameFeedback');
            const passwordFeedback = $('#passwordFeedback');
            const fnameFeedback = $('#fnameFeedback');
            const lnameFeedback = $('#lnameFeedback');

            function validateUsernameLength(username) {
                return username.length >= 5 && username.length <= 10;
            }

            function validatePasswordLength(password) {
                return password.length >= 8 && password.length <= 12;
            }

            function updateFeedback(element, isValid, message) {
                element.text(isValid ? '' : message);
                element.css('color', isValid ? 'green' : 'red');
            }

            function updateButtonState() {
                const isUsernameValid = validateUsernameLength(usernameInput.val().trim());
                const isPasswordValid = validatePasswordLength(passwordInput.val().trim());

                updateFeedback(usernameFeedback, isUsernameValid, 'Username must be 5-7 characters.');
                updateFeedback(passwordFeedback, isPasswordValid, 'Password must be 8-12 characters.');

                const isFnameValid = fnameInput.val().trim().length > 0; // Add more specific validation if needed
                const isLnameValid = lnameInput.val().trim().length > 0; // Add more specific validation if needed

                const isFormValid = isUsernameValid && isPasswordValid && isFnameValid && isLnameValid;

                addEmployeeButton.prop('disabled', !isFormValid);
            }

            // Attach event listeners for input validation
            usernameInput.on('input', function () {
                usernameFeedback.show(); // Show feedback when typing
                updateButtonState();
            });

            passwordInput.on('input', function () {
                passwordFeedback.show(); // Show feedback when typing
                updateButtonState();
            });

            fnameInput.on('input', function () {
                fnameFeedback.show(); // Show feedback when typing
                updateButtonState();
            });

            lnameInput.on('input', function () {
                lnameFeedback.show(); // Show feedback when typing
                updateButtonState();
            });
        });
    </script>


    <script>
        $(document).ready(function () {
            const usernameInput = $('#usernameInput');
            const feedbackMessage = $('#usernameFeedback');
            const addEmployeeButton = $('#addEmployeeButton');

            usernameInput.on('input', function () {
                const username = $(this).val().trim();

                if (username !== '') {
                    // Send an asynchronous request to check if the username is already in use
                    $.ajax({
                        type: 'GET',
                        url: `check_empname.php?username=${encodeURIComponent(username)}`,
                        dataType: 'json',
                        success: function (response) {
                            if (response.exists) {
                                feedbackMessage.text('Username is already in use.');
                                addEmployeeButton.css('background-color', 'gray');
                                feedbackMessage.css('color', 'red');
                                addEmployeeButton.prop('disabled', true);
                            } else {
                                feedbackMessage.text('');
                                addEmployeeButton.css('background-color', 'green');
                                addEmployeeButton.prop('disabled', false);
                            }
                        },
                        error: function () {
                            feedbackMessage.text('Error checking username.');
                            feedbackMessage.css('color', 'red');
                            addEmployeeButton.prop('disabled', true);
                            addEmployeeButton.css('background-color', 'gray');
                        }
                    });
                } else {
                    feedbackMessage.text('');
                    addEmployeeButton.css('background-color', 'green');
                    addEmployeeButton.prop('disabled', false);
                }
            });
        });

    </script>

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
	<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="color: black; ">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">ออกจากระบบ</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">คุณต้องการออกจากระบบไช่หรือไม่</div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" type="button" data-dismiss="modal">ยกเลิก</button>
                        <a class="btn btn-primary" href="logout.php">ไช่</a>
                    </div>
                </div>
            </div>
        </div>
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>