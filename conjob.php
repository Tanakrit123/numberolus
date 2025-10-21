<?php
require_once "connection.php";
$json_str = file_get_contents('php://input');
$json_obj = json_decode($json_str);
$ref = $json_obj->ref;
$result = $conn->query("SELECT status_id FROM order_table WHERE reference_no ='{$ref}'");
$row = $result->fetch_object();
echo json_encode($row);
?>