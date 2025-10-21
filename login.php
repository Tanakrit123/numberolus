<?php
session_start();
/*header('Content-Type: application/json');*/
if (isset($_POST['username'], $_POST['password'])) {
    include('connection.php');

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Check in the employee table
    $employeeQuery = "SELECT * FROM employee WHERE username = ? LIMIT 1";
    $employeeStmt = mysqli_prepare($conn, $employeeQuery);
    mysqli_stmt_bind_param($employeeStmt, 's', $username);
    mysqli_stmt_execute($employeeStmt);
    $employeeResult = mysqli_stmt_get_result($employeeStmt);

    if (mysqli_num_rows($employeeResult) == 1) {
        $employeeRow = mysqli_fetch_assoc($employeeResult);

        if (password_verify($password, $employeeRow['password'])) {
            // Update status to 1 for the logged-in employee
            $employeeId = $employeeRow['id'];
            $updateEmployeeStatusQuery = "UPDATE employee SET status = 1 WHERE id = ?";
            $updateEmployeeStatusStmt = mysqli_prepare($conn, $updateEmployeeStatusQuery);
            mysqli_stmt_bind_param($updateEmployeeStatusStmt, 'i', $employeeId);
            mysqli_stmt_execute($updateEmployeeStatusStmt);

            $_SESSION['userid'] = $employeeRow['id'];
            $_SESSION['user'] = $employeeRow['firstname'] . " " . $employeeRow['lastname'];
            $_SESSION['fname'] = $employeeRow['firstname'];
            $_SESSION['job_id'] = $employeeRow['Job_id']; // Set the job_id for employees

            session_regenerate_id(true); // Regenerate session ID for security

            echo json_encode(array("status" => "success", "msg" => "Login successful!", "admin" => true));
            exit();
        }
    }

    // Check in the user table
    $userQuery = "SELECT * FROM user WHERE username = ? LIMIT 1";
    $userStmt = mysqli_prepare($conn, $userQuery);
    mysqli_stmt_bind_param($userStmt, 's', $username);
    mysqli_stmt_execute($userStmt);
    $userResult = mysqli_stmt_get_result($userStmt);

    if (mysqli_num_rows($userResult) == 1) {
        $userRow = mysqli_fetch_assoc($userResult);

        if (password_verify($password, $userRow['password'])) {
            // Update status to 1 for the logged-in user
            $userId = $userRow['id'];
            $updateUserStatusQuery = "UPDATE user SET status = 1, lastactive = NOW() WHERE id = ?";
            $updateUserStatusStmt = mysqli_prepare($conn, $updateUserStatusQuery);
            mysqli_stmt_bind_param($updateUserStatusStmt, 'i', $userId);
            mysqli_stmt_execute($updateUserStatusStmt);

            $_SESSION['userid'] = $userRow['id'];
            $_SESSION['user'] = $userRow['firstname'] . " " . $userRow['lastname'];
            $_SESSION['fname'] = $userRow['firstname'];

            session_regenerate_id(true); // Regenerate session ID for security

            echo json_encode(array("status" => "success", "msg" => "Login successful!", "user" => true));
            exit();
        }
    }

    // Incorrect username or password
    $_SESSION['error_message'] = 'User or password is incorrect';
    echo json_encode(array("status" => "error", "msg" => "User or password is incorrect"));
    exit();
} else {
    // Redirect to login page if username or password is not set
    header("Location: loginpage.php");
    exit();
}
?>