<?php
session_start();
require_once "connection.php";

if (isset($_POST['check_duplicate'])) {
    $field = $_POST['field'];
    $value = mysqli_real_escape_string($conn, $_POST['value']);

    // Check if the value already exists in the database
    $check_query = "SELECT * FROM user WHERE $field = '$value' LIMIT 1";
    $result = mysqli_query($conn, $check_query);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        echo json_encode(['status' => 'duplicate', 'field' => $field]);
    } else {
        echo json_encode(['status' => 'unique']);
    }
    exit();
}

// Other parts of your PHP code for registration...
