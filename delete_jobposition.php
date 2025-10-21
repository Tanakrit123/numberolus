<?php
session_start();
require_once ('connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jobId'])) {
    $jobId = $_POST['jobId'];

    // Check if the job position is referenced in the employee table
    $checkReferenceQuery = "SELECT COUNT(*) AS count FROM employee WHERE Job_id = ?";
    $stmt = $conn->prepare($checkReferenceQuery);
    $stmt->bind_param('s', $jobId);
    $stmt->execute();
    $checkReferenceResult = $stmt->get_result();

    if ($checkReferenceResult === false) {
        $response = array("status" => "error", "message" => "Error checking job position references: " . $conn->error);
        echo json_encode($response);
        exit();
    }
    $count = $checkReferenceResult->fetch_assoc()['count'];
    if ($count > 0) {
        $response = array("status" => "error", "message" => "Cannot delete the job position. It is still referenced in the employee table.");
        echo json_encode($response);
        exit();
    } else {
        // Delete the job position
        $deleteQuery = "DELETE FROM jobposition WHERE id = ?";
        $stmt = $conn->prepare($deleteQuery);
        $stmt->bind_param('s', $jobId);

        if ($stmt->execute()) {
            $response = array("status" => "success", "message" => "Job position deleted successfully!");
            echo json_encode($response);
            exit();
        } else {
            $response = array("status" => "error", "message" => "Failed to delete job position: " . $stmt->error);
            echo json_encode($response);
            exit();
        }
    }
}

$response = array("status" => "error", "message" => "Invalid request.");
echo json_encode($response);
exit();
?>