<?php
require_once "connection.php";

if (isset($_GET['reference_no'])) {
    $referenceNo = $_GET['reference_no'];

    // ดำเนินการอัปเดตสถานะของผลิตภัณฑ์ในฐานข้อมูล
    $updateProductStatusQuery = "UPDATE product 
                                 SET status = 0 
                                 WHERE id IN (SELECT product_id 
                                              FROM order_item 
                                              WHERE order_id = (SELECT id 
                                                                FROM order_table 
                                                                WHERE reference_no = '$referenceNo'))";
    $query_count = "SELECT c_register FROM citizen_info  WHERE id = " . $_GET['id_citizen'];
    $result_count = mysqli_query($conn, $query_count);
    $row_count = mysqli_fetch_assoc($result_count);
    $count = $row_count['c_register'] - $_GET['countregister'];
    $update_c_register = "UPDATE citizen_info SET c_register  = $count WHERE id = " . $_GET['id_citizen'];
    if (mysqli_query($conn, $update_c_register)) {
        echo json_encode(array("message" => "success", "test" => $update_c_register));
    } else {
        echo json_encode(array("message" => "Error updating c_register: " . mysqli_error($conn)));
    }
} else {
    // ส่งคำตอบกลับเมื่อไม่ได้รับ reference_no
    echo json_encode(array("message" => "Reference number not provided."));
}
?>