<?php 

    #$conn = mysqli_connect("localhost:3306", "pplus_plus", "Por230440", "numberplus");
    $conn = mysqli_connect("localhost", "root", "", "numberplus");
    if (!$conn) {
        die("Failed to connec to databse " . mysqli_error($conn));
    }

?>