<?php
// Include the database connection file
include 'db_connection.php';

// Fetch all asset records
$sql = "SELECT id, category, location, quantity, status FROM assets";
$result = $conn->query($sql);

// Fetch total asset count
$totalAssetsQuery = "SELECT COUNT(*) as total FROM assets";
$totalAssetsResult = $conn->query($totalAssetsQuery);
$totalAssets = $totalAssetsResult->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e9ecef;
            margin: 0;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ced4da;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        h1 {
            text-align: center;
            color: #343a40;
            margin-bottom: 20px;
        }
        .action-btn {
            margin-right: 5px;
            padding: 5px 10px;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .edit-btn {
            background-color: #28a745; /* Green */
        }
        .delete-btn {
            background-color: #dc3545; /* Red */
        }
        .total-assets {
            text-align: center;
            font-size: 18px;
            margin-bottom: 20px;
            color: #343a40;
        }
    </style>
</head>
<body>
    <h1>Asset List</h1>
    <div class="total-assets">
        Total Assets: <?php echo $totalAssets; ?>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Location</th>
                <th>Quantity</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                // Output data for each row
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . $row['category'] . "</td>
                            <td>" . $row['location'] . "</td>
                            <td>" . $row['quantity'] . "</td>
                            <td>" . $row['status'] . "</td>
                            <td>
                                <a href='edit_asset.php?id=" . $row['id'] . "' class='action-btn edit-btn'>Edit</a>
                                <form action='delete_asset.php' method='POST' style='display:inline;' onsubmit='return confirm(\"Are you sure you want to delete this asset?\");'>
                                    <input type='hidden' name='id' value='" . $row['id'] . "'>
                                    <button type='submit' class='action-btn delete-btn'>Delete</button>
                                </form>
                            </td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No assets found</td></tr>";
            }
            $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>
