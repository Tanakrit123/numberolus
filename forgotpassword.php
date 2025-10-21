<?php
require_once "PHPMailer/PHPMailer.php";
require_once "PHPMailer/SMTP.php";
require_once "PHPMailer/Exception.php";
use PHPMailer\PHPMailer\PHPMailer;
session_start();
require_once "connection.php";

// Initialize the error message variable
$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if the email exists in the user table
    $checkEmailQuery = "SELECT * FROM user WHERE email = '$email'";
    $result = mysqli_query($conn, $checkEmailQuery);

    if (mysqli_num_rows($result) > 0) {
        // Check if there's an existing request within the last minute
        $oneMinuteAgo = time() - 60; // One minute ago
        $existingRequestQuery = "SELECT timestamp FROM password_reset_requests WHERE email = '$email' ORDER BY timestamp DESC LIMIT 1";
        $existingRequestResult = mysqli_query($conn, $existingRequestQuery);
        $lastRequest = mysqli_fetch_assoc($existingRequestResult);

        if (!$lastRequest || $lastRequest['timestamp'] < $oneMinuteAgo) {
            // Generate a unique token
            $token = bin2hex(random_bytes(32));

            // Store the token and user_id in the password_reset_requests table
            $userRow = mysqli_fetch_assoc($result);
            $userId = $userRow['id'];

            $timestamp = time(); // Current timestamp

            $insertTokenQuery = "INSERT INTO password_reset_requests (user_id, email, token, timestamp) VALUES ('$userId', '$email', '$token', '$timestamp')";
            if (mysqli_query($conn, $insertTokenQuery)) {
                // Send an email with a link containing the token
                $resetLink = "https://www.numberplus.shop/resetpassword.php?token=$token";
                $emailSubject = "Password Reset";
                $emailBody = "To reset your password, click on the following link: $resetLink";

                // Configure the PHPMailer
                $mail = new PHPMailer();
                $mail->isSMTP();
                $mail->Host = "smtp.gmail.com"; // Use your email provider's SMTP server
                $mail->SMTPAuth = true;
                $mail->Username = ""; // Enter your email address
                $mail->Password = ""; // Enter your email password
                $mail->Port = 465;
                $mail->SMTPSecure = "ssl";
                $mail->isHTML(true);
                $mail->setFrom("", "Luckyphonenumber");
                $mail->addAddress($email); // Send to the user's email
                $mail->Subject = $emailSubject;
                $mail->Body = $emailBody;

                if ($mail->send()) {
                    $successMessage = "ส่งอีเมลสำเร็จ กรุณาตรวจสอบอีเมลของท่าน";
                } else {
                    $errorMessage = "เกิดข้อผิดพลาด: " . $mail->ErrorInfo;
                }
            } else {
                $errorMessage = "Error inserting token into the database: " . mysqli_error($conn);
            }
        } else {
            $errorMessage = "รอ 1 นาที เนืองจากท่านพึ่งส่งไปเมื่อไม่นานมานี้";
        }
    } else {
        $errorMessage = "ไม่พบอีเมลที่ไช้สมัคร";
    }
}

$thirtyMinutesAgo = time() - 1800; // 30 minutes ago
$deleteOldRequestsQuery = "DELETE FROM password_reset_requests WHERE timestamp < $thirtyMinutesAgo";
if (mysqli_query($conn, $deleteOldRequestsQuery)) {
    // Optionally, you can log or echo a message indicating that old requests have been deleted.
} else {
    // Handle any errors that might occur during the deletion process.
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
                           
                            <div class="col-lg-6" style="margin: auto;">
                           
                                <div class="p-5">
                                <?php
        if (!empty($errorMessage)) {
            echo '<p class="error-message">' . $errorMessage . '</p>';
        }
        
        if (!empty($successMessage)) {
            echo '<p class="success-message">' . $successMessage . '</p>';
        }
        ?>
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-2">ลืมรหัสผ่าน</h1>
                                        <p class="mb-4">
เราเข้าใจแล้ว สิ่งต่างๆ เกิดขึ้น เพียงกรอกที่อยู่อีเมลของคุณด้านล่าง
                                            และเราจะส่งลิงก์เพื่อรีเซ็ตรหัสผ่านให้คุณ!</p>
                                    </div>
                                    <form class="user" method="post">
                                        <div class="form-group">
                                            <input type="email" class="form-control form-control-user"
                                                id="exampleInputEmail"  aria-describedby="emailHelp"
                                                placeholder="กรอกอีเมล..."name="email" required>
                                                <input style="margin-top: 20px;" class="btn btn-primary btn-user btn-block" type="submit" value="รีเซ็ท">
                                        </div>
                                        
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="register.php">สร้างบัญชี!</a>
                                    </div>
                                    <div class="text-center">
                                        <a class="small" href="index.php">มีบัญชีอยู่แล้วไช่หรือไม่?</a>
                                    </div>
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

</body>

</html>