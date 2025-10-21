<?php
require_once "connection.php";
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $username = $_POST["username"];
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $oldusername = $_POST['oldusername'];
    $user_check_query = "SELECT * FROM user WHERE username = '$username' AND username <> '$oldusername'";
    $result1 = $conn->query($user_check_query);

    if ($result1->num_rows > 0) {
        $_SESSION['error_message'] = "Username ซ้ำ!!";
        header("Location: edit_user.php?id=$id");
        exit();
    } else {
        if (!empty($_POST["password"])) {
            $password = $_POST["password"];
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE user SET username='$username', password='$hashedPassword', firstname='$firstname', lastname='$lastname' WHERE id=$id";
            if (mysqli_query($conn, $sql)) {
                $_SESSION['success_message'] = "User edited successfully";
                header("Location: userdisplay.php");
                exit();
            } else {
                $_SESSION['error_message'] = "Error editing user";
                header("Location: edit_user.php?id=$id");
                exit();
            }
        } else {
            if (!empty($_POST["username"]) && !empty($_POST["firstname"]) && !empty($_POST["lastname"])) {
                $sql1 = "UPDATE user SET username='$username', firstname='$firstname', lastname='$lastname' WHERE id=$id";
                if (mysqli_query($conn, $sql1)) {
                    $_SESSION['success_message'] = "User edited successfully";
                    header("Location: userdisplay.php");
                    exit();
                } else {
                    $_SESSION['error_message'] = "Error editing user";
                    header("Location: edit_user.php?id=$id");
                    exit();
                }
            } else {
                $_SESSION['error_message'] = "Error editing user. Please fill in all fields.";
                header("Location: edit_user.php?id=$id");
                exit();
            }
        }
    }
}
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "SELECT * FROM user WHERE id=$id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
    } else {
        echo "User not found.";
        exit();
    }
} else {
    echo "Invalid user ID.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</head>

<body id="page-top">
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">

                    <h1 class="h3 mb-4 text-gray-800">Edit User</h1>

                    <form class="user" method="post" action="">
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
                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                        <input type="hidden" name="oldusername" value="<?php echo $user['username']; ?>">
                        <div class="form-group">
                            <input type="text" class="form-control form-control-user" name="username"
                                placeholder="Username" value="<?php echo $user['username']; ?>">
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control form-control-user" name="password"
                                placeholder="New Password">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control form-control-user" name="firstname"
                                placeholder="First Name" value="<?php echo $user['firstname']; ?>">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control form-control-user" name="lastname"
                                placeholder="Last Name" value="<?php echo $user['lastname']; ?>">
                        </div>

                        <button type="submit" class="btn btn-primary btn-user btn-block">
                            Save
                        </button>
                    </form>

                </div>

            </div>

            <!-- ... Footer code (SB Admin 2) ... -->
        </div>

    </div>

    <!-- Bootstrap CSS -->
    <link href="path/to/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="path/to/jquery/jquery.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="path/to/bootstrap/js/bootstrap.min.js"></script>

</body>

</html>