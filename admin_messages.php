<?php
session_start();

// Database connection parameters
require_once 'connection.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Define the number of messages to display per page
$messagesPerPage = 10;

// Get the total number of messages
$totalMessagesQuery = "SELECT COUNT(*) as total FROM contact_messages";
$totalMessagesResult = $conn->query($totalMessagesQuery);

$totalMessages = 0;
if ($totalMessagesResult && $totalMessagesResult->num_rows > 0) {
    $totalMessages = $totalMessagesResult->fetch_assoc()['total'];
}

// Calculate the total number of pages
$totalPages = ceil($totalMessages / $messagesPerPage);

// Get the current page
$page = isset($_GET['page']) ? max(1, min($totalPages, intval($_GET['page']))) : 1;

// Calculate the offset for the SQL query
$offset = ($page - 1) * $messagesPerPage;

// Fetch messages for the current page
$messagesQuery = "SELECT * FROM contact_messages ORDER BY  	submission_time DESC LIMIT $messagesPerPage OFFSET $offset";
$messagesResult = $conn->query($messagesQuery);

// Check if there are messages
if ($messagesResult && $messagesResult->num_rows > 0) {
    $messages = $messagesResult->fetch_all(MYSQLI_ASSOC);
} else {
    $messages = [];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $messageId = $_POST['message_id'];

    // Update the status to 'Read'
    $updateStatusQuery = "UPDATE contact_messages SET status = 2 WHERE id = $messageId";
    $updateStatusResult = $conn->query($updateStatusQuery);

    if ($updateStatusResult) {
        $_SESSION['success_message'] = 'Message status updated successfully.';
        /*header("Location: admin_messages.php");*/
    } else {
        $_SESSION['error_message'] = 'Failed to update message status.';
        /* header("Location: admin_messages.php");*/
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Permission</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="unnamed.png">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
</head>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 20px;
    }

    table,
    th,
    td {
        border: 1px solid #ddd;
    }

    th,
    td {
        padding: 10px;
        text-align: left;
    }

    th {
        background-color: #f2f2f2;
    }

    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }

    .pagination a {
        padding: 10px;
        margin: 0 5px;
        text-decoration: none;
        color: black;
    }

    .pagination a.active {
        background-color: #4CAF50;
        color: white;
    }
</style>
<?php include ('menuli.php') ?>

<body>
    <div id="content">
        <h2>Contact Messages</h2>
        <?php if (empty($messages)): ?>
            <p>No messages found.</p>
        <?php else: ?>
            <table border="1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sender Name</th>
                        <th>Sender Email</th>
                        <th>Message</th>
                        <th>Times</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                        <tr>
                            <td>
                                <?php echo $message['id']; ?>
                            </td>
                            <td>
                                <?php echo $message['sender_name']; ?>
                            </td>
                            <td>
                                <?php echo $message['sender_email']; ?>
                            </td>
                            <td>
                                <?php echo $message['message_text']; ?>
                            </td>
                            <td>
                                <?php echo $message['submission_time']; ?>
                            </td>
                            <td>
                                <?php
                                if ($message['status'] == 1) {
                                    echo 'Not Read';
                                } else {
                                    echo 'Read';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if ($message['status'] == 1): ?>
                                    <form method="post">
                                        <?php if (isset($_SESSION['success_message']) || isset($_SESSION['error_message'])): ?>
                                            <script>
                                                document.addEventListener('DOMContentLoaded', function () {
                                                    <?php if (isset($_SESSION['success_message'])): ?>
                                                        Swal.fire({
                                                            title: 'Success!',
                                                            text: '<?php echo $_SESSION['success_message']; ?>',
                                                            icon: 'success',
                                                            showConfirmButton: false,
                                                            timer: 3000 // 3 seconds
                                                        }).then(() => {
                                                            <?php unset($_SESSION['success_message']); ?>
                                                            window.location.href = "admin_messages.php";

                                                        });
                                                    <?php endif; ?>

                                                    <?php if (isset($_SESSION['error_message'])): ?>
                                                        Swal.fire({
                                                            title: 'Error!',
                                                            text: '<?php echo $_SESSION['error_message']; ?>',
                                                            icon: 'error',
                                                            showConfirmButton: false,
                                                            timer: 3000 // 3 seconds
                                                        }).then(() => {
                                                            <?php unset($_SESSION['error_message']); ?>
                                                            window.location.href = "admin_messages.php";

                                                        });
                                                    <?php endif; ?>
                                                });
                                            </script>
                                        <?php endif; ?>
                                        <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                        <button type="submit" name="update_status" class="btn btn-success">Mark as Read</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Pagination Links -->
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?search=<?= htmlspecialchars($search) ?>&page=<?= $i ?>"
                        class="<?= $i === $page ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
	<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="color: black; ">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">ออกจากระบบ</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">คุณต้องการออกจากระบบไช่หรือไม่</div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" type="button" data-dismiss="modal">ยกเลิก</button>
                        <a class="btn btn-primary" href="logout.php">ไช่</a>
                    </div>
                </div>
            </div>
        </div>
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>