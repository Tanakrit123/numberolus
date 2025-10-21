<?php
require_once "connection.php";
$white_list = [
    '203.151.205.45',
    '203.151.205.33',
    '18.143.213.62',
    '13.215.225.183',
    '54.254.171.101',
    '18.141.54.201',
    '54.151.232.117',
    '54.255.79.153'
];
if (in_array($_SERVER['REMOTE_ADDR'], $white_list)) {
    $respFile = fopen("resp-log.json", "w") or die("Unable to open file!");
    $json_str = file_get_contents('php://input');
    fwrite($respFile, $json_str . "nn");
    $json_obj = json_decode($json_str);
    $conn->query("UPDATE order_table SET status_id = 1 WHERE reference_no = '{$json_obj->referenceNo}'");
    $selectproductid = "SELECT product_id FROM order_item WHERE order_id = (SELECT id FROM order_table WHERE reference_no = '{$json_obj->referenceNo}')";
    $selectQuery = mysqli_query($conn, $selectproductid);
    foreach ($selectQuery as $item) {
        $productId = $item['product_id'];
        $updateProductStatusQuery = "UPDATE product SET status = 0 WHERE id = '$productId'";
        mysqli_query($conn, $updateProductStatusQuery);
    }
} else {
    die('Access Denied');
}
?>