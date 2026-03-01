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
    $sql = "SELECT * FROM items WHERE id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // Fetch and display the result
        if ($row = mysqli_fetch_assoc($result)) {
            $item_category = htmlspecialchars($row['item_category']);
            $item_sub_category = htmlspecialchars($row['item_sub_category']);
            $brand = htmlspecialchars($row['brand']);
            $code = htmlspecialchars($row['code']);
            $status = htmlspecialchars($row['status']);
        } else {
            $error_message = "Item not found.";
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
    <title>View Item</title>
    <style>
        /* Basic CSS for view_item.php */
        body {
            font-family: Arial, sans-serif;
            background-color: #FFFFFF; /* White background */
            color: black; /* Black text color */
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
            background-color: #FFFFFF; /* White for container */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        h2 {
            color: #ffcc00; /* Light yellow for headings */
        }

        p {
            font-size: 18px;
            line-height: 1.6;
        }

        a {
            color: #ffcc00; /* Light yellow for links */
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            padding: 10px;
            background-color: #0066cc; /* Blue background for the back link */
            color: #fff; /* White text */
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
        }

        .back-link:hover {
            background-color: #004080; /* Darker blue on hover */
        }

        /* Style for the modal content */
        .modal-content {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            margin: 1.75rem auto;
            padding: 1rem;
        }

        /* Style for the modal header */
        .modal-header {
            border-bottom: 1px solid #ddd;
            padding: 0.75rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Style for the modal title */
        .modal-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: bold;
        }

        /* Style for the close button */
        .close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #000;
        }

        .close:hover {
            color: #ff0000; /* Change color on hover */
        }

        /* Style for the modal body */
        .modal-body {
            padding: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>View Item</h2>
        <?php if (isset($error_message)): ?>
            <p><?php echo $error_message; ?></p>
        <?php else: ?>
            <p>ID: <?php echo $id; ?></p>
            <p>Item Category: <?php echo $item_category; ?></p>
            <p>Item Sub-Category: <?php echo $item_sub_category; ?></p>
            <p>Brand: <?php echo $brand; ?></p>
            <p>Code: <?php echo $code; ?></p>
            <p>Status: <?php echo $status; ?></p>
        <?php endif; ?>
		        <a class="back-link" href="?page=item&id=<?php echo htmlspecialchar($error_message	['id']);?>">Back to List</a>
    </div>
</body>
</html>
sss