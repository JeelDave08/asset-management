<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #87CEEB; /* Sky blue background */
            margin: 0;
            padding: 20px;
            text-align: center; /* Center the content */
            animation: fadeIn 1s ease-in; /* Animation for fade in */
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        h2 {
            color: #333;
            font-size: 2.5em; /* Increased font size */
            margin-bottom: 10px; /* Space below the heading */
            animation: slideIn 1s ease; /* Animation for slide in */
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        p {
            font-size: 1.2em; /* Slightly larger font size for paragraph */
            margin-bottom: 20px; /* Space below the paragraph */
            animation: fadeIn 1.5s ease; /* Animation for fade in */
        }

        img {
            width: 300px; /* Set a specific width */
            height: auto; /* Maintain aspect ratio */
            max-width: 100%; /* Responsive image */
            margin: 20px 0; /* Add some space around the image */
            border-radius: 10px; /* Rounded corners for the image */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Shadow effect */
            animation: popIn 0.5s ease; /* Animation for image */
        }

        @keyframes popIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s; /* Smooth background transition */
        }

        a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h2>Thank You for Your Feedback!</h2>
    <p>Your feedback has been submitted successfully. We appreciate your input!</p>
    
    <!-- Add your image here -->
    <img src="image/jeel.jpg.gif" alt="Thank You Image"> <!-- Replace with your image file path -->
    
    <a href="index.php">Go back to the feedback form</a>
</body>
</html>
