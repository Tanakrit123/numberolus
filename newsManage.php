<?php

include 'connection.php';
session_start();
// Add news blog entry
if (isset($_POST['addNewsBlog'])) {
    if (!empty($_POST['headline']) && !empty($_POST['story']) && !empty($_FILES['pic']['name']) && !empty($_FILES['pic']['size'])) {
        $headline = $_POST['headline'];
        $story = $_POST['story'];
        $picName = $_FILES['pic']['name']; // Get the uploaded image file name
        $picName = mysqli_real_escape_string($conn, $picName); // Sanitize the file name
        $targetDirectory = 'blogspic/';
        $targetFilePath = $targetDirectory . $picName;
        if (move_uploaded_file($_FILES['pic']['tmp_name'], $targetFilePath)) {

            $insertQuery = "INSERT INTO news_blogs (headline, story, pic_name) VALUES ('$headline', '$story', '$picName')";
            if (mysqli_query($conn, $insertQuery)) {
                $_SESSION['success_message'] = 'Message status updated successfully.';
            } else {
                $_SESSION['error_message'] = "Error adding news blog entry: " . mysqli_error($conn);

            }
        } else {
            $_SESSION['error_message'] = "Error adding news blog entry: " . mysqli_error($conn);
        }

    } else {
        $_SESSION['error_message'] = "กรุณาใส่ให้ครบทุกช่อง";
    }
}

