<?php
session_start();
include 'connection.php';
if (isset($_POST['updateNewsBlog'])) {
    if (!empty($_POST['headline']) && !empty($_POST['newspicold'])) {
        $id = $_GET['id'];
        $headline = $_POST['headline'];
        $story = $_POST['story'];
        $oldpic = $_POST['newspicold'];

        if (!empty($_FILES['newspicnew']['name'])) {
            $fileTmpPath = $_FILES['newspicnew']['tmp_name'];
            $fileName = $_FILES['newspicnew']['name'];
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            $newFileName = $headline . '_' . time() . '.' . $fileExtension;
            $targetDirectory = 'blogspic/' . $newFileName;
            $oldPicPath = 'blogspic/' . $oldpic;
            if (file_exists($oldPicPath)) {
                unlink($oldPicPath);
            }
            if (move_uploaded_file($fileTmpPath, $targetDirectory)) {
                $updateSql = "UPDATE news_blogs SET headline = '$headline', story = '$story',pic_name = '$newFileName' WHERE id = $id";
                if (mysqli_query($conn, $updateSql)) {
                    $_SESSION['success_message'] = "News blog entry updated successfully.";
                    header("Location: newsManage.php");
                    exit;
                } else {
                    $_SESSION['error_message'] = "Error updating news blog entry: " . mysqli_error($conn);
                    header("Location: editNewsBlog.php?id=" . $id);
                    exit;
                }
            } else {
                $_SESSION['error_message'] = "Error uploading the new image.";
                header("Location: editNewsBlog.php?id=" . $id);
                exit;
            }
        } else {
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
    } else {
        $_SESSION['error_message'] = "Enter complete information";
        header("Location: editNewsBlog.php?id=" . $id);
        exit;
    }

}
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $selectSql = "SELECT * FROM news_blogs WHERE id = $id";
    $result = $conn->query($selectSql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $idnews = $row['id'];
        $editHeadline = $row['headline'];
        $editStory = $row['story'];
        $editPicName = $row['pic_name'];
    } else {
        echo "News blog entry not found.";
        exit;
    }
} else {
    echo "News blog entry ID is missing.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body id="page-top">
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <div class="container mt-3">
                <h1 class="h3 mb-4 text-gray-800">Edit News Blog Entry</h1>
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $idnews; ?>" method="POST"
                    enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="headline">Headline:</label>
                        <input type="text" id="headline" name="headline" class="form-control"
                            value="<?php echo $editHeadline; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="story">Story:</label>
                        <textarea id="story" name="story" class="form-control" style="height: 200px; width: 100%;"
                            required><?php echo $editStory; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Preview</label>
                        <img id="preview" src="#" alt="Preview"
                            style="max-width: 100%; max-height: 200px; margin-top: 10px; <?php echo ($editPicName ? 'display: block;' : 'display: none;'); ?>">
                    </div>
                    <input type="hidden" name="newspicold" value="<?php echo $editPicName; ?>">
                    <input type="file" id="hidden_news" name="newspicnew" accept="image/*" style="display: none;">
                    <div class="form-group">
                        <label for="filename">Picture</label>
                        <input type="text" class="form-control" id="filename" readonly>
                        <button type="button" class="btn btn-danger mt-2"
                            onclick="document.getElementById('hidden_news').click();">Choose File
                        </button>
                    </div>
                    <a href="newsManage.php" class="btn btn-info">Back</a>
                    <button type="submit" name="updateNewsBlog" class="btn btn-primary">Update News Blog Entry</button>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('hidden_news').addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                // Display file name in the text input
                document.getElementById('filename').value = file.name;
                const reader = new FileReader();
                reader.onload = function (event) {
                    document.getElementById('preview').setAttribute('src', event.target.result);
                    document.getElementById('preview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
        window.onload = function () {
            var existingFilename = '<?php echo $editPicName; ?>';
            if (existingFilename) {

                document.getElementById('filename').value = existingFilename;
                document.getElementById('preview').setAttribute('src', 'blogspic/' + existingFilename);
                document.getElementById('preview').style.display = 'block';
            }
        }   
    </script>
    <script src="sb-admin-2/js/sb-admin-2.min.js"></script>
</body>

</html>