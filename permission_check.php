<?php
session_start();
require_once "connection.php";
if (!isset ($_SESSION['userid'])) {
    http_response_code(401);
    exit();
} else {
    $emp_id = $_SESSION['userid'];
    $getJobIdQuery = "SELECT Job_id FROM employee WHERE id = ?";
    $stmt = mysqli_prepare($conn, $getJobIdQuery);
    mysqli_stmt_bind_param($stmt, "i", $emp_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        die ("Database error: " . mysqli_error($conn));
    }
    $row = mysqli_fetch_assoc($result);
    $jobId = $row['Job_id'];
    $getPermissionsQuery = "SELECT permis_id FROM access_permission WHERE job_id = $jobId";
    $permissionsResult = mysqli_query($conn, $getPermissionsQuery);

    if (!$permissionsResult) {
        die ("Database error: " . mysqli_error($conn));
    }

    $allowedPermissions = [];
    while ($row = mysqli_fetch_assoc($permissionsResult)) {
        $allowedPermissions[] = $row['permis_id'];
    }
    $filename = $_GET['filename'];
    $filename = mysqli_real_escape_string($conn, $filename);
    $query = "SELECT id FROM permission WHERE pagesrc = '$filename'";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        die ("Database error: " . mysqli_error($conn));
    }
    $row = mysqli_fetch_assoc($result);
    $requiredPermission = $row['id'];
    if (!in_array($requiredPermission, $allowedPermissions)) {
        echo "แกไม่มีสิทธิ์มาเรียกชั้นว่าพ่อ!";
        exit();
    }
}
?>