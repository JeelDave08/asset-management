<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animated Pie Chart with Percentages</title>

    <!-- Load the Google Charts library -->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <script type="text/javascript">
        // Load the Visualization API and the corechart package.
        google.charts.load('current', {'packages':['corechart']});

        // Set a callback to run when the Google Visualization API is loaded.
        google.charts.setOnLoadCallback(drawChart);

        // Callback that creates and populates the pie chart.
        function drawChart() {
            // Create the data table for the pie chart.
            var data = google.visualization.arrayToDataTable([
                ['Item', 'Quantity'],
                ['Laptop', 12],
                ['CPU', 8],
                ['Mouse', 15],
                ['Keyboard', 10],
                ['Wireless Mouse', 5],
                ['Headphone', 9],
                ['Charging', 6],
                ['AC', 4],
                ['Camera', 7],
                ['WiFi', 11],
                ['Phone', 13]
            ]);

            // Set chart options with animation enabled
            var options = {
                title: 'Device Distribution',
                width: 600,
                height: 400,
                animation: {
                    startup: true,  // Animation runs when chart is first drawn
                    duration: 2000, // Duration of the animation in milliseconds
                    easing: 'out'   // Easing function for smooth animation
                },
                pieHole: 0.0,  // Ensures full-round pie chart (no donut hole)
                pieSliceText: 'percentage',  // Display percentages on slices
                legend: {
                    position: 'right',
                    textStyle: {fontSize: 12}
                }
            };

            // Instantiate and draw the pie chart with animation.
            var chart = new google.visualization.PieChart(document.getElementById('piechart'));
            chart.draw(data, options);
        }
    </script>

    <style>
        /* Global styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f7;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            text-align: center;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 650px;
            width: 100%;
        }

        h2 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        #piechart {
            animation: fadeIn 2s ease-in-out; /* Animation effect */
        }

        /* Keyframes for fade-in effect */
        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>ASSET SUBCATEGORY CHART </h2>
        <!-- Pie chart will be rendered here -->
        <div id="piechart" style="width: 100%; max-width: 600px; height: 400px;"></div>
    </div>
</body>
</html>
