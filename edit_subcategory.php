<?php
ob_start(); // Start output buffering to prevent "headers already sent" error

// Start session and include necessary files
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

// Initialize variables
$id = $name = $status = "";

// Check if ID is provided and retrieve the data
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Fetch current data for the subcategory
    $sql = "SELECT * FROM item_subcategory WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt === false) {
        die("Prepare failed: " . mysqli_error($conn));
    }
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            $name = $row['name'];
            $status = $row['status'];
        } else {
            die("Subcategory not found.");
        }
    } else {
        die("Query failed: " . mysqli_error($conn));
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $status = $_POST['status'];
    
    // Update subcategory
    $sql = "UPDATE item_subcategory SET name = ?, status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt === false) {
        die("Prepare failed: " . mysqli_error($conn));
    }
    mysqli_stmt_bind_param($stmt, "ssi", $name, $status, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: view_itemsubcategory.php?id=$id"); // Redirect to view page
        exit();
    } else {
        die("Update failed: " . mysqli_error($conn));
    }
}

// Close connection
mysqli_close($conn);
ob_end_flush(); // Flush the output buffer
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Subcategory</title>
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
            max-width: 800px;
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

        /* Form styling */
        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            font-weight: bold;
        }

        select {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ddd;
            font-size: 16px;
        }

        button {
            padding: 10px 20px;
            border-radius: 4px;
            border: none;
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Subcategory</h1>
        <form method="POST" action="">
            <label for="name">Name:</label>
            <select id="name" name="name" required>
                <option value="laptop" <?php echo $name === 'laptop' ? 'selected' : ''; ?>>Laptop</option>
                <option value="cpu" <?php echo $name === 'cpu' ? 'selected' : ''; ?>>CPU</option>
                <option value="monitor" <?php echo $name === 'monitor' ? 'selected' : ''; ?>>Monitor</option>
                <option value="headphone" <?php echo $name === 'headphone' ? 'selected' : ''; ?>>Headphone</option>
                <option value="mouse" <?php echo $name === 'mouse' ? 'selected' : ''; ?>>Mouse</option>
                <option value="keyboard" <?php echo $name === 'keyboard' ? 'selected' : ''; ?>>Keyboard</option>
                <option value="charging" <?php echo $name === 'charging' ? 'selected' : ''; ?>>Charging</option>
                <option value="camera" <?php echo $name === 'camera' ? 'selected' : ''; ?>>Camera</option>
                <option value="wifi" <?php echo $name === 'wifi' ? 'selected' : ''; ?>>WiFi</option>
                <option value="wireless mouse" <?php echo $name === 'wireless mouse' ? 'selected' : ''; ?>>Wireless Mouse</option>
                <option value="printer" <?php echo $name === 'printer' ? 'selected' : ''; ?>>Printer</option>
                <option value="ac" <?php echo $name === 'ac' ? 'selected' : ''; ?>>AC</option>
                <option value="adaptor" <?php echo $name === 'adaptor' ? 'selected' : ''; ?>>Adaptor</option>
            </select>

            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo $status === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>

            <button type="submit">Update Subcategory</button>
        </form>
    </div>
</body>
</html>
