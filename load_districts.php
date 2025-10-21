<?php
// Load Districts based on the selected Province

include('connection.php');

if (isset($_GET['province'])) {
    $provinceId = $_GET['province'];

    $query = "SELECT * FROM amphures WHERE province_id = '$provinceId'";
    $result = mysqli_query($conn, $query);

    $options = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $options[] = $row;
    }

    echo json_encode($options);
} else {
    echo json_encode(array()); // Return empty array if no province is provided
}
?>
