<?php
require_once "connection.php";

$referenceNo = $_GET['reference_no'];
$selectproductid = "SELECT product_id FROM order_item WHERE order_id = (SELECT id FROM order_table WHERE reference_no = '$referenceNo')";
$selectQuery = mysqli_query($conn, $selectproductid);
foreach ($selectQuery as $item) {
    $productId = $item['product_id'];
    $updateProductStatusQuery = "UPDATE product SET status = 1 WHERE id = '$productId'";
    mysqli_query($conn, $updateProductStatusQuery);
}

$deleteOrderTableQuery = "UPDATE  order_table SET status_id = 4 WHERE reference_no = '$referenceNo'";
mysqli_query($conn, $deleteOrderTableQuery);
?>