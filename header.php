<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost:3308";
$username = "root";
$password = "";
$dbname = "test_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $status = $_POST['status'];

    $sql = "INSERT INTO item_category (name, status) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $name, $status);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: sidebar.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fetch active categories from the database
$sql = "SELECT name FROM item_category WHERE status = 'active'";
$result = mysqli_query($conn, $sql);

// Check for query execution errors
if (!$result) {
    die("Error fetching categories: " . mysqli_error($conn));
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
    <link rel="stylesheet" href="styles.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @keyframes slideIn {
            0% {
                transform: translateX(-100%);
                opacity: 0;
            }
            50% {
                transform: translateX(0);
                opacity: 1;
            }
            100% {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes boxAnimation {
            0% {
                transform: scale(1);
                background-color: transparent;
            }
            50% {
                transform: scale(1.1);
                background-color: #f0f0f0;
            }
            100% {
                transform: scale(1);
                background-color: transparent;
            }
        }
        
        .animate-text {
            display: inline-block;
            animation: slideIn 2s ease-out infinite;
        }
        
        .register-box {
            display: inline-block;
            animation: boxAnimation 2s ease-in-out infinite;
            padding: 8px 16px;
            border: 2px solid white;
            border-radius: 5px;
            background-color: transparent;
            color: white;
            text-decoration: none;
        }
        
        .header-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: darkblue; /* Dark blue background */
            padding: 10px 20px; /* Standard padding for medium size */
            color: white;
        }

        .logo-image {
            height: 60px; /* Standard size for logo image */
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }

        nav li {
            position: relative;
            margin-right: 20px; /* Space between menu items */
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 16px; /* Medium text size */
            padding: 8px;
            display: inline-block;
        }

        h1 {
            margin: 0;
            font-size: 30px;
            background-color: darkblue;
            padding: 10px;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%; /* Positioned below the parent */
            left: 0;
            width: 200px; /* Fixed width for dropdown menu */
            background-color: darkblue;
            padding: 10px;
            list-style: none;
            margin: 0;
        }

        .submenu-menu {
            display: none;
            position: absolute;
            left: 100%;
            top: 0;
            background-color: darkblue;
            padding: 10px;
            list-style: none;
            margin: 0;
            width: 200px; /* Fixed width for submenu */
        }

        .submenu:hover .submenu-menu {
            display: block;
        }

        .dropdown-menu li, .submenu-menu li {
            margin-bottom: 8px; /* Space between menu items */
        }

        .dropdown-menu li:last-child, .submenu-menu li:last-child {
            margin-bottom: 0; /* No bottom margin for the last item */
        }

        .register-login {
            display: flex;
            gap: 20px;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <a href="index.php">
                    <img src="image/asset3.jpg" alt="ASSET Logo" class="logo-image">
                </a>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php"><h1 class="animate-text"><i class="fas fa-home"></i> Home</h1></a></li>
                    <li><a href="details.php"><h1 class="animate-text"><i class="fas fa-info-circle"></i> Details</h1></a></li>
                    <!-- Dropdown Menu for Categories -->
                    <li class="dropdown">
                        <a href="#"><h1 class="animate-text"><i class="fas fa-th"></i> Categories</h1></a>
                        <ul class="dropdown-menu">
                            <?php
                            // Display categories
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    // Display each category
                                    echo '<li><span class="animate-text">' . htmlspecialchars($row['name']) . '</span></li>';
                                }
                            } else {
                                echo '<li><span class="animate-text">No active categories</span></li>';
                            }
                            ?>
                        </ul>
                    </li>
                    <!-- Dropdown Menu for Used -->
                    <li class="dropdown">
                        <a href="#"><h1 class="animate-text"><i class="fas fa-cogs"></i> Used</h1></a>
                        <ul class="dropdown-menu">
                            <li><span class="animate-text">Asset Discovery and Inventory</span></li>
                            <li><span class="animate-text">Asset Tracking</span></li>
                            <li><span class="animate-text">License Compliance</span></li>
                            <li><span class="animate-text">Cost Management</span></li>
                            <li><span class="animate-text">Lifecycle Management</span></li>
                            <li><span class="animate-text">Security and Risk Management</span></li>
                            <li><span class="animate-text">Asset Optimization</span></li>
                        </ul>
                    </li>
                </ul>
            </nav>
            <div class="register-login">
                <a href="login.html" class="register-box">Login</a>
                <a href="register.html" class="register-box">Register</a>
            </div>
        </div>
    </header>
</body>
</html>
