<?php
session_start();
require_once "connection.php";

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email = $_POST['email'];
    $birthdate = $_POST['birthdate'];
    $regisdate = date('Y-m-d'); // Current date

    // Validate username length
    if (strlen($username) < 5 || strlen($username) > 12) {
        $_SESSION['error_message'] = "Username must be 5-12 characters.";
        header("Location: register.php");
        exit();
    }

    // Validate password length
    if (strlen($password) < 7 || strlen($password) > 12) {
        $_SESSION['error_message'] = "Password must be 7-12 characters.";
        header("Location: register.php");
        exit();
    }

    // Check if password and repeat_password match
    $repeatPassword = $_POST['repeat_password'];
    if ($password !== $repeatPassword) {
        $_SESSION['error_message'] = "Passwords do not match.";
        header("Location: register.php");
        exit();
    }

    // Check if the username is already taken
    $user_check_query = "SELECT * FROM user WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $user_check_query);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $_SESSION['error_message'] = "Username is already taken.";
        header("Location: register.php");
        exit();
    }

    // Check if the email is already taken
    $email_check_query = "SELECT * FROM user WHERE email = '$email' LIMIT 1";
    $result_email = mysqli_query($conn, $email_check_query);
    $email_user = mysqli_fetch_assoc($result_email);

    if ($email_user) {
        $_SESSION['error_message'] = "Email is already taken.";
        header("Location: register.php");
        exit();
    }

    // Insert user into the user table with current date
    $query = "INSERT INTO user (username, password, firstname, lastname, email, birthdate, regisdate)
    VALUES ('$username', '$hashedPassword', '$firstname', '$lastname', '$email', '$birthdate', '$regisdate')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // Redirect to loginpage.php if the user is successfully inserted
		 $_SESSION['success_message'] = "Registration successful. You can now log in.";
		header("Location: loginpage.php");
    
        exit();
    } else {
        // Handle the case where the insertion fails
        $_SESSION['error_message'] = "Error inserting user into the database.";
        header("Location: register.php");
        exit();
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>SB Admin 2 - Register</title>
    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-primary">
    <div class="container">
        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-5 d-none d-lg-block" style="margin:auto;">
                        <img src="ICON\LOGO2.jpg" alt="">
                    </div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">สร้างบัญชี</h1>
                            </div>
                            <div class="text-danger"><!-- Display error messages -->
                               <?php
								if (isset($_SESSION['success_message'])) {
    echo '<p style="color: green;">' . $_SESSION['success_message'] . '</p>';
    unset($_SESSION['success_message']); // Remove success message from session
}
if (isset($_SESSION['error_message'])) {
    echo '<div class="alert-danger">' . $_SESSION['error_message'] . '</div>';
    unset($_SESSION['error_message']); // Clear the error message
    $disableSubmitButton = true; // Set the flag to disable the submit button
} else {
    $disableSubmitButton = false; // Default: enable the submit button
}
?>
                                <!-- End error message display --></div>
                            <form class="user" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user" name="firstname" id="firstname" placeholder="First Name" required>
                                    <span id="firstnameError" class="text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user" name="lastname" id="lastname" placeholder="Last Name" required>
                                    <span id="lastnameError" class="text-danger"></span>
                                </div>
                                
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user" name="username" id="username" placeholder="Username" required>
                                    <span id="usernameError" class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control form-control-user" name="email" id="email" placeholder="Email Address" required>
                                    <span id="emailError" class="text-danger"></span>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <input id="password" type="password" class="form-control form-control-user" name="password" placeholder="Password 7-12 " required>
                                    </div>
                                    <div class="col-sm-6">
                                        <input id="repeat_password" type="password" class="form-control form-control-user" name="repeat_password" placeholder="Repeat Password" required>
                                    </div> <span id="repeatPasswordError" class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="birthdate">วันเกิด</label>
                                    <input type="date" class="form-control" id="birthdate" name="birthdate" required>
                                </div>
                                <button id="registerButton" type="submit" name="submit" class="btn btn-primary btn-user btn-block">
                                    สมัคร
                                </button>
                            </form>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="forgotpassword.php">ลืมรหัสผ่าน</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="login.php">มีบัญชีอยู่แล้วไช่หรือไม่?</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="index.php">กลับสู่เว็ปไซต์</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
</body>

  
</body>
<!-- Add this script to your HTML -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Add this script to your HTML -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
       
        // Function to check if the input contains valid characters for a name
        function isValidNameInput(value) {
            // Use a regular expression to check if the value contains only valid characters
            var pattern = /^[a-zA-Zก-๙]+$/;
            return pattern.test(value);
        }
      var passwordTimeout;

    $('#password, #repeat_password').on('input', function () {
        clearTimeout(passwordTimeout);

        // Wait for 500 milliseconds after the user stops typing
        passwordTimeout = setTimeout(function () {
            var passwordValue = $('#password').val();
            var repeatPasswordValue = $('#repeat_password').val();

            // Check if passwords match
            var passwordsMatch = passwordValue === repeatPasswordValue;

            // Update error message
            $('#repeatPasswordError').text(passwordsMatch ? '' : 'Passwords do not match.');

            // Enable/disable submit button based on password matching
            $('#registerButton').prop('disabled', !passwordsMatch);
        }, 500);
    });
        // Function to check for duplicates using AJAX
        function checkDuplicate(field, value) {
            $.ajax({
                type: "POST",
                url: "backend.php",
                data: { check_duplicate: true, field: field, value: value },
                dataType: "json",
                success: function (response) {
                    if (response.status === 'duplicate') {
                        $('#' + response.field + 'Error').text(field.charAt(0).toUpperCase() + field.slice(1) + ' ถูกใช้งานแล้ว!!!');
                        $('#registerButton').prop('disabled', true); // Disable the submit button
                    } else {
                        $('#' + field + 'Error').text('');
                        // Check if there are no validation errors for first name, last name, and username
                        if ($('#firstnameError').text() === '' && $('#lastnameError').text() === '' && $('#usernameError').text() === '') {
                            $('#registerButton').prop('disabled', false); // Enable the submit button
                        }
                    }
                }
            });
        }

        // Event handler for first name input
        $('#firstname').on('input', function () {
            var firstNameValue = $(this).val();
            var errorMessage = isValidNameInput(firstNameValue) ? '' : 'ตัวอักษรเท่านั้น!!!';
            $('#firstnameError').text(errorMessage);
            // Check if there are no validation errors for last name and username
            if ($('#lastnameError').text() === '' && $('#usernameError').text() === '') {
                $('#registerButton').prop('disabled', errorMessage !== '' || $('#lastnameError').text() !== '' || $('#usernameError').text() !== ''); // Disable the submit button if there is an error
            }
        });

        // Event handler for last name input
        $('#lastname').on('input', function () {
            var lastNameValue = $(this).val();
            var errorMessage = isValidNameInput(lastNameValue) ? '' : 'ตัวอักษรเท่านั้น!!!';
            $('#lastnameError').text(errorMessage);
            // Check if there are no validation errors for first name and username
            if ($('#firstnameError').text() === '' && $('#usernameError').text() === '') {
                $('#registerButton').prop('disabled', errorMessage !== '' || $('#firstnameError').text() !== '' || $('#usernameError').text() !== ''); // Disable the submit button if there is an error
            }
        });

        // Event handler for username input
        $('#username').on('input', function () {
            var usernameValue = $(this).val();
            var isValidLength = usernameValue.length >= 5 && usernameValue.length <= 12;
            var errorMessage = isValidLength ? '' : 'Username must be 5-12 characters.';
            $('#usernameError').text(errorMessage);
            // Check if there are no validation errors for first name, last name, and email
            if ($('#firstnameError').text() === '' && $('#lastnameError').text() === '' && $('#emailError').text() === '') {
                $('#registerButton').prop('disabled', errorMessage !== '' || $('#firstnameError').text() !== '' || $('#lastnameError').text() !== '' || $('#emailError').text() !== ''); // Disable the submit button if there is an error
            }
            // Check for duplicates if the username length is valid
            if (isValidLength) {
                checkDuplicate('username', usernameValue);
            }
        });

        // Event handler for checking duplicates on email input
        var emailTimeout;
        $('#email').on('input', function () {
    clearTimeout(emailTimeout);

    var emailValue = $(this).val();

    // Check for duplicates if the email length is valid
    if (emailValue.length > 0) {
        // Wait for 500 milliseconds after the user stops typing
        emailTimeout = setTimeout(function () {
            checkDuplicate('email', emailValue);
        }, 500);
    }
});

        // Other parts of your JavaScript code...

        // Timeout function to clear session messages after 2 seconds
        setTimeout(function () {
            $('.alert').fadeOut('slow', function () {
                $(this).remove();
            });
        }, 2000);
    });
</script>




</html>