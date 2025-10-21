<?php
session_start();
require_once "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $id = $_GET['id'];
    // เลือกข้อมูลที่ต้องการลบเพื่อให้เราสามารถดึงชื่อไฟล์รูปภาพออกมา
    $sql_select_image = "SELECT image_path FROM citizen_info WHERE id = $id";
    $result_select_image = $conn->query($sql_select_image);

    if ($result_select_image->num_rows > 0) {
        $row = $result_select_image->fetch_assoc();
        $image_path = $row['image_path'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // ลบข้อมูลที่มี id ตามที่ระบุ
    $sql_delete_data = "DELETE FROM citizen_info WHERE id = $id";

    if ($conn->query($sql_delete_data) === TRUE) {
        $_SESSION['success_message'] = "ลบข้อมูลเรียบร้อยแล้ว";
    } else {
        $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการลบข้อมูล: " . $conn->error;
    }

}
$filename = $_GET['filename'];
header("Location:" . $filename);
exit();

?>