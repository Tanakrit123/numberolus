<?php
// Load Amphures based on the selected District

include('connection.php');

if (isset($_GET['district'])) {
    $districtId = $_GET['district'];

    $query = "SELECT id, name_th FROM districts WHERE amphure_id = '$districtId'";
    $result = mysqli_query($conn, $query);

    $options = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $options[] = $row;
    }

    echo json_encode($options);
} else {
    echo json_encode(array()); // Return empty array if no district is provided
}
?>