if (isset($_POST['search'])) {
    $search = $_POST['search'];
    $searchSql = "SELECT * FROM news_blogs WHERE headline LIKE '%$search%' OR story LIKE '%$search%'";
    $searchResult = $conn->query($searchSql);
}
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];
    $selectPicSql = "SELECT pic_name FROM news_blogs WHERE id = $id";
    $result = $conn->query($selectPicSql);
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $picName = $row['pic_name'];

        // Remove the picture from the folder
        $picPath = 'blogspic/' . $picName;
        if (file_exists($picPath)) {
            unlink($picPath); // Delete the file
        }
        // Proceed with deleting the news blog entry from the database
        $deleteSql = "DELETE FROM news_blogs WHERE id = $id";
        if (mysqli_query($conn, $deleteSql)) {
            $_SESSION['success_message'] = "News blog entry deleted successfully.";
            /*header("Location: newsManage.php");
            exit;*/
        } else {
            $_SESSION['error_message'] = "Error deleting news blog entry: " . mysqli_error($conn);
            /*header("Location: newsManage.php");
            exit;*/
        }
    } else {
        $_SESSION['error_message'] = "Error fetching picture name for deletion.";
        /* header("Location: newsManage.php");
         exit;*/
    }
}
if (isset($_POST['updateNewsBlog'])) {
    $headline = $_POST['headline'];
    $story = $_POST['story'];

    // Update the news blog entry in the database
    $updateSql = "UPDATE news_blogs SET headline = '$headline', story = '$story' WHERE id = $id";
    if (mysqli_query($conn, $updateSql)) {
        $_SESSION['success_message'] = "News blog entry updated successfully.";
        header("Location: newsManage.php");
        exit;
    } else {
        $_SESSION['error_message'] = "Error updating news blog entry: " . mysqli_error($conn);
        header("Location: editNewsBlog.php?id=" . $id);
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>News Blogs Management</title>
    <link href="sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
     <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="permission_check.js"></script>

</head>

<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <?php
            include ('menuli.php');
            ?>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">News Blogs Management</h1>
                    <!-- Add News Blog Entry Form -->
                    <h2 class="h5 mb-4">Add News Blog Entry</h2>
                    <form method="post" enctype="multipart/form-data">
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
                        <div class="form-group">
                            <input type="text" name="headline" class="form-control" placeholder="Headline" required>
                        </div>
                        <div class="form-group">
                            <textarea name="story" class="form-control" placeholder="Story" required></textarea>
                        </div>
                        <div class="form-group">
                            <input type="file" name="pic" class="form-control" accept="image/*" required>
                        </div>
                        <button type="submit" name="addNewsBlog" class="btn btn-primary">เพิ่ม</button>
                    </form>
                </div><!-- Search News Blog Entries -->
                <h2 class="h5 mb-4">Search News Blog Entries</h2>
                <form method="post" id="searchForm">
                    <div class="form-group">
                        <input type="text" name="search" class="form-control" id="searchInput"
                            placeholder="Search News Blogs">
                    </div>
                </form>
                <script>
                    // Get references to the search form and input
                    const searchForm = document.getElementById('searchForm');
                    const searchInput = document.getElementById('searchInput');
                    // Add an input event listener for live search
                    searchInput.addEventListener('input', function () {
                        // Delay the search by 500 milliseconds after the user stops typing
                        clearTimeout(this.timeout);
                        this.timeout = setTimeout(function () {
                            searchForm.submit();
                        }, 500);
                    });
                </script>
                <!-- List of News Blog Entries -->
                <h2 class="h5 mb-4">List of News Blog Entries</h2>
                <?php
                if (isset($searchResult)) {
                    if ($searchResult->num_rows > 0) {
                        echo "<table class='table'>";
                        echo "<thead><tr><th>ID</th><th>Headline</th><th>Story</th><th>Picture</th><th>Actions</th></tr></thead><tbody>";
                        while ($row = $searchResult->fetch_assoc()) {
                            $story = $row['story'];
                            $previewText = substr($story, 0, 50); // Display the first 50 characters as a preview
                
                            echo "<tr><td>" . $row['id'] . "</td><td>" . $row['headline'] . "</td><td>" . $previewText . "...";

                            if (strlen($story) > 20) {
                                echo "<a href='javascript:void(0)' class='view-full-btn' data-story='" . htmlentities($story) . "'>View Full</a>";
                            }
                            echo "<td><img src='blogspic/" . $row['pic_name'] . "' width='70' height='70' />";
                            echo "</td><td>
            <a href='?action=delete&id=" . $row['id'] . "' class='btn btn-danger'>Delete</a>
            <a href='editNewsBlog.php?id=" . $row['id'] . "' class='btn btn-primary'>Edit</a></td></tr>";
                        }
                        echo "</tbody></table>";
                    } else {
                        echo "<p>No results found.</p>";
                    }
                } else {
                    $listSql = "SELECT * FROM news_blogs";
                    $listResult = $conn->query($listSql);
                    if ($listResult->num_rows > 0) {
                        echo "<table class='table'>";
                        echo "<thead><tr><th>ID</th><th>Headline</th><th>Story</th><th>Picture</th><th>Actions</th></tr></thead><tbody>";
                        while ($row = $listResult->fetch_assoc()) {
                            $story = $row['story'];
                            $previewText = substr($story, 0, 50); // Display the first 50 characters as a preview
                
                            echo "<tr><td>" . $row['id'] . "</td><td>" . $row['headline'] . "</td><td>" . $previewText . "...";

                            if (strlen($story) > 20) {
                                echo "<a href='javascript:void(0)' class='view-full-btn' data-story='" . htmlentities($story) . "'>View Full</a>";
                            }
                            echo "<td><img src='blogspic/" . $row['pic_name'] . "' width='70' height='70' />";
                            echo "</td><td>
            <a href='?action=delete&id=" . $row['id'] . "' class='btn btn-danger'>Delete</a>
            <a href='editNewsBlog.php?id=" . $row['id'] . "' class='btn btn-primary'>Edit</a></td></tr>";
                        }
                        echo "</tbody></table>";
                    } else {
                        echo "<p>No news blog entries found.</p>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
    <script>
        const viewFullButtons = document.querySelectorAll('.view-full-btn');
        viewFullButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const story = button.getAttribute('data-story');
                alert(story); // You can replace this with your preferred way of displaying the full story
            });
        });
        // Check if the URL has 'action=delete&id=' parameters
        if (window.location.href.indexOf('action=delete&id=') !== -1) {
            // Get the current URL without the 'id' parameter
            var urlWithoutId = window.location.href.replace(/[?&]action=delete&id=\d+/i, '');
            // Replace the URL without 'id' parameter
            history.replaceState(null, '', urlWithoutId);
        }
    </script>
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