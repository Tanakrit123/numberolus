<?php
include ('connection.php');

if (isset($_GET['username'])) {
   $username = $_GET['username'];

   // Debugging statement
   error_log("Received username: $username");

   // Perform a query to check if the username already exists in 'user' or 'employee' table
   $query1 = "SELECT COUNT(*) as count FROM user WHERE username = '$username'";
   $query2 = "SELECT COUNT(*) as count FROM employee WHERE username = '$username'";

   $result1 = mysqli_query($conn, $query1);
   $result2 = mysqli_query($conn, $query2);

   if ($result1 && $result2) {
      $row1 = mysqli_fetch_assoc($result1);
      $row2 = mysqli_fetch_assoc($result2);

      $exists = ($row1['count'] > 0 || $row2['count'] > 0);

      echo json_encode(['exists' => $exists]);
   } else {
      echo json_encode(['exists' => false]);
   }
} else {
   echo json_encode(['exists' => false, 'error' => 'Username parameter not provided']);
}
?>