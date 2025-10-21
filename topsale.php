<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Ranking</title>
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-4 mb-4">Product Ranking</h1>
        <div class="row">
            <div class="col-md-6">
                <!-- Duration Selector -->
                <label for="durationSelector">Select Duration:</label>
                <select id="durationSelector" class="form-control mb-4">
                    <option value="7">7 Days</option>
                    <option value="14">14 Days</option>
                    <option value="30">30 Days</option>
                    <option value="365"selected>1 Year</option>
                </select>
                <!-- Ranked Types List -->
                <div id="rankedTypes" class="mb-4">
                    <!-- PHP code will populate this div with ranked types -->
                    <?php require('ranking_script.php'); ?>
                </div>
            </div>
        </div>
    </div><!-- Include Chart.js library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Include jQuery library -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- Include custom script -->
    <script >$(document).ready(function() {
    // Function to fetch and display ranking based on selected duration
    function fetchRanking(duration) {
        $.ajax({
            url: "ranking_script.php",
            method: "GET",
            data: { duration: duration },
            success: function(response) {
                $("#rankedTypes").html(response);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching ranking:", error);
            }
        });
    }

    // Event listener for duration selector change
    $("#durationSelector").change(function() {
        var duration = $(this).val();
        fetchRanking(duration);
    });

    // Initial fetch for default duration
    fetchRanking($("#durationSelector").val());
});
</script>
</body>
</html>
