<?php
// Database connection
$conn = new mysqli('localhost:3308', 'root', '', 'test_db');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize counts
$total_assets = 0;
$total_repairs = 0;

// Check if the assets table exists and fetch total assets
$total_assets_query = "SHOW TABLES LIKE 'assets'";
$table_check_result = $conn->query($total_assets_query);

if ($table_check_result && $table_check_result->num_rows > 0) {
    $total_assets_query = "SELECT COUNT(*) AS total FROM assets";
    $total_assets_result = $conn->query($total_assets_query);
    if ($total_assets_result) {
        $total_assets_row = $total_assets_result->fetch_assoc();
        $total_assets = $total_assets_row['total'];
    } else {
        echo "Error in total assets query: " . $conn->error;
    }
}

// Fetch total repairs
$total_repairs_query = "SELECT COUNT(*) AS total FROM repairs";
$total_repairs_result = $conn->query($total_repairs_query);
if ($total_repairs_result) {
    $total_repairs_row = $total_repairs_result->fetch_assoc();
    $total_repairs = $total_repairs_row['total'];
} else {
    echo "Error in total repairs query: " . $conn->error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Animation for rotating icons */
        @keyframes rotateIcon {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        /* Animation for right-to-left movement of cards */
        @keyframes rightToLeft {
            0% { transform: translateX(100%); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }
        /* Animation for pie chart fade-in */
        @keyframes fadeIn {
            0% { opacity: 0; transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f0f4f7;
        }

        .main-content {
            margin-left: 90px;
            padding: 10px;
            width: calc(100% - 90px);
            overflow: hidden;
        }

        .card-container {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            gap: 20px;
            padding: 10px 20px;
            animation: rightToLeft 1s ease-out;
        }

        .card {
            background-color: #0033CC;
            color: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 300px;
            min-height: 150px;
            max-width: 230px;
            text-align: center;
            position: relative;
            transition: background-color 0.3s, box-shadow 0.3s;
            opacity: 0;
            transform: translateX(50px);
            animation: rightToLeft 1s ease-out forwards;
        }

        .card h3 {
            margin-top: 0;
            font-size: 1.2rem;
        }

        .card .card-icon {
            font-size: 40px;
            color: #FFFFFF;
            margin-bottom: 10px;
            animation: rotateIcon 2s linear infinite;
        }

        .card p {
            margin: 0;
            font-size: 0.9rem;
        }

        .card:hover {
            background-color: #0044CC;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .pie-chart-container {
            text-align: center;
            padding: 20px;
            margin-top: 20px;
        }

        #piechart {
            width: 80%;
            max-width: 800px;
            height: 500px;
            margin: 0 auto;
            animation: fadeIn 2s ease-in-out;
            border: 5px solid #0033CC;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
    </style>
    <!-- Load the Google Charts library -->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        google.charts.load('current', {'packages':['corechart']});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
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

            var options = {
                title: 'Device Distribution',
                width: '100%',
                height: '100%',
                animation: {
                    startup: true,
                    duration: 2000,
                    easing: 'out'
                },
                pieSliceText: 'percentage',
                legend: { position: 'right', textStyle: { fontSize: 12 } }
            };

            var chart = new google.visualization.PieChart(document.getElementById('piechart'));
            chart.draw(data, options);
        }
    </script>
</head>
<body>
    <div class="main-content">
        <div class="card-container">
            <a href="asset.php" class="card"> <!-- Link to the asset page -->
                <i class="fa fa-cube card-icon"></i>
                <h3>ASSET</h3>
                <p>Total Assets: <?php echo $total_assets; ?></p>
            </a>
            <a href="repair.php" class="card">
                <i class="fa fa-tools card-icon"></i>
                <h3>IN REPAIR</h3>
                <p>Total Repairs: <?php echo $total_repairs; ?></p>
            </a>
            <div class="card">
                <i class="fa fa-trash card-icon"></i>
                <h3>DEAD STOCK</h3>
                <p>Showing Total Dead Stock in Asset & Maintenance.</p>
            </div>
            <a href="warranty.php" class="card"> <!-- Link to the warranty page -->
                <i class="fa fa-calendar-check card-icon"></i>
                <h3>WARRANTY</h3>
                <p>Showing All Warranties in Asset & Maintenance.</p>
            </a>
        </div>
    </div>

    <div class="pie-chart-container">
        <h2>ASSET BY SUB CATEGORY</h2>
        <div id="piechart"></div>
    </div>

    <?php
    // Close the connection
    $conn->close();
    ?>
</body>
</html>
