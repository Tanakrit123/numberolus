<?php
require_once "connection.php";
session_start();
if (isset($_POST['updateTransport'])) {
    $id = $_POST['id'];
    if (!empty($_POST['transportname']) && !empty($_POST['price'])) {
        $transportname = $_POST['transportname'];
        $price = $_POST['price'];
        $query = "UPDATE transport SET transportname = '$transportname', price = $price WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            $_SESSION['success_message'] = "อัพเดตสำเร็จ";
            header("Location: transportManage.php");
            exit;
        } else {
            $_SESSION['error_message'] = "Error updating transport: " . mysqli_error($conn);
            header("Location: transportManage.php");
            exit;
        }
    } else {
        $_SESSION['error_message'] = "อัพเดตไม่สำเร็จ";
        header("Location: edit_transport.php?id=$id");
    }
}
?>