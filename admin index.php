<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- For icons -->
    <style>
        /* Basic styling for the page */
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: Arial, sans-serif;
        }

        /* Header section styling */
        header {
            background-color: lightblue;
            color: darkblue;
            padding: 40px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        /* Heading styling */
        header h1 {
            margin: 0;
            font-size: 36px;
        }

        /* Full-page image styling */
        .full-page-image {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image:url(image/admin.jpg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Styling for login and pin boxes */
        .box-container {
            background-color: rgba(173, 216, 230, 0.9); /* Light blue background */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            animation: bounce 2s infinite ease-in-out; /* Continuous animation */
            margin: 0 20px;
        }

        .box-container input[type="text"],
        .box-container input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid darkblue;
            border-radius: 5px;
            font-size: 16px;
        }

        .box-container button {
            padding: 10px 20px;
            background-color: darkblue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
        }

        .box-container button:hover {
            background-color: #0056b3;
        }

        /* Continuous bounce animation */
        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        /* Flexbox to center the boxes */
        .center-boxes {
            display: flex;
            justify-content: space-around;
            align-items: center;
            width: 100%;
            max-width: 900px;
        }

        /* Icon and text alignment */
        .box-container h2 {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .box-container h2 i {
            margin-right: 10px;
        }

    </style>
</head>
<body>

<header>
    <h1>Hello Admin</h1>
</header>

<!-- Full-page background image with centered boxes -->
<div class="full-page-image">
    <div class="center-boxes">
        <!-- Login Box -->
        <div class="box-container">
            <h2><i class="fas fa-user"></i> Admin Login</h2> <!-- Added icon here -->
            <form action="sidebar.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
        </div>

        <!-- Pin Box -->
        <div class="box-container">
            <h2><i class="fas fa-key"></i> Pin</h2> <!-- Added icon here -->
            <form action="pin.php" method="POST">
                <input type="password" name="pin" placeholder="4-Digit Pin" maxlength="4" required>
                <button type="submit">Submit Pin</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
