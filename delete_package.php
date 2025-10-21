<?php
session_start();
require_once ('connection.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm_delete'])) {
        $packageIdToDelete = $_POST['package_id'];
        $productCheckQuery = "SELECT COUNT(*) as productCount FROM product WHERE pacid = $packageIdToDelete";
        $productCheckResult = $conn->query($productCheckQuery);
        $productCount = $productCheckResult->fetch_assoc()['productCount'];

        if ($productCount > 0) {
            $_SESSION['error_message'] = "Error not Delete";
            header("Location:packageadder.php");
            exit();
        } else {
            $deleteQuery = "DELETE FROM package WHERE id = $packageIdToDelete";
            if (mysqli_query($conn, $deleteQuery)) {
                $_SESSION['success_message'] = "Package deleted successfully!";
                header("Location:packageadder.php");
                exit();
            } else {
                $_SESSION['error_message'] = "Failed to delete package: " . mysqli_error($conn);
                header("Location:packageadder.php");
                exit();
            }
        }
    }
}
?>