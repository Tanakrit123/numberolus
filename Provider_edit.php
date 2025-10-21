<?php
session_start();
require_once "connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $newProviderName = $_POST['option_value'];
    if (isset($_GET['id']) && !empty($_POST['option_value'])) {
        $providerid = $_GET['id'];

        $query = "SELECT * FROM providers WHERE id = $providerid";
        $result = mysqli_query($conn, $query);
        $provider = mysqli_fetch_assoc($result);
        if (!$provider) {
            $_SESSION['error'] = "Provider not found.";
            header("Location: ProviderManage.php");
            exit;
        }
        $oldFileName = $provider['providerlogo'];
        if (!empty($_FILES['providerlogo']['name'])) {
            if ($_FILES['providerlogo']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['providerlogo']['tmp_name'];
                $fileName = $_FILES['providerlogo']['name'];

                $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                $newFileName = $newProviderName . '_' . time() . '.' . $fileExtension;

                $uploadPath = 'provider/' . $newFileName;
                if (file_exists('provider/' . $oldFileName)) {
                    unlink('provider/' . $oldFileName);
                }

                if (move_uploaded_file($fileTmpPath, $uploadPath)) {
                    $query = "UPDATE providers SET option_value = '$newProviderName', providerlogo = '$newFileName' WHERE id = $providerid";
                    $result = mysqli_query($conn, $query);
                    if ($result) {
                        $_SESSION['success_message'] = "Provider updated successfully.";
                        header("Location: ProviderManage.php");
                        exit;
                    } else {
                        $_SESSION['error_message'] = "Failed to update provider in the database.";
                    }
                } else {
                    $_SESSION['error_message'] = "Failed to move uploaded file.";
                }
            } else {
                $_SESSION['error_message'] = "Error uploading file.";
            }
        } else {
            $query = "UPDATE providers SET option_value = '$newProviderName' WHERE id = $providerid";
            $result = mysqli_query($conn, $query);
            if ($result) {
                $_SESSION['success_message'] = "Provider name updated successfully.";
                header("Location: ProviderManage.php");
                exit;
            } else {
                $_SESSION['error_message'] = "Failed to update provider name in the database.";
            }
        }
    } else {
        $_SESSION['error_message'] = "ID parameter is missing.";
        header("Location: ProviderManage.php");
        exit;
    }
}

if (isset($_GET['id'])) {
    $providerid = $_GET['id'];
    $query = "SELECT * FROM providers WHERE id = $providerid";
    $result = mysqli_query($conn, $query);
    $provider = mysqli_fetch_assoc($result);
    if (!$provider) {
        $_SESSION['error'] = "Provider not found.";
        header("Location: ProviderManage.php");
        exit;
    }
} else {
    $_SESSION['error'] = "ID parameter is missing.";
    header("Location: ProviderManage.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Edit Provider</title>
    <!-- Include necessary CSS files from startbootstrap-sb-admin-2-gh-pages -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="container">
        <h1 class="h3 mb-4 text-gray-800">Edit Provider</h1>

        <form action="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $provider['id']; ?>" method="POST"
            enctype="multipart/form-data">
            <div class="form-group">
                <label for="option_value">Provider Name</label>
                <input type="text" class="form-control" id="option_value" name="option_value"
                    value="<?php echo $provider['option_value']; ?>" required>
            </div>
            <input type="hidden" name="providername" value="<?php echo $provider['providerlogo']; ?>">
            <input type="file" id="hidden_providerlogo" name="providerlogo" accept="image/*" style="display: none;">
            <div class="form-group">
                <label for="filename">Logo</label>
                <input type="text" class="form-control" id="filename" readonly>
                <button type="button" class="btn btn-info mt-2"
                    onclick="document.getElementById('hidden_providerlogo').click();">Choose File
                </button>
            </div>
            <div class="form-group">
                <label>Preview</label>
                <img id="preview" src="#" alt="Preview"
                    style="max-width: 100%; max-height: 200px; margin-top: 10px; <?php echo ($provider['providerlogo'] ? 'display: block;' : 'display: none;'); ?>">
            </div>
            <a href="ProviderManage.php" class="btn btn-warning">Back</a>
            <button type="submit" class="btn btn-primary" name="submit">Save Changes</button>
        </form>
    </div>
    <script>
        document.getElementById('hidden_providerlogo').addEventListener('change', function () {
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
            var existingFilename = '<?php echo $provider['providerlogo']; ?>';
            if (existingFilename) {

                document.getElementById('filename').value = existingFilename;
                document.getElementById('preview').setAttribute('src', 'provider/' + existingFilename);
                document.getElementById('preview').style.display = 'block';
            }
        }   
    </script>
</body>

</html>