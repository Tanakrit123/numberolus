<?php
require_once "connection.php";

if (isset($_GET['order_id']) && isset($_GET['updateStatus']) && !empty($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    // Update product status query
    $updateProductStatusQuery = "UPDATE product SET status = 1 WHERE id IN (SELECT product_id FROM order_item WHERE order_id = '$order_id')";

    // Update order status query
    $updateOrderStatusQuery = "UPDATE order_table SET status_id = 4 WHERE id = '$order_id'";

    if ((mysqli_query($conn, $updateProductStatusQuery)) && (mysqli_query($conn, $updateOrderStatusQuery))) {
        echo json_encode(array("message" => "Product status updated successfully."));
    } else {
        echo json_encode(array("message" => "Error updating product status."));
    }
} else {
    echo json_encode(array("message" => "Reference number not provided."));
}
?>