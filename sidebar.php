<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar Example</title>
    <style>
        /* Basic reset and layout styles */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column; /* Ensure layout flows from top to bottom */
        }

        /* Animated Banner */
        .animated-banner {
            background-color: #0033FF; /* Bright blue background */
            color: #FFFFFF; /* White text */
            text-align: center;
            padding: 5px;
            font-size: 1.5rem;
            font-weight: bold;
            height: 50px; /* Adjust height if needed */
            position: relative; /* Positioning for the marquee */
            overflow: hidden; /* Hide overflow of the marquee text */
        }

        .marquee {
            display: inline-block;
            white-space: nowrap; /* Ensure text does not wrap */
            animation: marquee 10s linear infinite; /* Adjust duration as needed */
        }

        @keyframes marquee {
            0% {
                transform: translateX(100%); /* Start off-screen to the right */
            }
            100% {
                transform: translateX(-100%); /* End off-screen to the left */
            }
        }

        /* Sidebar with scroll effect */
        .sidebar {
            width: 200px;
            height: 100vh;
            background-color: #002d72; /* Dark blue background */
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-start; /* Align items to the top */
            padding: 20px 0;
            transition: width 0.3s, transform 0.3s, background-color 0.3s; /* Smooth transition for width, transform, and background-color */
            animation: slideIn 0.5s ease-out; /* Slide-in animation */
            overflow-y:auto; /* Enable vertical scrolling if content exceeds the height */
            overflow-x: hidden; /* Prevent horizontal scrolling */
            z-index: 1000; /* Ensure the sidebar is on top */
        }

        @keyframes slideIn {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Animated background color */
        @keyframes sidebarBackgroundColor {
            0% {
                background-color: #002d72; /* Initial dark blue */
            }
            50% {
                background-color: #003d82; /* Slightly lighter blue */
            }
            100% {
                background-color: #002d72; /* Back to initial dark blue */
            }
        }
		.side-header {
            text-align: center; /* Center the content horizontally */
            margin-bottom: 20px; /* Space below the header */
            padding: 5px;
            margin-bottom: -15px;
        }

        .side-header img {
            width: 100px; /* Adjust width as needed */
            height: auto; /* Maintain aspect ratio */
            display: block; /* Ensure the image is centered */
            margin: 0 auto; /* Center image horizontally */
        }

        .side-header h3 {
            color: #fff; /* White text color */
            font-size: 1.2rem; /* Adjust font size as needed */
            margin-top: 10px; /* Space between image and text */
        }

        /* Apply the background color animation */
        .sidebar:hover {
            animation: sidebarBackgroundColor 3s ease-in-out infinite; /* Change background color on hover */
        }

        .sidebar .title {
            display: flex;
            align-items: center;
            justify-content: center; /* Center the image horizontally */
            color: #fff;
            margin-bottom: 20px;
            padding: 10px;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .sidebar .title img {
            width: 100px; /* Adjust width as needed */
            height: auto; /* Maintain aspect ratio */
            animation: pulse 2s infinite; /* Apply pulse animation */
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
            flex-grow: 1; /* Ensure the list takes up remaining space */
            overflow-y: auto; /* Enable scrolling within the list */
        }

        .sidebar ul li {
            margin: 20px 0;
        }

        .sidebar ul li a {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s, box-shadow 0.3s; /* Smooth transition for background-color, color, and box-shadow */
            position: relative;
        }

        .sidebar ul li a i {
            margin-right: 10px;
            font-size: 20px; /* Icon size */
            transition: transform 0.3s, color 0.3s;
        }

        .sidebar ul li a:hover {
            background-color: #0056b3; /* Lighter blue on hover */
            color: #ffd700; /* Gold color for text on hover */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Add shadow effect on hover */
        }

        .sidebar ul li a:hover i {
            transform: rotate(360deg); /* Rotate icon on hover */
            color: #ffd700; /* Change icon color on hover */
        }

        .sidebar ul li a.active {
            background-color: #001f4d; /* Even darker blue for active link */
        }

        /* Pulse animation for the Brand icon */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.2);
                color: #ffd700; /* Gold color during pulse */
            }
            100% {
                transform: scale(1);
            }
        }

        /* Animation for rotating icons in cards */
        @keyframes rotateIcon {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        /* Animation for right-to-left movement of cards */
        @keyframes rightToLeft {
            0% {
                transform: translateX(100%);
                opacity: 0;
            }
            100% {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .main-content {
            margin-left: 200px; /* Adjust margin to fit the sidebar */
            padding: 20px;
            width: calc(100% - 200px); /* Adjust width to fit the sidebar */
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px; /* Space below the cards */
            animation: rightToLeft 1s ease-out; /* Apply right-to-left animation */
        }

        .card {
            background-color: #0033CC; /* Dark blue background */
            color: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 30%; /* Adjust width on smaller screens */
            height: 110px;
            max-width: 180px; /* Limit width of each card */
            text-align: center; /* Center text and icon */
            position: relative; /* Ensure that the icon animation is contained */
            transition: background-color 0.3s, box-shadow 0.3s; /* Smooth transition for background-color and box-shadow */
        }

        .card h3 {
            margin-top: 0;
            font-size: 1.2rem;
        }

        .card .card-icon {
            font-size: 40px; /* Adjust icon size */
            color: #FFFFFF; /* White color for icons */
            margin-bottom: 10px; /* Space between icon and text */
            animation: rotateIcon 2s linear infinite; /* Rotate animation */
        }

        .card:hover {
            background-color: #0044CC; /* Slightly lighter blue on hover */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Add shadow effect on hover */
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Animated Banner Section -->
    <div class="animated-banner">
        <div class="marquee">
            <p>Welcome to Your Dashboard! Explore the latest updates.</p>
        </div>
    </div>

    <div class="sidebar" id="mySidebar">
        <div class="side-header">
            <img src="logo.jpg" width="100" height="100" align="center"> 
            <h3>Hello, Admin</h3>
        </div>

        <ul>
            <li><a href="?page=home" class="<?= (!isset($_GET['page']) || $_GET['page'] == 'home') ? 'active' : '' ?>"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="?page=brand" class="<?= (isset($_GET['page']) && $_GET['page'] == 'brand') ? 'active' : '' ?>"><i class="fa fa-tag"></i> Brand</a></li>
            <li><a href="?page=item-category" class="<?= (isset($_GET['page']) && $_GET['page'] == 'item-category') ? 'active' : '' ?>"><i class="fa fa-th-list"></i> Item Category</a></li>
            <li><a href="?page=item-subcategory" class="<?= (isset($_GET['page']) && $_GET['page'] == 'item-subcategory') ? 'active' : '' ?>"><i class="fa fa-cogs"></i> Item Subcategory</a></li>
            <li><a href="?page=item" class="<?= (isset($_GET['page']) && $_GET['page'] == 'item') ? 'active' : '' ?>"><i class="fa fa-box"></i> Item</a></li>
            <li><a href="?page=wireless" class="<?= (isset($_GET['page']) && $_GET['page'] == 'wireless') ? 'active' : '' ?>"><i class="fa fa-signal"></i> Wireless</a></li>
<li><a href="logout.php" class="logout"><i class="fa fa-sign-out-alt"></i> Logout</a></li> <!-- Logout Option -->
        </ul>
    </div>

    <div class="main-content">
        <!-- PHP content area -->
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : 'home'; // Default page

        switch ($page) {
            case 'home':
                include 'home.php';
                break;
            case 'brand':
                include 'brand.php';
                break;
            case 'view_brand':
                include 'view_brand.php';
                break;
            case 'edit_brand':
                include 'edit_brand.php';
                break;    
            case 'add_brand':
                include 'add_brand.php';
                break;    
            case 'item-category':
                include 'item-category.php';
                break;
            case 'view_itemcategory':
                include 'view_itemcategory.php';
                break;
            case 'edit_itemcategory':
                include 'edit_itemcategory.php';
                break;
            case 'add_itemcategory':
                include 'add_itemcategory.php';
                break;
            case 'item-subcategory':
                include 'item-subcategory.php';
                break;
            case 'view_subcategory':
                include 'view_subcategory.php';
                break;
            case 'edit_subcategory':
                include 'edit_subcategory.php';
                break;
            case 'add_subcategory':
                include 'add_subcategory.php';
                break;
            case 'item':
                include 'item.php';
                break;
            case 'view_item':
                include 'view_item.php';
                break;
            case 'edit_item':
                include 'edit_item.php';				
				break;           
			 case 'add_item':
                include 'add_item.php';
                break;
            case 'wireless':
                include 'wireless.php';
                break;
                echo '<h1>Welcome to the Admin Panel</h1>';
                echo '<p>Please select a section from the sidebar.</p>';
                break;
        }
        ?>
    </div>
</body>
</html>
