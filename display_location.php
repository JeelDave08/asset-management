<?php
// Database connection
$host = 'localhost:3308'; // Adjust as needed
$db = 'test_db'; // Your database name
$user = 'root'; // Your database username
$pass = ''; // Your database password

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch existing records
$locations = $conn->query("SELECT * FROM locations");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location Records</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .main-content {
            max-width: 800px;
            padding: 20px;
            background: #fff;
            margin: 20px auto;
            border-radius: 8px;
        }

        h2 {
            color: #333;
            border-bottom: 2px solid #0033FF;
            padding-bottom: 10px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #0033FF;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #e0f7fa;
        }

        .add-location-btn {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            text-decoration: none;
            font-size: 16px;
            margin-top: 30px; /* Added more margin for spacing */
            transition: background-color 0.3s;
        }

        .add-location-btn i {
            margin-right: 5px;
        }

        .add-location-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="main-content">
    <h2>Location Records</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Asset Name</th>
                <th>Location</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $locations->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['code']); ?></td>
                    <td><?php echo htmlspecialchars($row['asset_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <!-- Add Location Button -->
    <a href="add_location.php" class="add-location-btn"><i class="fas fa-plus"></i>Add Location</a>
</div>

<?php
$conn->close();
?>

</body>
</html>
