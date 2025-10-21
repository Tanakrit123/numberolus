<?php
session_start();
include 'connection.php';
if (isset($_POST['update_types'])) {
    $id = $_POST['id'];
    if (isset($_POST['types_name'])) {
        $types_name = $_POST['types_name'];
        $updateSql = "UPDATE types SET types_name = '$types_name' WHERE id = $id";
        if ($conn->query($updateSql) === true) {
            $_SESSION['success_message'] = "Type updated successfully.";
            header("location: typeManage.php");
            exit;
        } else {
            $_SESSION['error_message'] = "Error updating type: " . $conn->error;
            header("location: typeManage.php");
            exit;
        }
    } else {
        $_SESSION['error_message'] = "ใส่ให้ครบทุกช่อง";
    }
}
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $selectSql = "SELECT * FROM types WHERE id = $id";
    $result = $conn->query($selectSql);
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $types_name = $row['types_name'];
    } else {
        $_SESSION['error_message'] = "Type not found.";
        header("location: typeManage.php");
        exit;
    }
} else {
    $_SESSION['error_message'] = "Type ID is missing.";
    header("location: typeManage.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Type</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-wrench"></i>
                </div>
                <div class="sidebar-brand-text mx-3">ADMINISTRATION</div>
            </a>
            <hr class="sidebar-divider my-0">
            <?php include ('menuli.php'); ?>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Edit Type</h1>
                    <form method="post">
                        <div class="form-group">
                            <label for="types_name">Type Name</label>
                            <input type='hidden' name='id' value="<?php echo $id; ?>">
                            <input type="text" class="form-control" name="types_name" value="<?php echo $types_name; ?>"
                                required>
                        </div>
                        <button type="submit" name="update_types" class="btn btn-primary">Update Type</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>

</html>