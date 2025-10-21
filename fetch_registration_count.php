<?php
require_once "connection.php";

if (isset($_GET['interval'])) {
    $interval = $_GET['interval'];

    switch ($interval) {
        case 'day':
            $query = "SELECT COUNT(*) AS count FROM user WHERE DATE(regisdate) = CURDATE()";
            break;
        case 'week':
            $query = "SELECT COUNT(*) AS count FROM user WHERE YEARWEEK(regisdate) = YEARWEEK(CURDATE())";
            break;
        case 'month':
            $query = "SELECT COUNT(*) AS count FROM user WHERE MONTH(regisdate) = MONTH(CURDATE()) AND YEAR(regisdate) = YEAR(CURDATE())";
            break;
        case 'year':
            $query = "SELECT COUNT(*) AS count FROM user WHERE YEAR(regisdate) = YEAR(CURDATE())";
            break;
        case 'all':
                $query = "SELECT COUNT(*) AS count FROM user ";
                break;
        default:
            echo "Invalid interval";
            exit();
    }

    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    echo $row['count'];
} else {
    echo "Interval not provided";
}
?>
