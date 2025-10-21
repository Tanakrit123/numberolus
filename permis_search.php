<?php
// ajax_search.php

require_once('connection.php');

if (isset($_POST['searchTerm'])) {
    $searchTerm = $_POST['searchTerm'];
    $query = "SELECT * FROM permission WHERE pname LIKE '%$searchTerm%' OR pagesrc LIKE '%$searchTerm%'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<tr>
            <td>' . $row['id'] . '</td>
            <td class="pname">' . $row['pname'] . '</td>
            <td class="pagesrc">' . $row['pagesrc'] . '</td>
            <td>
                <button class="edit-btn btn btn-primary" data-id="' . $row['id'] . '" data-pname="' . $row['pname'] . '" data-pagesrc="' . $row['pagesrc'] . '">Edit</button>
                <button class="delete-btn btn btn-danger" data-id="' . $row['id'] . '">Delete</button>
            </td>
        </tr>';
        }
    } else {
        echo '<tr><td colspan="4">No results found</td></tr>';
    }

    mysqli_close($conn);
    exit();
}
?>
