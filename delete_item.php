v<?php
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

// Get the item ID from the URL
$item_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Default message
$message = '';

if ($item_id > 0) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Prepare SQL statement to delete the item
        $sql = "DELETE FROM items WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $item_id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Item deleted successfully.";
            // Redirect with JavaScript alert
            echo "<script>
                alert('$message');
                window.location.href = 'sidebar.php';
            </script>";
            exit;
        } else {
            $message = "Error deleting item: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
} else {
    $message = "Invalid ID.";
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Item</title>
    <style>
        /* Basic CSS for delete_item.php */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa; /* Light gray background */
            color: black; /* Black text color */
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: #ffffff; /* White for container */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        h2 {
            color: #007bff; /* Blue for headings */
        }

        p {
            font-size: 18px;
            line-height: 1.6;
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

        .form-container {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Delete Item</h2>
        <?php if ($message): ?>
            <p><?php echo $message; ?></p>
            <a class="back-link" href="index.php">Back to List</a>
        <?php else: ?>
            <div class="form-container">
                <form method="post" action="">
                    <p>Are you sure you want to delete this item?</p>
                    <input type="submit" value="Confirm Deletion">
                    <a class="back-link" href="index.php">Cancel</a>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
