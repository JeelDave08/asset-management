<?php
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

// Fetch data from item_subcategory table
$sql = "SELECT id, name, status FROM item_subcategory WHERE status = 'active'"; // Fetch only active subcategories
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Subcategories</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
            margin: 0;
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 80%; /* Set table width to 80% for a medium size */
            max-width: 800px; /* Maximum width for the table */
            margin: 0 auto; /* Center the table on the page */
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center; /* Center text in both th and td */
        }

        th {
            background-color: #007bff;
            color: #fff;
        }

        td {
            font-size: 16px;
        }

        /* Set a specific width for the Name column */
        th:nth-child(2), td:nth-child(2) {
            width: 50%; /* Adjust this value as needed for medium size */
        }

        /* Styling for the middle dividing line */
        tbody tr:nth-child(odd) {
            background-color: #f9f9f9; /* Light background for odd rows */
        }

        tbody tr:hover {
            background-color: #e0f7fa; /* Highlight row on hover */
        }

        .no-subcategories {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #666;
        }

        /* Adding a visible middle line to the table */
        .middle-line {
            border-left: 2px solid #007bff; /* Add a left border to the second column */
            padding-left: 20px; /* Space between the left border and text */
        }
    </style>
</head>
<body>
    <h1>Available Item Subcategories</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td class="middle-line"><?php echo htmlspecialchars($row['name']); ?></td> <!-- Add middle line class here -->
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2" class="no-subcategories">No active subcategories found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php
    // Close the connection
    mysqli_close($conn);
    ?>
</body>
</html>
