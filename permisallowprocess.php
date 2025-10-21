<?php
include ("connection.php");
session_start();
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Clear existing access permissions for the submitted job positions
    if (!empty($_POST['permissions'])) {
        $jobIds = array_keys($_POST['permissions']);
        $jobIdsString = implode(',', $jobIds);

        $conn->query("DELETE FROM access_permission WHERE job_id IN ($jobIdsString)");
    }

    // Loop through the submitted data and insert/update access permissions
    foreach ($_POST['permissions'] as $jobId => $permissions) {
        foreach ($permissions as $permissionId => $isChecked) {
            // Check if the hidden field is present, otherwise, set $isChecked to 0
            if (!isset($_POST['permissions'][$jobId][$permissionId])) {
                $isChecked = 0;
            }

            if ($isChecked) {
                // Use a prepared statement to avoid SQL injection
                $stmtInsert = $conn->prepare("INSERT INTO access_permission (job_id, permis_id) VALUES (?, ?)");
                $stmtInsert->bind_param('ii', $jobId, $permissionId); // Assuming job_id and permis_id are integers

                if (!$stmtInsert->execute()) {
                    die('Error inserting access permissions: ' . $stmtInsert->error);
                }

                $stmtInsert->close();
            }
        }
    }

    $_SESSION['success_message'] = "Permission updated successfully!";
    header("Location: Permissionallow.php");
    exit();
}

// Close the database connection
$conn->close();
?>