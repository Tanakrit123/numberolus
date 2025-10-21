<?php
require_once ('connection.php');
session_start();
if (isset($_GET['id'])) {
    $employee_id = $_GET['id'];
    $query1 = "SELECT * FROM invoices WHERE Proposer = '$employee_id'";
    $result1 = $conn->query($query1);
    $query2 = "SELECT * FROM orders_invoice WHERE  Approver_ID 	 = '$employee_id'";
    $result2 = $conn->query($query2);
    if (($result1->num_rows > 0) || ($result2->num_rows > 0)) {
        $_SESSION['error_message'] = "ไม่สามารถลบ";
    } else {
        $query = "DELETE FROM employee WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $employee_id);
        $result = mysqli_stmt_execute($stmt);

        if ($result) {
            $_SESSION['success_message'] = "Employee deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Error deleting employee: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
header("Location: empdisplay.php");
exit();
?>
