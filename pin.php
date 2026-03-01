<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Pin Page</title>
    <style>
        /* Basic styling for the page */
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Pin entry form styling */
        .pin-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .pin-container h2 {
            margin-bottom: 20px;
        }

        .pin-input {
            font-size: 24px;
            padding: 10px;
            width: 80px;
            text-align: center;
            border: 2px solid lightblue;
            border-radius: 5px;
        }

        .submit-btn {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: lightblue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background-color: #0073e6;
        }

        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="pin-container">
    <h2>Enter Your 4-Digit Pin</h2>
    <form action="pin.php" method="POST">
        <input type="password" name="pin" class="pin-input" maxlength="4" required>
        <br>
        <button type="submit" class="submit-btn">Submit</button>
    </form>

    <?php
    // Check if the form was submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Store the valid pins in an array
        $valid_pins = ['3183', '2005', '2012'];
        $entered_pin = $_POST['pin'];

        // Validate the entered pin
        if (in_array($entered_pin, $valid_pins)) {
            // Redirect to the admin page if pin is correct
            header("Location: sidebar.php");
            exit;
        } else {
            // Show error message if the pin is incorrect
            echo '<p class="error-message">Invalid Pin. Please try again.</p>';
        }
    }
    ?>
</div>

</body>
</html>
