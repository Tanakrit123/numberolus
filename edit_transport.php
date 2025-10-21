<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</head>

<body id="page-top">
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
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
                <div class="container mt-2">
                    <?php
                    require_once "connection.php";
                    if (isset($_GET['id'])) {
                        $id = $_GET['id'];
                        $query = "SELECT * FROM transport WHERE id = $id";
                        $result = mysqli_query($conn, $query);

                        if (mysqli_num_rows($result) > 0) {
                            $row = mysqli_fetch_assoc($result);
                            $transportname = $row['transportname'];
                            $price = $row['price'];
                            echo "<h2>Edit Transport Provider</h2>";
                            echo "<form method='post' action='update_transport.php'>";
                            echo "<input type='hidden' name='id' value='$id'>";
                            echo "<div class='form-group'>";
                            echo "<label for='transportname'>Transport Provider Name:</label>";
                            echo "<input type='text' class='form-control' name='transportname' value='$transportname' required>";
                            echo "</div>";
                            echo "<div class='form-group'>";
                            echo "<label for='price'>Price:</label>";
                            echo "<input type='number' class='form-control' name='price' value='$price' required>";
                            echo "</div>";
                            echo "<a href='transportManage.php' class='btn btn-warning mx-2'>Back</a>";
                            echo "<button type='submit' name='updateTransport' class='btn btn-primary'>Update Transport</button>";
                            echo "</form>";
                        } else {
                            echo "Transport provider not found.";
                        }
                    } else {
                        echo "Invalid request.";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>