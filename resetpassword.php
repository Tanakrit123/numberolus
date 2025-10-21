<?php
session_start();
require_once "connection.php";

// Check if a token is provided in the URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Retrieve the password reset request using the provided token
    $query = "SELECT * FROM password_reset_requests WHERE token = '$token'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Password reset request found, allow the user to reset their password
        $resetRequest = mysqli_fetch_assoc($result);
        $userId = $resetRequest['user_id'];

        // Store the user ID in a session variable to identify the user during the password reset
        $_SESSION['reset_user_id'] = $userId;

        // Display the password reset form
        // Include form fields for the new password and password confirmation

        // Handle form submission to change the password
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $newPassword = mysqli_real_escape_string($conn, $_POST['newPassword']);
            $confirmPassword = mysqli_real_escape_string($conn, $_POST['confirmPassword']);

            if ($newPassword === $confirmPassword) {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                // Update the user's password in the user table
                $updatePasswordQuery = "UPDATE user SET password = '$hashedPassword' WHERE id = '$userId'";
                if (mysqli_query($conn, $updatePasswordQuery)) {
                    // Password updated successfully

                    // Delete the password reset request from the database
                    $deleteTokenQuery = "DELETE FROM password_reset_requests WHERE token = '$token'";
                    mysqli_query($conn, $deleteTokenQuery);

                    // Redirect to a login page or a password reset success page
                    header("Location: index.php");
                    exit();
                } else {
                    echo "เกิดข้อผิดพลาด: " . mysqli_error($conn);
                }
            } else {
                echo "รหัสทั้งสองช่องไม่ตรงกันกรุณาแก้ใข";
            }
        }
    } else {
        // Invalid or expired token
        echo "ลิงค์แก้ใขรหัสหมดอายุกรุณาทำการส่งอีกครั้ง";
    }
} else {
    echo "Token not provided in the URL.";
}
?>






<!DOCTYPE html>
<html lang="en" >

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Luckyphonenumber</title>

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

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block ">
                                <img src="ICON\LOGO.png" style="width: inherit; padding-top: 10%;">
                            </div>
                            <div class="col-lg-6">
                            <?php
        if (!empty($errorMessage)) {
            echo '<p class="error-message">' . $errorMessage . '</p>';
        }
        
        if (!empty($successMessage)) {
            echo '<p class="success-message">' . $successMessage . '</p>';
        }
        ?>
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-2">ตั้งค่ารหัสผ่านใหม่</h1>
                                      
                                    </div>
                                    <main>
    <h2 class="h4 text-gray-900 mb-2"></h2>
    <?php
    if (isset($_SESSION['reset_user_id'])) {
        echo '<form method="post" onsubmit="return checkPasswordsMatch();">';
        echo '<div class="form-group">';
        echo '<input type="password" name="newPassword" class="form-control" id="newPassword" placeholder="รหัสผ่านใหม่" required>';
        echo '</div>';
        echo '<div class="form-group">';
        echo '<input type="password" name="confirmPassword" class="form-control" id="confirmPassword" placeholder="ยืนยันรหัส" required>';
        echo '</div>';
        echo '<p id="passwordMatchMessage" class="text-danger"></p>';
        echo '<button type="submit" class="btn btn-primary">รีเซ็ทรหัสผ่าน</button>';
        echo '</form>';
    }
    ?>
</main>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
    <script>
      function checkPasswordsMatch() {
    var newPassword = document.getElementById("newPassword").value;
    var confirmPassword = document.getElementById("confirmPassword").value;
    var passwordMatchMessage = document.getElementById("passwordMatchMessage");

    if (newPassword !== confirmPassword) {
        passwordMatchMessage.textContent = "Passwords do not match. Please try again.";
        return false;
    } else if (newPassword.length < 7 || newPassword.length > 12) {
        passwordMatchMessage.textContent = "Password must be between 7 and 12 characters.";
        return false;
    } else {
        passwordMatchMessage.textContent = ""; // Clear the error message
        return true;
    }
}

    </script>
</body>

</html>