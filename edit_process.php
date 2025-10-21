<?php
session_start();
require_once "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['id']) && !empty($_POST['editFirstName']) && !empty($_POST['editLastName']) && ctype_digit($_POST["editCitizenId"]) && strlen($_POST["editCitizenId"]) === 13) {
        $Id = $_POST['id'];
        $firstName = $_POST["editFirstName"];
        $lastName = $_POST["editLastName"];
        $citizenId = $_POST["editCitizenId"];
        $c_register = $_POST["c_register"];

        $sql = "UPDATE citizen_info SET first_name='$firstName', last_name='$lastName', citizen_id='$citizenId',c_register='$c_register' WHERE id='$Id'";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['success_message'] = "อัพเดตสำเร็จ";
            header("Location: manage_all_register_sim.php");
            exit;
        } else {
            $_SESSION['error_message'] = "Error updating transport: " . mysqli_error($conn);
            header("Location: manage_all_register_sim.php");
            exit;
        }
    } else {
        $_SESSION['error_message'] = "ใส่ข้อมูลให้ถูกต้อง";
        header("Location: manage_all_register_sim.php");
        exit;
    }
}
?>