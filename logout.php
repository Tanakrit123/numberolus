<?php
session_start();
include('connection.php');

// Check if the user is an employee
if (isset($_SESSION['job_id'])) {
    $employeeId = $_SESSION['userid'];
    $updateEmployeeStatusQuery = "UPDATE employee SET status = 0 WHERE id = ?";
    $stmt = mysqli_prepare($conn, $updateEmployeeStatusQuery);
    mysqli_stmt_bind_param($stmt, "i", $employeeId);
    mysqli_stmt_execute($stmt);
} else {
    // The user is not an employee, so update the status for the user
    $userId = $_SESSION['userid'];
    $updateUserStatusQuery = "UPDATE user SET status = 0 WHERE id = ?";
    $stmt = mysqli_prepare($conn, $updateUserStatusQuery);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
}

session_destroy();
header("Location: index.php");
?>
