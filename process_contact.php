<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $name = $_SESSION['fname']; // Assuming you have stored the first name in the session during login
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Database connection parameters
    require_once 'connection.php';

    // Create connection
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and execute the SQL statement
    $stmt = $conn->prepare("INSERT INTO contact_messages (sender_name, sender_email, message_text) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);
    $success = $stmt->execute();

    $stmt->close();
    $conn->close();

    if ($success) {
        $_SESSION['success_message'] = 'Your message has been sent successfully.';
        header('Location: contact.php'); // Use 'Location' to specify the redirection URL
        exit(); // Ensure that no further code is executed after redirection
    } else {
        $_SESSION['error_message'] = 'Failed to send the message.';
        header('Location: contact.php'); // Use 'Location' to specify the redirection URL
        exit(); // Ensure that no further code is executed after redirection
    }
} else {
    $_SESSION['error_message'] = 'Invalid request method.';
    header('Location: contact.php'); // Use 'Location' to specify the redirection URL
    exit(); // Ensure that no further code is executed after redirection
}
?>
