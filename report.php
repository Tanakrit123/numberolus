<?php
session_start();
include ('connection.php');

$totalUsersQuery = "SELECT COUNT(*) AS total_users FROM user";
$totalUsersResult = mysqli_query($conn, $totalUsersQuery);
$totalUsers = mysqli_fetch_assoc($totalUsersResult)['total_users'];

// Count Online Users
$onlineUsersQuery = "SELECT COUNT(*) AS online_users FROM user WHERE status = 1";
$onlineUsersResult = mysqli_query($conn, $onlineUsersQuery);
$onlineUsers = mysqli_fetch_assoc($onlineUsersResult)['online_users'];


$totaladminQuery = "SELECT COUNT(*) AS total_admin FROM employee";
$totaladminResult = mysqli_query($conn, $totaladminQuery);
$totaladmin = mysqli_fetch_assoc($totaladminResult)['total_admin'];

// Count Online Users
$onlineadminQuery = "SELECT COUNT(*) AS online_admin FROM employee WHERE status = 1";
$onlineadminResult = mysqli_query($conn, $onlineadminQuery);
$onlineadmin = mysqli_fetch_assoc($onlineadminResult)['online_admin'];

$categoryQuery = "SELECT types.types_name, COALESCE(COUNT(auspicious_value.number), 0) AS count_number
FROM types
INNER JOIN numbermeanings ON types.id = numbermeanings.type_id
LEFT JOIN auspicious_value ON numbermeanings.Pair = auspicious_value.number
WHERE auspicious_value.id_product IN (SELECT id FROM product WHERE status = 1) OR auspicious_value.number IS NULL
GROUP BY types.id";

$categoryResult = mysqli_query($conn, $categoryQuery);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sold Record</title>
    <link rel="stylesheet" href="vendor/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="css/sb-admin-2.min.css">
    <link rel="icon" href="unnamed.png">
</head>
<style>#exportButton {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1000; /* Ensure it's above other elements */
}
</style>
<body id="page-top">
<button id="exportButton" class="btn btn-primary btn-icon-split">
    <span class="icon text-white-50">
        <i class="fas fa-file-export"></i> <!-- Replace 'fa-file-export' with the desired SB Admin 2 icon class -->
    </span>
    <span class="text">Export to Excel</span>
