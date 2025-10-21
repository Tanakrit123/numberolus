<?php
session_start();
require_once ('connection.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jobId'], $_POST['newPosition'])) {
    if (!empty($_POST['newPosition'])) {
        $jobId = $_POST['jobId'];
        $newPosition = mysqli_real_escape_string($conn, $_POST['newPosition']);
        $updateQuery = "UPDATE jobposition SET position = '$newPosition' WHERE id = '$jobId'";

        if (mysqli_query($conn, $updateQuery)) {
            $response['status'] = 'success';
            $response['message'] = "Job position updated successfully!";
            $response['data'] = fetchJobPositions($conn);
        } else {
            // Update failed
            $response['status'] = 'error';
            $response['message'] = "Failed to update job position: " . mysqli_error($conn);
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = "Failed to update job position";
    }
    // Send JSON response
    echo json_encode($response);
}

function fetchJobPositions($conn)
{
    // Fetch job positions from the database
    $jobPositions_query = "SELECT * FROM jobposition";
    $jobPositions_result = $conn->query($jobPositions_query);

    ob_start();
    if ($jobPositions_result->num_rows > 0) {
        while ($jobPosition = $jobPositions_result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . $jobPosition['id'] . '</td>';
            echo '<td class="jobPosition">' . $jobPosition['position'] . '</td>';
            echo '<td>
                    <button type="button" class="btn btn-info btn-sm edit-btn" data-id="' . $jobPosition['id'] . '" data-position="' . $jobPosition['position'] . '" data-toggle="modal" data-target="#editModal">Edit</button>
                    <button type="button" class="btn btn-danger btn-sm delete-btn" data-id="' . $jobPosition['id'] . '">Delete</button>
                  </td>';
            echo '</tr>';
        }
    }
    return ob_get_clean();
}
?>