<?php
session_start();
require_once "connection.php";

if (isset($_GET['Pair'])) {
    $numberMeaningId = $_GET['Pair'];
    $query = "SELECT nm.*, t.types_name FROM numbermeanings nm
              JOIN types t ON nm.type_id = t.id
              WHERE nm.Pair = $numberMeaningId";
    $result = mysqli_query($conn, $query);
    $numberMeaning = mysqli_fetch_assoc($result);

    if (!$numberMeaning) {
        echo "Number Meaning not found.";
        exit;
    }
} else {
    echo "Pair parameter is missing.";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['editedPair']) && !empty($_POST['editedMeaning']) && !empty($_POST['editedFinance']) && !empty($_POST['editedWork']) && !empty($_POST['editedFortune']) && !empty($_POST['editedLove']) && !empty($_POST['editedHealth']) && !empty($_POST['editedutterance']) && !empty($_POST['editedmind']) && !empty($_POST['editedcharm']) && !empty($_POST['editedpersonality']) && !empty($_POST['editedlearning']) && !empty($_POST['type'])) {
        if (is_numeric($_POST['editedPair'])) {
            $editedPair = $_POST['editedPair'];
            $editedMeaning = $_POST['editedMeaning'];
            $editedFinance = $_POST['editedFinance'];
            $editedWork = $_POST['editedWork'];
            $editedFortune = $_POST['editedFortune'];
            $editedLove = $_POST['editedLove'];
            $editedHealth = $_POST['editedHealth'];
            $editedutterance = $_POST['editedutterance'];
            $editedmind = $_POST['editedmind'];
            $editedcharm = $_POST['editedcharm'];
            $editedpersonality = $_POST['editedpersonality'];
            $editedlearning = $_POST['editedlearning'];
            $edittype = $_POST['type'];
            $checkQuery = "SELECT * FROM numbermeanings WHERE Pair = ' $editedPair'";
            $checkStmt =  mysqli_query($conn, $checkQuery);
            if (mysqli_num_rows($checkStmt) > 0 || $editedPair == $_POST['numberMeaningId']) {
                $updateQuery = "UPDATE numbermeanings nm
                    SET nm.Pair = '$editedPair', nm.Meaning = '$editedMeaning',
                    nm.finance = '$editedFinance', nm.work = '$editedWork',
                    nm.fortune = '$editedFortune', nm.love = '$editedLove',
                    nm.health = '$editedHealth', nm.utterance = '$editedutterance',
                    nm.mind = '$editedmind', nm.charm = '$editedcharm',
                    nm.personality = '$editedpersonality', nm.learning = '$editedlearning',
                    nm.type_id =  '$edittype'
                    WHERE nm.Pair = $numberMeaningId";
    $updateResult = mysqli_query($conn, $updateQuery);

    if ($updateResult) {
                    $_SESSION['success_message'] = "Number Meaning updated successfully";
                    header("Location: NumberMeaningsManage.php");
                } else {
                    $_SESSION['error_message'] = "Error updating Number Meaning: " . mysqli_error($conn);
                }
              
            } else {
                $_SESSION['error_message'] = "The pair you are trying to edit does not exist in the table";
            }
        } else {
            $_SESSION['error_message'] = "The pair you are trying to edit must be a number";
        }
    } else {
        $_SESSION['error_message'] = "Please fill in all fields";
    }
}

