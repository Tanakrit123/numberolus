<?php
session_start();
require_once "connection.php";
/*require_once "permission_check.php";
checkEmployeePermissions($conn);*/
if (isset ($_GET['query'])) {
    $query = $_GET['query'];
    // Modify this query to search for 'Pair' and 'Meaning' columns in your numbermeanings table.
    $searchQuery = "SELECT * FROM numbermeanings WHERE Pair LIKE '%$query%' OR Meaning LIKE '%$query%'";
    $searchResult = mysqli_query($conn, $searchQuery);

    $results = array();
    while ($row = mysqli_fetch_assoc($searchResult)) {
        $results[] = $row;
    }
    echo json_encode($results);
}

if (isset ($_POST['addNumberMeaning'])) {
    if (!empty ($_POST['newPair']) && !empty ($_POST['newMeaning']) && !empty ($_POST['finance']) && !empty ($_POST['work']) && !empty ($_POST['fortune']) && !empty ($_POST['love']) && !empty ($_POST['health']) && !empty ($_POST['utterance']) && !empty ($_POST['mind']) && !empty ($_POST['charm']) && !empty ($_POST['personality']) && !empty ($_POST['learning']) && !empty ($_POST['type_id'])) {
        if (is_numeric($_POST['newPair'])) {
            $newPair = $_POST['newPair'];
            $newMeaning = $_POST['newMeaning'];
            $finance = $_POST['finance'];
            $work = $_POST['work'];
            $fortune = $_POST['fortune'];
            $love = $_POST['love'];
            $health = $_POST['health'];
            $utterance = $_POST['utterance'];
            $mind = $_POST['mind'];
            $charm = $_POST['charm'];
            $personality = $_POST['personality'];
            $learning = $_POST['learning'];
            $type_id = $_POST['type_id'];

            // Check if the pair already exists in the table
            $checkQuery = "SELECT * FROM numbermeanings WHERE Pair = ?";
            $checkStmt = mysqli_prepare($conn, $checkQuery);
            mysqli_stmt_bind_param($checkStmt, 's', $newPair);
            mysqli_stmt_execute($checkStmt);
            mysqli_stmt_store_result($checkStmt);

            if (mysqli_stmt_num_rows($checkStmt) > 0) {
                $_SESSION['error_message'] = "Pair already exists in the table";
            } else {
                $insertQuery = "INSERT INTO numbermeanings (Pair, Meaning, finance, work, fortune, love, health, utterance, mind, charm, personality, learning, type_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $insertStmt = mysqli_prepare($conn, $insertQuery);
                mysqli_stmt_bind_param($insertStmt, 'ssiiiiiiiiiii', $newPair, $newMeaning, $finance, $work, $fortune, $love, $health, $utterance, $mind, $charm, $personality, $learning, $type_id);

                if (mysqli_stmt_execute($insertStmt)) {
                    $_SESSION['success_message'] = "Number Meaning added successfully";
                } else {
                    $_SESSION['error_message'] = "Error adding Number Meaning: " . mysqli_error($conn);
                }
                mysqli_stmt_close($insertStmt);
            }
            mysqli_stmt_close($checkStmt);
        } else {
            $_SESSION['error_message'] = "กรุณามูลเป็นตัวเลข";
        }
    } else {
        $_SESSION['error_message'] = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
    }

}

if (isset ($_GET['delete'])) {
    $deleteID = $_GET['delete'];

    $deleteQuery = "DELETE FROM numbermeanings WHERE Pair = ?";
    $deleteStmt = mysqli_prepare($conn, $deleteQuery);
    mysqli_stmt_bind_param($deleteStmt, 'i', $deleteID);

    if (mysqli_stmt_execute($deleteStmt)) {
        $_SESSION['success_message'] = "Number Meaning deleted successfully";
    } else {
        $_SESSION['error_message'] = "Error deleting Number Meaning: " . mysqli_error($conn);
    }
    mysqli_stmt_close($deleteStmt);
}

$query = "SELECT * FROM numbermeanings";
$result = mysqli_query($conn, $query);
$numberMeanings = mysqli_fetch_all($result, MYSQLI_ASSOC);

