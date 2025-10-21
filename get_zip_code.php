<?php
// Get the zip code based on the selected District

include('connection.php');

if (isset($_GET['district'])) {
    $districtId = $_GET['district'];

    $query = "SELECT zip_code FROM districts WHERE amphure_id = '$districtId'";
    $result = mysqli_query($conn, $query);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        $response = array('zip_code' => $row['zip_code']);
        echo json_encode($response);
    } else {
        echo json_encode(array('zip_code' => null)); // Return null if no zip code is found
    }
} else {
    echo json_encode(array('zip_code' => null)); // Return null if no district is provided
}
?>
