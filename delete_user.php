<?php
session_start();
require_once "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Check if there are related records in other tables
    $related_records_query = "SELECT * FROM order_table WHERE user_id = '$user_id'";
    $related_records_result = $conn->query($related_records_query);

    if ($related_records_result->num_rows > 0) {
        // If there are related records, display an error message and redirect
        $_SESSION['error_message'] = "Cannot delete user. Related records exist.";
        header("Location: userdisplay.php");
        exit();
    } else {
        // No related records, proceed with deletion

        // Delete related records from other tables
        $delete_phone_query = "DELETE FROM user_phonenumbers WHERE user_id = '$user_id'";
        $conn->query($delete_phone_query);

        $delete_location_query = "DELETE FROM location WHERE user_id = '$user_id'";
        $conn->query($delete_location_query);

        $delete_cart_query = "DELETE FROM cart_item WHERE user_id = '$user_id'";
        $conn->query($delete_cart_query);
        
        $delete_citizen_info_query = "DELETE FROM citizen_info WHERE user_id = '$user_id'";
        $conn->query($delete_citizen_info_query);

        // Delete the user record
        $delete_user_query = "DELETE FROM user WHERE id = '$user_id'";
        $delete_user_result = $conn->query($delete_user_query);

        if ($delete_user_result) {
            // User deleted successfully
            $_SESSION['success_message'] = "User deleted successfully";
            header("Location: userdisplay.php");
            exit();
        } else {
            // Error deleting user
            $_SESSION['error_message'] = "Error deleting user";
            header("Location: userdisplay.php");
            exit();
        }
    }
} else {
    // Invalid request
    $_SESSION['error_message'] = "Invalid request";
    header("Location: userdisplay.php");
    exit();
}
?>