$typeOptionsQuery = "SELECT * FROM types";
$typeOptionsResult = mysqli_query($conn, $typeOptionsQuery);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Numbermeaning</title>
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
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Nav Item - Dashboard -->
            <?php include ('menuli.php') ?>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="col-xl-3 col-md-6 mb-4" style="min-width: fit-content;">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                <h2 style="font-weight: bold;">ระบบจัดการเลขคู่มงคล</h2>
                            </div>
                            <div class="container-fluid">
                                <h1 class="h3 mb-4 text-gray-800">Number Meanings Management</h1>
                                <?php if (isset ($_SESSION['success_message']) || isset ($_SESSION['error_message'])): ?>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function () {
                                            <?php if (isset ($_SESSION['success_message'])): ?>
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
                                <div id="noResults" class="alert alert-warning" style="display: none;">
                                    Not Found.
                                </div>
                                <div class="form-group">
                                    <input type="text" id="searchInput" class="form-control"
                                        placeholder="Search by Pair or Meaning">
                                </div>
                                <script>
                                    $(document).ready(function () {
                                        $("#searchInput").keyup(function () {
                                            var searchText = $(this).val().toLowerCase();
                                            $("#numberMeaningsTableBody tr").each(function () {
                                                var rowData = $(this).text().toLowerCase();
                                                if (rowData.includes(searchText)) {
                                                    $(this).show();
                                                } else {
                                                    $(this).hide();
                                                }
                                            });

                                            if ($("#numberMeaningsTableBody tr:visible").length === 0) {
                                                $("#noResults").show();
                                            } else {
                                                $("#noResults").hide();
                                            }
                                        });
                                    });
                                </script>

                                <div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary">Add Number Meaning</h6>
                                    </div>
                                    <div class="card-body">
                                        <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                                            <div class="form-row">
                                                <div class="form-group col-md-2">
                                                    <label for="newPair">Pair</label>
                                                    <input type="text" class="form-control" id="newPair" name="newPair"
                                                        required>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label for="newMeaning">Meaning</label>
                                                    <input type="text" class="form-control" id="newMeaning"
                                                        name="newMeaning" required>
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="finance">Finance</label>
                                                    <input type="number" class="form-control" id="finance"
                                                        name="finance" required>
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="work">Work</label>
                                                    <input type="number" class="form-control" id="work" name="work"
                                                        required>
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="fortune">Fortune</label>
                                                    <input type="number" class="form-control" id="fortune"
                                                        name="fortune" required>
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="love">Love</label>
                                                    <input type="number" class="form-control" id="love" name="love"
                                                        required>
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="health">Health</label>
                                                    <input type="number" class="form-control" id="health" name="health"
                                                        required>
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="utterance">Utterance</label>
                                                    <input type="number" class="form-control" id="utterance"
                                                        name="utterance" required>
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="mind">Mind</label>
                                                    <input type="number" class="form-control" id="mind" name="mind"
                                                        required>
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="charm">Charm</label>
                                                    <input type="number" class="form-control" id="charm" name="charm"
                                                        required>
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="personality">Personality</label>
                                                    <input type="number" class="form-control" id="personality"
                                                        name="personality" required>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label for="learning">Learning</label>
                                                    <input type="number" class="form-control" id="learning"
                                                        name="learning" required>
                                                </div>

                                                <select class="form-control bg-light border-0 small" name="type_id"
                                                    required>
                                                    <?php
                                                    if ($typeOptionsResult) {
                                                        while ($row = mysqli_fetch_assoc($typeOptionsResult)) {
                                                            $selected = ($row['id'] == $type_id) ? 'selected' : ''; // Check if this option should be selected
                                                            echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['types_name'] . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>


                                            </div>
                                            <button type="submit" class="btn btn-primary"
                                                name="addNumberMeaning">Add</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">

                                    <!-- Display the fetched number meanings in a table -->
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>

                                                <th>คู่</th>
                                                <th>ความหมาย</th>
                                                <th>การเงิน</th>
                                                <th>การงาน</th>
                                                <th>โชคลาภ</th>
                                                <th>ความรัก</th>
                                                <th>สุขภาพ</th>
                                                <th>คำพูด</th>
                                                <th>จิตใจ</th>
                                                <th>เสน่ห์</th>
                                                <th>บุคลิกภาพ</th>
                                                <th>การเรียนรู้</th>
                                                <th>หมวดหมู่</th>
                                                <th>Edit</th>
                                                <th>Delete</th>
                                            </tr>
                                        </thead>
                                        <tbody id="numberMeaningsTableBody">
                                            <?php foreach ($numberMeanings as $numberMeaning): ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $numberMeaning['Pair']; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $meaning = $numberMeaning['Meaning'];
                                                        $shortenedMeaning = substr($meaning, 0, 30); // Display the first 30 characters as a preview
                                                        echo $shortenedMeaning;
                                                        $type_id = $numberMeaning['type_id'];
                                                        $type_query = "SELECT types_name FROM types WHERE id = '$type_id'";
                                                        $type_result = mysqli_query($conn, $type_query);
                                                        $type_row = mysqli_fetch_assoc($type_result);
                                                        ?>
                                                        <a href="#" data-toggle="modal"
                                                            data-target="#viewMeaningModal<?php echo $numberMeaning['Pair']; ?>">ดูเต็ม</a>
                                                    </td>
                                                    <!-- Add columns for each meaning here -->
                                                    <td>
                                                        <?php echo $numberMeaning['finance']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $numberMeaning['work']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $numberMeaning['fortune']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $numberMeaning['love']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $numberMeaning['health']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $numberMeaning['utterance']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $numberMeaning['mind']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $numberMeaning['charm']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $numberMeaning['personality']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $numberMeaning['learning']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $type_row['types_name']; ?>
                                                    </td>
                                                    <td>
                                                        <!-- Add an edit button for each row -->
                                                        <a
                                                            href="EditNumberMeaning.php?Pair=<?php echo $numberMeaning['Pair']; ?>">Edit</a>

                                                    </td>
                                                    <td>
                                                        <a href="?delete=<?php echo $numberMeaning['Pair']; ?>"
                                                            class="btn btn-danger">Delete</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>


                                <!-- Edit Number Meaning Modal -->
                                <div class="modal fade" id="editNumberMeaningModal" tabindex="-1" role="dialog"
                                    aria-labelledby="editNumberMeaningModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editNumberMeaningModalLabel">Edit Number
                                                    Meaning</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="editNumberMeaningForm"
                                                    action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                                                    <input type="hidden" id="editNumberMeaningId"
                                                        name="editNumberMeaningId">
                                                    <div class="form-group">
                                                        <input type="text" id="editedPair" name="editedPair"
                                                            class="form-control" placeholder="Edited Pair" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="text" id="editedMeaning" name="editedMeaning"
                                                            class="form-control" placeholder="Edited Meaning" required>
                                                    </div>
                                                    <!-- Add input fields for other data fields here -->
                                                    <div class="form-group">
                                                        <input type="text" id="editedFinance" name="editedFinance"
                                                            class="form-control" placeholder="Edited Finance" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="text" id="editedWork" name="editedWork"
                                                            class="form-control" placeholder="Edited Work" required>
                                                    </div>

                                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php foreach ($numberMeanings as $numberMeaning): ?>
                                    <div class="modal fade" id="viewMeaningModal<?php echo $numberMeaning['Pair']; ?>"
                                        tabindex="-1" role="dialog"
                                        aria-labelledby="viewMeaningModalLabel<?php echo $numberMeaning['Pair']; ?>"
                                        aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="viewMeaningModalLabel<?php echo $numberMeaning['Pair']; ?>">
                                                        ความหมาย</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <?php echo $numberMeaning['Meaning']; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <footer class="sticky-footer bg-white">
                                    <div class="container my-auto">
                                        <div class="copyright text-center my-auto">
                                            <span>Copyright &copy; Your Website 2020</span>
                                        </div>
                                    </div>
                                </footer>
                            </div>
                        </div>
                        <a class="scroll-to-top rounded" href="#page-top">
                            <i class="fas fa-angle-up"></i>
                        </a>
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