<?php
session_start();
require_once "connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset ($_POST['selected_files'])) {
    $selectedFiles = $_POST['selected_files'];

    foreach ($selectedFiles as $filename) {
        $filepath = 'fileupload/' . $filename;

        if (unlink($filepath)) {
            $query = "DELETE FROM uploadfile WHERE fileupload = '$filename'";

            if (!$conn->query($query)) {
                echo "Error deleting picture: " . $conn->error;
                $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการลบรูปภาพ";
            } else {
                $_SESSION['success_message'] = "ลบรูปภาพสำเร็จ";
            }
        } else {
            echo "Error deleting picture file: " . $filename;
            $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการลบไฟล์รูปภาพ";
        }
    }
    header("Location: banner.php"); // Redirect back to the page after deletion
    exit();
}
?>