<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost:3308";
$username = "root"; // Change to your DB username
$password = ""; // Change to your DB password
$dbname = "test_db"; // Change to your database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL query
$query = "SELECT * FROM item_category"; // Replace 'item_category' with your table name
$result = mysqli_query($conn, $query);

// Check if query was successful
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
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

        /* Button styling */
        .action-buttons a {
            margin-right: 10px;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 4px;
            color: #fff;
            font-weight: bold;
            display: inline-block;
            transition: background-color 0.3s, transform 0.2s;
        }

        .action-buttons a:hover {
            transform: scale(1.05);
        }

        /* Add button styling */
        .add {
            background-color: #28a745; /* Green background */
        }
        .add:hover {
            background-color: #218838; /* Darker green on hover */
        }

        /* Edit button styling */
        .edit {
            background-color: #007bff; /* Blue background */
        }
        .edit:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }

        /* Delete button styling */
        .delete {
            background-color: #dc3545; /* Red background */
        }
        .delete:hover {
            background-color: #c82333; /* Darker red on hover */
        }

        /* View button styling */
        .view {
            background-color: #ffc107; /* Yellow background */
        }
        .view:hover {
            background-color: #e0a800; /* Darker yellow on hover */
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

        /* Status styling */
        .status-active::before {
            content: "\f00c";
            font-family: "Font Awesome 5 Free";
            color: green;
            margin-right: 8px;
        }

        .status-inactive::before {
            content: "\f00d";
            font-family: "Font Awesome 5 Free";
            color: red;
            margin-right: 8px;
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
        <h1>Items Table</h1>
        <div class="action-buttons">
           <a href="?page=add_itemcategory" class="add">Add New Item</a>

        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td class="<?php echo 'status-' . htmlspecialchars($row['status']); ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </td>
                            <td class="action-buttons">

                                <a href="?page=view_itemcategory&id=<?php echo htmlspecialchars($row['id']); ?>" class="view">View</a>
                                <a href="?page=edit_itemcategory&id=<?php echo htmlspecialchars($row['id']); ?>" class="edit">Edit</a>
                                <a href="delete_itemcategory.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="delete">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="no-items">No items found</td>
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
