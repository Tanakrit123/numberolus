<?php
session_start();
require_once "connection.php";
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $id = $_GET['id'];
    $product_query = "SELECT * FROM product WHERE id = $id and status = 1";
    $product_result = mysqli_query($conn, $product_query);
    if (mysqli_num_rows($product_result) > 0) {
        $idorder_item_query = "SELECT * FROM order_item WHERE product_id = $id";
        $idorder_item_result = mysqli_query($conn, $idorder_item_query);
        if (mysqli_num_rows($idorder_item_result) > 0) {
            $idorder_item_row = mysqli_fetch_assoc($idorder_item_result);
            $idorder_item = $idorder_item_row['id'];
            $deleteorderitem = "DELETE FROM order_item WHERE product_id = $id";
            $deleteorderitem2 = mysqli_query($conn, $deleteorderitem);
            $deleteordertable = "DELETE FROM order_table WHERE id = $idorder_item";
            $deleteordertable2 = mysqli_query($conn, $deleteordertable);
        }
        $checkCartQuery = "SELECT * FROM cart_item WHERE product_id = $id";
        $checkCartResult = mysqli_query($conn, $checkCartQuery);
        if (mysqli_num_rows($checkCartResult) > 0) {
            $delete_cart = "DELETE FROM cart_item WHERE product_id = $id";
            $deleteCartRe = mysqli_query($conn, $delete_cart);
        }
        $delete_auspicious_sql = "DELETE FROM auspicious_value WHERE id_product = $id";
        $delete = mysqli_query($conn, $delete_auspicious_sql);
        $delete_birth_sql = "DELETE FROM product_birth_info WHERE product_id = $id";
        $delete = mysqli_query($conn, $delete_birth_sql);
        $deleteQuery = "DELETE FROM product WHERE id = $id";
        $deleteResult = mysqli_query($conn, $deleteQuery);
        $_SESSION['success_message'] = "ลบสำเร็จ";
    } else {
        $_SESSION['error'] = "ไม่สามารถลบได้";
        header("Location: productmanage.php");
        exit();
    }
    header("Location: productmanage.php");
    exit();
} else {
    $_SESSION['error_message'] = "Invalid request.";
    header("Location: productmanage.php");
    exit();
}

