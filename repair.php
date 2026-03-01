<?php
// Database connection
$conn = new mysqli('localhost:3308', 'root', '', 'test_db');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize success message
$success_message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $item_name = $_POST['item_name'];
    $brand_name = $_POST['brand_name'];
    $location = $_POST['location'];
    $repair_date = $_POST['repair_date'];
    $expiry_date = $_POST['expiry_date'];

    $sql = "INSERT INTO repairs (item_name, brand_name, location, repair_date, expiry_date) 
            VALUES ('$item_name', '$brand_name', '$location', '$repair_date', '$expiry_date')";
    if ($conn->query($sql) === TRUE) {
        $success_message = "New repair record added successfully.";
    } else {
        $success_message = "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Handle record deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM repairs WHERE id=$id") === TRUE) {
        $success_message = "Record deleted successfully.";
        header("Location: repair.php");
        exit();
    } else {
        $success_message = "Error: " . $conn->error;
    }
}

// Fetch records to display
$sql = "SELECT * FROM repairs";
$result = $conn->query($sql);

if ($result === false) {
    die("Error fetching records: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .form-container {
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 5px;
            max-width: 600px;
        }
        .form-container h2 {
            margin-bottom: 20px;
        }
        .form-container input, .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
        }
        .form-container button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .delete-btn {
            color: red;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Repair Records</h1>
    </div>

    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>Item Name</th>
                <th>Brand Name</th>
                <th>Location</th>
                <th>Repair Date</th>
                <th>Expiry Date</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) : ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['item_name']; ?></td>
                    <td><?php echo $row['brand_name']; ?></td>
                    <td><?php echo $row['location']; ?></td>
                    <td><?php echo $row['repair_date']; ?></td>
                    <td><?php echo $row['expiry_date']; ?></td>
                    <td>
                        <a href="repair.php?delete=<?php echo $row['id']; ?>" class="delete-btn">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="form-container">
        <h2>Add New Repair Record</h2>
        <form action="repair.php" method="POST">
            <input type="text" name="item_name" placeholder="Item Name" required>
            <input type="text" name="brand_name" placeholder="Brand Name" required>
            <input type="text" name="location" placeholder="Location" required>
            <input type="date" name="repair_date" placeholder="Repair Date" required>
            <input type="date" name="expiry_date" placeholder="Expiry Date" required>
            <button type="submit" name="submit">Add Record</button>
        </form>

        <?php if ($success_message) : ?>
            <p><?php echo $success_message; ?></p>
        <?php endif; ?>
    </div>

</body>
</html>

<?php
// Close the connection
$conn->close();
?>
