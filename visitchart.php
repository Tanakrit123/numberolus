<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Visit History Chart</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <canvas id="visitChart" width="800" height="400"></canvas>

    <div style="position: absolute; top: 20px; right: 20px;">
        <label for="filter"></label>
        <select id="filter">
            <option value="today">วัน</option>
            <option value="week">สัปดาห์</option>
            <option value="month">30วันที่ผ่านมา</option>
            <option value="year">เดือน</option>
            <option value="all">ปี</option>
        </select>
    </div>

    <script>
        // Function to fetch visit data based on selected filter
        function fetchVisitData(timeRange) {
            return new Promise(function(resolve, reject) {
                var xhr = new XMLHttpRequest();
                xhr.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        resolve(JSON.parse(this.responseText));
                    }
                };
                xhr.open("GET", "fetch_visit_data.php?timeRange=" + timeRange, true);
                xhr.send();
            });
        }
// Function to update the chart with fetched data
function updateChart(data) {
    var ctx = document.getElementById('visitChart').getContext('2d');
    
    // Check if a chart exists and destroy it
    if (window.visitChart instanceof Chart) {
        window.visitChart.destroy();
    } else {
        window.visitChart = null;
    }
    
    window.visitChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.map(entry => entry.date_time),
            datasets: [{
                label: 'Number of Visits',
                data: data.map(entry => entry.visit_count),
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            plugins: {
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    formatter: function(value, context) {
                        return value;
                    }
                }
            },
            scales: {
                xAxes: [{
                    type: 'time',
                    time: {
                        unit: 'day'
                    },
                    scaleLabel: {
                        display: true,
                        labelString: 'Date and Time'
                    }
                }],
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        precision: 0
                    },
                    scaleLabel: {
                        display: true,
                        labelString: 'Number of Visits'
                    }
                }]
            }
        }
    });
}



        // Function to handle filter change event
        document.getElementById('filter').addEventListener('change', function() {
            var filter = this.value;
            fetchVisitData(filter).then(data => {
                // Update the chart with the fetched data
                updateChart(data);
            }).catch(error => {
                console.error('Error fetching data:', error);
            });
        });

        // Initial update of chart with today's data
        fetchVisitData('today').then(data => {
            updateChart(data);
        }).catch(error => {
            console.error('Error fetching data:', error);
        });
    </script>
</body>
</html>
