<?php
session_start();
require_once ('connection.php');
/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_jobposition'])) {
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $insertQuery = "INSERT INTO jobposition (position) VALUES ('$position')";
    if (mysqli_query($conn, $insertQuery)) {
        $_SESSION['success_message'] = "Job position added successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to add job position: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Job Position</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="unnamed.png">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
 <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>
</head>

<body id="page-top">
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
                    });
                <?php endif; ?>
            });
        </script>
    <?php endif; ?>
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <?php include ('menuli.php'); ?>
            <div id="content">
                <div class="container-fluid">

                    <p id="successMessage" class="success_message" style="display: none;"></p>
                    <p id="errorMessage" class="error_message" style="display: none;"></p>

                    <script>
                        // Function to show success message
                        function showSuccessMessage(message) {
                            var successMessage = document.getElementById('successMessage');
                            successMessage.innerText = message;
                            successMessage.style.display = 'block';
                        }

                        // Function to show error message
                        function showErrorMessage(message) {
                            var errorMessage = document.getElementById('errorMessage');
                            errorMessage.innerText = message;
                            errorMessage.style.display = 'block';
                        }

                        // Example usage:
                        // Call showSuccessMessage('Your success message') or showErrorMessage('Your error message')
                    </script>

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Add Job Position</h1>

                    <div class="container">
                        <form method="post">
                            <div class="form-group">
                                <label for="position">Job Position:</label>
                                <input type="text" class="form-control" name="position" required>
                            </div>
                            <button type="submit" class="btn btn-primary" name="submit_jobposition">Add Job
                                Position</button>
                        </form>
                        <!-- Inside your form or anywhere you want the search box -->
                        <div class="form-group">
                            <label for="search">Search:</label>
                            <input type="text" class="form-control" id="search" placeholder="Search job positions">
                        </div>

                        <h2>Job Positions</h2>
                        <table class="table table-bordered">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Job Position</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="jobPositionsTableBody">
                                <?php
                                // Fetch job positions from the database
                                $jobPositions_query = "SELECT * FROM jobposition";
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
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Job Position</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <label for="editPosition">New Job Position:</label>
                    <input type="text" class="form-control" id="editPosition" required>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" id="confirmEditBtn">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script>
        $(document).ready(function () {

            $('#search').on('input', function () {
                var searchTerm = $(this).val().toLowerCase();

                $.ajax({
                    url: 'jobposition_search.php', // Replace with your PHP file for handling AJAX search
                    type: 'POST',
                    data: { searchTerm: searchTerm },
                    success: function (data) {
                        // Update the table with filtered data
                        $('#jobPositionsTableBody').html(data);
                    },
                    error: function (xhr, status, error) {
                        // Handle errors if any
                        console.error(xhr.responseText);
                    }
                });
            });
            // Handle delete button click
            $('.delete-btn').on('click', function () {
                var jobId = $(this).data('id');
                $('#deleteConfirmationModal').modal('show');
                $('#confirmDeleteBtn').data('id', jobId);
            });
            $('#confirmDeleteBtn').on('click', function () {
                var jobId = $(this).data('id');
                $.ajax({
                    url: 'delete_jobposition.php', // File handling AJAX delete
                    type: 'POST',
                    data: { jobId: jobId },
                    dataType: 'json', // Expect JSON response
                    success: function (response) {
                        // Display success or error message
                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'Success!',
                                text: response.message,
                                icon: 'success',
                                showConfirmButton: false,
                                timer: 3000 // 3 seconds
                            }).then(() => {
                                window.location.href = window.location.href; // Refresh the page
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message,
                                icon: 'error',
                                showConfirmButton: false,
                                timer: 3000 // 3 seconds
                            })
                        }
                        $('#deleteConfirmationModal').modal('hide');
                    }
                });
            });
        });
        // Handle edit button click
        $('.edit-btn').on('click', function () {
            var jobId = $(this).data('id');
            var currentName = $(this).data('position');
            // Populate the modal with current job position name
            $('#editPosition').val(currentName);
            // Set the data-id attribute to the edit button inside the modal
            $('#confirmEditBtn').data('id', jobId);
        });
        // Handle confirmation modal edit button click
        $('#confirmEditBtn').on('click', function () {
            var jobId = $(this).data('id');
            var newPosition = $('#editPosition').val();
            $.ajax({
                url: 'edit_jobposition.php', // Replace with your PHP file for handling AJAX edit
                type: 'POST',
                data: { jobId: jobId, newPosition: newPosition },
                dataType: 'json', // Expect JSON response
                success: function (response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 3000 // 3 seconds
                        }).then(() => {
                            window.location.href = window.location.href; // Refresh the page
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            showConfirmButton: false,
                            timer: 3000 // 3 seconds
                        })
                    }
                    $('#editModal').modal('hide');
                }
            });
        });
    </script>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Delete Confirmation</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this job position?</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>