</button>

    <div id="wrapper">

        <?php include ('menuli.php'); ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">

                                <h6 class="m-0 font-weight-bold text-primary">จำนวนสมาชิก</h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">ทั้งหมด:
                                    <?php echo $totalUsers; ?>
                                </p>
                                <p class="mb-0">สถานะออนไลน์:
                                    <?php echo $onlineUsers; ?>
                                </p>
                            </div>
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-danger">จำนวนผู้ดูแลระบบ</h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">ทั้งหมด:
                                    <?php echo $totaladmin; ?>
                                </p>
                                <p class="mb-0">สถานะออนไลน์:
                                    <?php echo $onlineadmin; ?>
                                </p>
                                <h3>จำนวนสมาชิกที่สมัคร</h1>
                                    <label for="interval"></label>
                                    <select name="interval" id="interval">
                                        <option value="day">วันนี้</option>
                                        <option value="week">สัปดาห์นี้</option>
                                        <option value="month">เดือนนี้</option>
                                        <option value="year">ปีนี้</option>
                                        <option value="all">ทั้งหมด</option>
                                    </select>

                                    <div id="registrationCount"></div>

                                    <script>
                                        $(document).ready(function () {
                                            // Function to fetch and display user registration counts
                                            function fetchRegistrationCount(interval) {
                                                $.ajax({
                                                    url: 'fetch_registration_count.php',
                                                    type: 'GET',
                                                    data: { interval: interval },
                                                    dataType: 'text',
                                                    success: function (response) {
                                                        $('#registrationCount').text('จำนวน: ' + response);
                                                    },
                                                    error: function (xhr, status, error) {
                                                        console.error(xhr.responseText);
                                                    }
                                                });
                                            }

                                            // Fetch and display registration count on page load
                                            fetchRegistrationCount($('#interval').val());

                                            // Update registration count when interval changes
                                            $('#interval').change(function () {
                                                var selectedInterval = $(this).val();
                                                fetchRegistrationCount(selectedInterval);
                                            });
                                        });
                                    </script>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <div class="col-md-7">
                        <h3 class="mb-4">จำนวนสมาชิกที่เข้าชม</h3>
                        <?php include ('visitchart.php') ?>
                    </div>
                </div>
                <h1 class="h3 mb-4 text-gray-800">Product Sales List</h1>
                <select style="width: 200px;" id="durationSelector" class="form-control mb-4">
                    <option value="all" selected>ทั้งหมด</option>
                    <option value="day">วันนี้</option>
                    <option value="week">สัปดาห์นี้</option>
                    <option value="month">เดือนนี้</option>
                    <option value="year">ปีนี้</option>
                </select>
                <div id="pagination" class="d-flex "></div>
                <div class="table-responsive">
                    <p>ยอดขาย: <span id="totalSoldCount"></span></p>
                    <table style="background-color: gray; width: 70%;" class="table table-bordered"
                        id="productSalesTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ผู้ให้บริการ</th>
                                <th>เบอร์</th>
                                <th>ราคา</th>
                                <th>วัน/เวลา ที่ขาย</th>
                            </tr>
                        </thead>
                        <tbody id="productTableBody"></tbody>
                    </table>
                </div>
                <div id="loadingIndicator" style="display: none;">Loading...</div>
                <iframe src="profit.php" width="700" height="35%" frameborder="0"></iframe>
                <iframe src="topsale.php" width="700" height="35%" frameborder="0"></iframe>
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">หมวดหมู่สินค้าเหลือ</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>หมวดหมู่</th>
                                        <th>จำนวน</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($row = mysqli_fetch_assoc($categoryResult)) {
                                        ?>
                                        <tr>
                                            <td>
                                                <?php echo $row['types_name']; ?>
                                            </td>
                                            <td>
                                                <?php echo $row['count_number']; ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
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
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>

    <!-- Custom script for fetching product sales data -->
    <script>
        $(document).ready(function () {
            var currentPage = 1;
            var isLoading = false;

            // Function to fetch product sales data based on duration and pagination
            function fetchProductSales(duration, page) {
                if (isLoading) return;

                isLoading = true;
                $('#loadingIndicator').show();

                $.ajax({
                    url: 'fetch_records.php',
                    method: 'GET',
                    data: { duration: duration, page: page },
                    success: function (response) {
                        $('#productTableBody').html(response.html);

                        // Update pagination
                        var totalPages = Math.ceil(response.totalCount / 10);
                        $('#pagination').html('');
                        for (var i = 1; i <= totalPages; i++) {
                            $('#pagination').append('<button class="pageBtn btn btn-primary" value="' + i + '">' + i + '</button>');
                        }

                        // Update total sold count
                        $('#totalSoldCount').text(response.totalSoldCount);

                        isLoading = false;
                        $('#loadingIndicator').hide();
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                        isLoading = false;
                        $('#loadingIndicator').hide();
                    }
                });
            }

            // Initial fetch for the first page
            fetchProductSales($('#durationSelector').val(), 1);

            // Duration selector change event
            $('#durationSelector').change(function () {
                currentPage = 1;
                fetchProductSales($(this).val(), 1);
            });

            // Pagination button click event
            $(document).on('click', '.pageBtn', function () {
                currentPage = parseInt($(this).val());
                fetchProductSales($('#durationSelector').val(), currentPage);
            });
        });

    </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
<script>
    document.getElementById('exportButton').addEventListener('click', function() {
        // Function to gather all HTML content and convert it to Excel
        function exportToExcel() {
            const wb = XLSX.utils.book_new();
            const sheets = [];

            // Function to convert a table to Excel sheet
            function tableToSheet(tableId) {
                const table = document.getElementById(tableId);
                const ws = XLSX.utils.table_to_sheet(table);
                return ws;
            }

            // Add the main table to the workbook
            const mainTableSheet = tableToSheet('productSalesTable');
            sheets.push(mainTableSheet);

            // Extract table content from the iframe with src="profit.php"
            const iframeProfit = document.querySelector('iframe[src="profit.php"]');
            if (iframeProfit) {
                const iframeDoc = iframeProfit.contentDocument || iframeProfit.contentWindow.document;
                const iframeTables = iframeDoc.querySelectorAll('table');
                iframeTables.forEach((table, j) => {
                    const ws = XLSX.utils.table_to_sheet(table);
                    sheets.push(ws);
                });
            } else {
                console.error('No iframe found with src="profit.php"');
            }

            // Extract table content from the category product table
            const categoryTable = document.getElementById('dataTable');
            if (categoryTable) {
                const categoryWs = XLSX.utils.table_to_sheet(categoryTable);
                sheets.push(categoryWs);
            } else {
                console.error('No table found with id="dataTable"');
            }

            // Save all sheets in the workbook
            sheets.forEach((sheet, i) => {
                XLSX.utils.book_append_sheet(wb, sheet, `Sheet ${i + 1}`);
            });

            // Save the workbook
            XLSX.writeFile(wb, 'exported_data.xlsx');
        }

        exportToExcel();
    });
</script>


</body>

</html>