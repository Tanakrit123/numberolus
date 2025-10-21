<?php
session_start();
require_once "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Id = $_POST["id"];
    $status = $_POST["status"];
    $sql = "UPDATE citizen_info SET status='$status' WHERE id='$Id'";

    if ($conn->query($sql) === TRUE) {
        echo "success";
    } else {
        echo "Error updating status: " . $conn->error;
    }
}

$conn->close();
?>