$typeOptionsQuery = "SELECT * FROM types";
$typeOptionsResult = mysqli_query($conn, $typeOptionsQuery);
$typeOptions = mysqli_fetch_all($typeOptionsResult, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Number Meaning</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<style>
        /* Style for form container */
        .container-fluid {
            padding: 20px;
        }

        /* Style for form labels */
        label {
            font-weight: bold;
        }

        /* Style for input fields */
        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        /* Style for the "Save Changes" button */
        .btn-primary {
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        /* Style for the "Save Changes" button on hover */
        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
<body id="page-top">

    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container mt-5 mb-5">
                    <h1 class="h3 mb-4 text-gray-800">Edit Number Meaning</h1>
                    <form method="post">
                         <?php if (isset ($_SESSION['success_message']) || isset ($_SESSION['error_message'])): ?>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function () {
                                            <?php if (isset ($_SESSION['error_message'])): ?>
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
                        <input type="hidden" name="numberMeaningId" value="<?php echo $numberMeaning['Pair']; ?>">
                        <div class="form-group">
                            <label for="editedPair">Pair:</label>
                            <input type="text" name="editedPair" id="editedPair" value="<?php echo $numberMeaning['Pair']; ?>">
                        </div>
                        <div class="form-group">
                            <label for="editedMeaning">Meaning:</label>
                            <textarea name="editedMeaning" id="editedMeaning" rows="6"><?php echo $numberMeaning['Meaning']; ?></textarea>
                        </div>
                        <div class="form-group">
    <label for="editedFinance">Finance:</label>
    <input type="number" name="editedFinance" id="editedFinance" class="form-control" value="<?php echo $numberMeaning['finance']; ?>" min="-100" max="100">
</div>
<div class="form-group">
    <label for="editedWork">Work:</label>
    <input type="number" name="editedWork" id="editedWork" class="form-control" value="<?php echo $numberMeaning['work']; ?>" min="-100" max="100">
</div>
<div class="form-group">
    <label for="editedFortune">Fortune:</label>
    <input type="number" name="editedFortune" id="editedFortune" class="form-control" value="<?php echo $numberMeaning['fortune']; ?>" min="-100" max="100">
</div>
<div class="form-group">
    <label for="editedLove">Love:</label>
    <input type="number" name="editedLove" id="editedLove" class="form-control" value="<?php echo $numberMeaning['love']; ?>" min="-100" max="100">
</div>
<div class="form-group">
    <label for="editedHealth">Health:</label>
    <input type="number" name="editedHealth" id="editedHealth" class="form-control" value="<?php echo $numberMeaning['health']; ?>" min="-100" max="100">
</div>
<div class="form-group">     
    <label for="editedutterance">Utterance:</label>
    <input type="number" name="editedutterance" id="editedutterance" class="form-control" value="<?php echo $numberMeaning['utterance']; ?>" min="-100" max="100">
</div>
<div class="form-group">     
    <label for="editedmind">Mind:</label>
    <input type="number" name="editedmind" id="editedmind" class="form-control" value="<?php echo $numberMeaning['mind']; ?>" min="-100" max="100">
</div>
<div class="form-group">     
    <label for="editedcharm">Charm:</label>
    <input type="number" name="editedcharm" id="editedcharm" class="form-control" value="<?php echo $numberMeaning['charm']; ?>" min="-100" max="100">
</div>
<div class="form-group">      
    <label for="editedpersonality">Personality:</label>
    <input type="number" name="editedpersonality" id="editedpersonality" class="form-control" value="<?php echo $numberMeaning['personality']; ?>" min="-100" max="100">
</div>
<div class="form-group">     
    <label for="editedlearning">Learning:</label>
    <input type="number" name="editedlearning" id="editedlearning" class="form-control" value="<?php echo $numberMeaning['learning']; ?>" min="-100" max="100">
</div>
                        <div class="form-group">
                            <select class="custom-select custom-select-sm form-control form-control-sm"
                                         id="type" name="type" required>
                                 <?php foreach ($typeOptions as $typeOption): ?>
                                    <option value="<?php echo $typeOption['id']; ?>"
                                        <?php if ($typeOption['id'] == $numberMeaning['type_id']) echo "selected"; ?>>
                                        <?php echo $typeOption['types_name']; ?>
                                     </option>
                                 <?php endforeach; ?>
                             </select>
                        </div>
                        <a href="NumberMeaningsManage.php" class="btn btn-danger">back</a>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>

</html>
