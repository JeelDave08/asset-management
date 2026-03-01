<?php
// Error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection parameters
$servername = "localhost:3308";
$username = "root";
$password = "";
$database = "test_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if 'id' parameter is set
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize the 'id' parameter to be an integer

    // Prepare and execute the SQL query
    $sql = "SELECT * FROM item_category WHERE id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // Fetch and display the result
        if ($row = mysqli_fetch_assoc($result)) {
            $itemcategory = htmlspecialchars($row['itemcategory']);
            $name = htmlspecialchars($row['name']);
            $status = htmlspecialchars($row['status']);
        } else {
            $error_message = "Item category not found.";
        }

        // Free result and close statement
        mysqli_free_result($result);
        mysqli_stmt_close($stmt);
    } else {
        $error_message = "Error preparing SQL query: " . mysqli_error($conn);
    }
} else {
    $error_message = "No ID specified.";
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Item Category</title>
    <style>
        /* Basic CSS for view_itemcategory.php */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4; /* Light gray background */
            color: #333; /* Dark text color */
            margin: 0;
            padding: 20px;
        }
		   	.animated-banner{
			margin-top:-22px;
			margin-right:-100px;
			}	

        .container {
            max-width: 600px;
            margin: auto;
            background-color: #fff; /* White background for container */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #007bff; /* Blue for headings */
        }

        p {
            font-size: 18px;
            line-height: 1.6;
            margin: 10px 0;
        }

        .details strong {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }

        a {
            color: #007bff; /* Blue for links */
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            padding: 10px;
            background-color: #007bff; /* Blue background for the back link */
            color: #fff; /* White text */
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
        }

        .back-link:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>View Item Category</h2>
        <?php if (isset($error_message)): ?>
            <p><?php echo $error_message; ?></p>
        <?php else: ?>
            <p><strong>Item Category:</strong> <?php echo $itemcategory; ?></p>
            <p><strong>Name:</strong> <?php echo $name; ?></p>
            <p><strong>Status:</strong> <?php echo $status; ?></p>
        <?php endif; ?>
        <a class="back-link" href="?page=item-category&id=<?php echo htmlspecialchar($error_message	['id']);?>">Back to List</a>
    </div>
</body>
</html>
