<?php
// jobposition_search.php

require_once('connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['searchTerm'])) {
    $searchTerm = mysqli_real_escape_string($conn, $_POST['searchTerm']);

    // Fetch job positions from the database based on the search term
    $jobPositions_query = "SELECT id,position FROM jobposition WHERE position LIKE '%$searchTerm%'";
    $jobPositions_result = $conn->query($jobPositions_query);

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
    } else {
        echo '<tr><td colspan="3">No matching job positions found</td></tr>';
    }
}
?>
