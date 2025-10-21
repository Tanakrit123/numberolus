<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Login Page</title>
    <link rel="icon" href="unnamed.png">
    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</head>
<style>
    body {
        background-color: #111;
    }
</style>

<body>
    <div class="container">
        <!-- Outer Row -->
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0" style="height: 500px;border: solid 6px gold;">

                        <!-- Nested Row within Card Body -->
                        <div class="row" style="padding-top: 60px;">
                            <div class="col-lg-6 d-none d-lg-block" style="margin: auto;"><img
                                    style="width: inherit;margin:auto;" src="ICON\LOGO.png" alt=""></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center " style="background-color:bl;">
                                        <h1 class="h4 text-gray-900 mb-4">เข้าสู่ระบบ</h1>
                                    </div>
                                    <form action="login.php" id="loginForm" method="post">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user" name="username"
                                                placeholder="กรอกชื่อผู้ใช้" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user"
                                                name="password" placeholder="กรอกรหัสผ่าน" required>
                                        </div>
                                        <button class="btn btn-primary btn-user btn-block" type="submit"
                                            name="submit">เข้าสู่ระบบ</button>
                                        <hr>
                                        <div class="text-center">
                                            <a class="small" href="forgotpassword.php">ลืมรหัสผ่าน?</a>
                                        </div>
                                        <div class="text-center">
                                            <a class="small" href="register.php">สมัครสมาชิก!</a>
                                        </div>
                                        <div class="text-center">
                                            <a class="small" href="index.php">กลับสู่เว็ปไซต์</a>
                                        </div>
                                        <?php session_start();

                                        // Display success or error messages
                                        if (isset($_SESSION['success_message'])) {
                                            echo "<p style='color:green;' class='success_message'>{$_SESSION['success_message']}</p>";
                                            unset($_SESSION['success_message']);
                                        }

                                        if (isset($_SESSION['error_message'])) {
                                            echo "<p style='color:red;' class='error_message'>{$_SESSION['error_message']}</p>";
                                            unset($_SESSION['error_message']);
                                        }
                                        ?>
                                        <script>
                                            window.setTimeout(function () {
                                                document.querySelectorAll('.error_message, .success_message').forEach(function (message) {
                                                    message.style.display = 'none';
                                                });
                                            }, 3000);
                                        </script>
                                    </form>
                                    <script>
                                        $(document).ready(function () {
                                            $("#loginForm").submit(function (e) {
                                                e.preventDefault();

                                                let formUrl = $(this).attr("action");
                                                let reqMethod = $(this).attr("method");
                                                let formData = $(this).serialize();

                                                $.ajax({
                                                    url: formUrl,
                                                    type: reqMethod,
                                                    data: formData,
                                                    success: function (data) {
                                                        let result = JSON.parse(data);
                                                        if (result.status == "success") {
                                                            if (result.user) {
                                                                Swal.fire({
                                                                    icon: 'success',
                                                                    title: 'สำเร็จ!',
                                                                    text: result.msg,
                                                                    showConfirmButton: false,
                                                                    timer: 1500
                                                                }).then(function () {
                                                                    window.location.href = "index.php";
                                                                });
                                                            }
                                                            if (result.admin) {
                                                                Swal.fire({
                                                                    icon: 'success',
                                                                    title: 'สำเร็จ!',
                                                                    text: result.msg,
                                                                    showConfirmButton: false,
                                                                    timer: 1500
                                                                }).then(function () {
                                                                    window.location.href = "mainback.php";
                                                                });
                                                            }
                                                        } else {
                                                            console.log("Error", result)
                                                            Swal.fire("ล้มเหลว!", result.msg, result.status);
                                                        }

                                                    }
                                                })
                                            })
                                        });



                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript -->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <!-- Custom scripts for all pages -->
    <script src="js/sb-admin-2.min.js"></script>
</body>

</html>