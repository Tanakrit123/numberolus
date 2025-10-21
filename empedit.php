<?php
include('connection.php');
session_start();

if (isset($_GET['id'])) {
    $employeeId = $_GET['id'];
    $query = "SELECT * FROM employee WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $employeeId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $employee = $result->fetch_assoc();
        // Assign employee data to variables
        $houseNo = $employee['house_no'];
        $village = $employee['village'];
        $subdistrict = $employee['subdistrict'];
        $district = $employee['district'];
        $province = $employee['province'];
        $postcode = $employee['postcode'];
    } else {
        die('Employee not found.');
    }
} else {
    header('Location: empdisplay.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the current values from the database
    $currentEmployeeQuery = "SELECT * FROM employee WHERE id = ?";
    $stmt = $conn->prepare($currentEmployeeQuery);
    $stmt->bind_param("s", $employeeId);
    $stmt->execute();
    $currentEmployeeResult = $stmt->get_result();
    $currentEmployee = $currentEmployeeResult->fetch_assoc();

    // Check if the values have changed
    $usernameChanged = $currentEmployee['username'] !== $_POST['username'];
    $passwordChanged = $currentEmployee['password'] !== $_POST['password'];
    $firstnameChanged = $currentEmployee['firstname'] !== $_POST['firstname'];
    $lastnameChanged = $currentEmployee['lastname'] !== $_POST['lastname'];
    $birthdateChanged = $currentEmployee['birthdate'] !== $_POST['birthdate'];
    $genderChanged = $currentEmployee['gender'] !== $_POST['gender'];
    $jobIdChanged = $currentEmployee['Job_id'] !== $_POST['job_id'];
    $houseNoChanged = $currentEmployee['house_no'] !== $_POST['house_no'];
    $villageChanged = $currentEmployee['village'] !== $_POST['village'];
    $subdistrictChanged = isset($_POST['subdistrict']) && $_POST['subdistrict'] !== $currentEmployee['subdistrict'];
    $districtChanged = isset($_POST['district']) && $_POST['district'] !== $currentEmployee['district'];
    $postcodeChanged = $currentEmployee['postcode'] !== $_POST['postcode'];

    // Check if province selector value matches the province column value and if it's changed
    $provinceChanged = isset($_POST['province']) && $_POST['province'] !== $currentEmployee['province'];

    // Check if any of the address selectors have changed
    $addressSelectorsChanged = $subdistrictChanged || $districtChanged || $postcodeChanged;

    // Proceed with the update if any value has changed or if province has changed
    if ($usernameChanged || $passwordChanged || $firstnameChanged || $lastnameChanged ||
        $birthdateChanged || $genderChanged || $jobIdChanged || $houseNoChanged ||
        $villageChanged || $subdistrictChanged || $districtChanged || $postcodeChanged ||
        $provinceChanged || $addressSelectorsChanged) {

        // Hash the password before storing it in the database
        $hashedPassword = hash('sha256', $_POST['password']);

        // Prepare and execute the update query
        $updateQuery = "UPDATE employee SET 
            username = ?,
            password = ?,
            firstname = ?,
            lastname = ?,
            birthdate = ?,
            gender = ?,
            Job_id = ?,
            house_no = ?,
            village = ?,
            subdistrict = ?,
            district = ?,
            province = ?,
            postcode = ?
            WHERE id = ?";

        $stmt = $conn->prepare($updateQuery);

        // If the province has not changed, use the posted province ID
        $provinceId = $provinceChanged ? $_POST['province'] : $currentEmployee['province'];

        // If address selectors haven't changed, use the current values from the database
        $subdistrictValue = $addressSelectorsChanged ? $_POST['subdistrict'] : $currentEmployee['subdistrict'];
        $districtValue = $addressSelectorsChanged ? $_POST['district'] : $currentEmployee['district'];
        $provinceValue = $addressSelectorsChanged ? $provinceId : $currentEmployee['province'];
        $postcodeValue = $addressSelectorsChanged ? $_POST['postcode'] : $currentEmployee['postcode'];

        // Bind parameters and execute the update query
        $stmt->bind_param("ssssssisssssss", $_POST['username'], $hashedPassword, $_POST['firstname'], $_POST['lastname'], $_POST['birthdate'], $_POST['gender'], $_POST['job_id'], $_POST['house_no'], $_POST['village'], $subdistrictValue, $districtValue, $provinceValue, $postcodeValue, $employeeId);
        $stmt->execute();

        // Check if the update was successful
        if ($stmt->affected_rows === 1) {
            $_SESSION['success_message'] = "Employee edited successfully!";
            header('Location: empdisplay.php');
            exit();
        } else {
            $_SESSION['error_message'] = "Error editing employee ";
            die ('Error updating employee data: ' . $conn->error);
        }
    } else {
        // If no changes were made, redirect back to empdisplay.php
        header('Location: empdisplay.php');
        exit();
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <!-- Add your CSS styles or link to an external stylesheet -->
    <!-- Add the necessary styles for your form -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

</head>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    h2 {
        text-align: center;
        color: #333;
    }

    form {
        width: 50%;
        margin: auto;
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        margin-top: 50px;
    }

    label {
        margin-bottom: 8px;
        display: block;
    }

    input,
    select {
        padding: 10px;
        margin-bottom: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
        width: calc(100% - 22px);
        /* Adjust width for the input/select element */
    }

    input[type="submit"] {
        background-color: #4e73df;
        color: #fff;
        cursor: pointer;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        display: inline-block;
    }

    input[type="submit"]:hover {
        background-color: #375a7f;
    }
</style>

<body>
<?php ?>
    <h2>Edit Employee</h2>
    
    <form action="empedit.php?id=<?php echo $employeeId; ?>" method="post">
        <!-- Display existing employee data in the form -->
        <label for="username">Username:</label>
        <input type="text" name="username" value="<?php echo $employee['username']; ?>" required>
        <label for="password">Password:</label>
<input type="password" name="password" value="<?php echo htmlspecialchars($employee['password']); ?>" required>

        <label for="firstname">First Name:</label>
        <input type="text" name="firstname" value="<?php echo $employee['firstname']; ?>" required>

        <label for="lastname">Last Name:</label>
        <input type="text" name="lastname" value="<?php echo $employee['lastname']; ?>" required>

        <label for="birthdate">Birthdate:</label>
        <input type="date" name="birthdate" value="<?php echo $employee['birthdate']; ?>" required>

        <label for="gender">Gender:</label>
        <select name="gender" required>
            <option value="M" <?php echo $employee['gender'] === 'M' ? 'selected' : ''; ?>>Male</option>
            <option value="F" <?php echo $employee['gender'] === 'F' ? 'selected' : ''; ?>>Female</option>
        </select>

        <label for="job_id">Job Position:</label>
        <select name="job_id" required>
            <?php
            // Prepare a query to fetch job positions from the database
            $jobQuery = "SELECT id, position FROM jobposition";
            $jobResult = $conn->query($jobQuery);

            // Check if query was successful
            if ($jobResult) {
                // Loop through the results and create options for the select element
                while ($jobRow = $jobResult->fetch_assoc()) {
                    $selected = ($jobRow['id'] == $employee['Job_id']) ? 'selected' : '';
                    echo "<option value='{$jobRow['id']}' $selected>{$jobRow['position']}</option>";
                }
            }
            ?>
        </select>

        <label for="house_no">House Number:</label>
        <input type="text" name="house_no" value="<?php echo isset($houseNo) ? htmlspecialchars($houseNo) : ''; ?>" required>

        <label for="village">Village:</label>
        <input type="text" name="village" value="<?php echo isset($village) ? htmlspecialchars($village) : ''; ?>" required>
        <!-- Address Information -->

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

<input id="submitButton" type="submit" value="Update Employee">
</form>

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
</body>

</html>