<?php
// Start session and include necessary files

// Error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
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

// Fetch data
$sql = "SELECT item_category, item_sub_category, brand, location FROM items WHERE status = 'active'"; // Select necessary columns
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Count the number of records
$totalItems = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Items Table</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* General body styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        /* Container for content */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Heading styling */
        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        /* Summary styling */
        .summary {
            margin-bottom: 20px;
            font-size: 18px;
            color: #333;
        }

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #007bff; /* Blue background for table headers */
            color: #fff; /* White text color */
            font-weight: bold;
        }

        /* Additional table styling */
        .no-items {
            text-align: center;
            font-style: italic;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Items Table (Admin View)</h1>
        
        <!-- Summary of items -->
        <div class="summary">
            <?php if ($totalItems > 0): ?>
                <p>Total Active Items: <?php echo $totalItems; ?></p>
            <?php else: ?>
                <p>No active items found.</p>
            <?php endif; ?>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Item Category</th>
                    <th>Item Subcategory</th>
                    <th>Brand</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($totalItems > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['item_category']); ?></td>
                            <td><?php echo htmlspecialchars($row['item_sub_category']); ?></td>
                            <td><?php echo htmlspecialchars($row['brand']); ?></td>
                            <td><?php echo htmlspecialchars($row['location']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="no-items">No items found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php
    // Close connection
    mysqli_close($conn);
    ?>
</body>
</html>
