<?php
// Database connection
$servername = "localhost:3308"; // your server name
$username = "root"; // your database username
$password = ""; // your database password
$dbname = "test_db"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch total number of active assets
$sql = "SELECT COUNT(*) AS total_active_assets FROM assets WHERE status = 'active'";
$result = $conn->query($sql);

// Get the total number from the query result
$total_active_assets = 0;
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_active_assets = $row['total_active_assets'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Dashboard</title>
    <style>
        /* Keyframes for typing effect */
        @keyframes typing {
            from { width: 0; }
            to { width: 100%; }
        }

        @keyframes blink {
            0% { border-right: 2px solid rgba(255, 255, 255, 0.75); }
            100% { border-right: 2px solid transparent; }
        }

        @keyframes rotateIcon {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes rightToLeft {
            0% { transform: translateX(100%); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-image:url(image/dash.jpg); /* Path to your background image */
            background-size: cover; /* Cover the entire viewport */
            background-position: center; /* Center the image */
            color: #333;
        }

        .welcome-message {
            text-align: center;
            margin: 20px;
            padding: 20px;
            background: rgba(0, 51, 255, 0.8); /* Semi-transparent background */
            color: #ffffff;
            border-radius: 8px;
            font-size: 1.5rem;
            font-weight: bold;
            animation: fadeInUp 1s ease-out;
        }

        .typing-effect {
            overflow: hidden;
            white-space: nowrap;
            border-right: 2px solid rgba(255, 255, 255, 0.75);
            animation: typing 4s steps(40, end), blink 0.75s step-end infinite;
            display: inline-block;
        }

        .main-content {
            margin-left: 0;
            padding: 20px;
            width: 100%;
            display: flex;
            justify-content: flex-end;
            overflow: hidden;
        }

        .card-container {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            gap: 10px; /* Reduced gap */
            padding: 20px;
            animation: rightToLeft 1s ease-out;
            justify-content: flex-end;
        }

        .card {
            background-color: rgba(0, 51, 204, 0.7);
            color: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            padding: 20px;
            width: 250px; /* Reduced width */
            min-height: 200px;
            max-width: 250px;
            text-align: center;
            position: relative;
            transition: background-color 0.3s, box-shadow 0.3s;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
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
            background-color: rgba(0, 68, 204, 0.8);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .card a {
            text-decoration: none;
            color: inherit;
            display: block;
            height: 100%;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <div class="welcome-message">
        <span class="typing-effect">Welcome to the Asset Dashboard</span>
    </div>

    <div class="main-content">
        <!-- Card Section -->
        <div class="card-container">
            <!-- Asset Card displaying total active assets -->
            <div class="card">
                <a href="assets.php">
                    <i class="fa fa-box card-icon"></i>
                    <h3>ASSET</h3>
                    <p><?php echo $total_active_assets; ?> Active Assets</p>
                </a>
            </div>
            <!-- Other cards -->
            <div class="card">
                <a href="brands.php">
                    <i class="fa fa-tags card-icon"></i>
                    <h3>BRAND</h3>
                    <p>Manage your brands efficiently.</p>
                </a>
            </div>
            <div class="card">
                <a href="items_subcategory.php">
                    <i class="fa fa-list-alt card-icon"></i>
                    <h3>ITEM SUBCATEGORY</h3>
                    <p>Manage your item subcategory.</p>
                </a>
            </div>
            <div class="card">
                <a href="items.php">
                    <i class="fa fa-boxes card-icon"></i>
                    <h3>ITEM</h3>
                    <p>Manage your items efficiently.</p>
                </a>
            </div>
            <div class="card">
                <a href="wireless.php">
                    <i class="fa fa-wifi card-icon"></i>
                    <h3>WIRELESS</h3>
                    <p>Check your wireless devices.</p>
                </a>
            </div>
            <!-- New Feedback Card -->
            <div class="card">
                <a href="feedback.php"> <!-- Link to your feedback form -->
                    <i class="fa fa-comments card-icon"></i>
                    <h3>FEEDBACK</h3>
                    <p>Provide your valuable feedback.</p>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
