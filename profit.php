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
<body>
    <div class="container" style="color: black;">
        <h1>Sales Report</h1>
        <div class="filter-container">
            <label for="interval">Select Interval:</label>
            <select name="interval" id="interval">
    <option value="day">Day</option>
    <option value="week">Week</option>
    <option value="month">Month</option>
    <option value="year" selected>Year</option> <!-- Adding selected attribute -->
</select>

        </div>
        <div id="chartContainer" class="chart-container"></div>
        <div id="salesTableContainer" class="table-container"></div>
    </div>

    <style>
        .sales-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sales-table th, .sales-table td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .sales-table th {
            background-color: #f2f2f2;
            text-align: left;
        }
        .sales-table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .sales-table tbody tr:hover {
            background-color: #ddd;
        }
    </style>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script>
    $(document).ready(function() {
    // Function to fetch sales report data and update the page
    function fetchSalesReport(interval) {
        $.ajax({
            url: 'get_sales_report.php',
            type: 'GET',
            data: { interval: interval },
            dataType: 'json',
            success: function(response) {
                $('#salesTableContainer').html(response.salesTable);

                // Parse the JSON data for the chart
                var data = JSON.parse(response.dataJson);

                // Reverse the order of the data array
                data.reverse();

                // Create the chart using Highcharts
                Highcharts.chart('chartContainer', {
                    title: {
                        text: 'Profit Over Time'
                    },
                    xAxis: {
                        title: {
                            text: 'Date'
                        },
                        categories: data.map(function(item) {
                            return item[0];
                        })
                    },
                    yAxis: [{
                        title: {
                            text: 'Amount'
                        },
                        labels: {
                            format: '{value}'
                        },
                        min: 0, // Ensure the yAxis starts from 0
                        opposite: false
                    }, {
                        title: {
                            text: 'Amount'
                        },
                        labels: {
                            format: '{value}'
                        },
                        min: 0, // Ensure the yAxis starts from 0
                        opposite: true
                    }],
                    series: [{
                        name: 'Profit',
                        data: data.map(function(item) {
                            return item[1];
                        }),
                        yAxis: 0
                    },]
                });

            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    // Fetch sales report data on page load
    fetchSalesReport($('#interval').val());

    // Update sales report data when interval changes
    $('#interval').change(function() {
        var selectedInterval = $(this).val();
        fetchSalesReport(selectedInterval);
    });
});

    </script>
</body>
</html>
