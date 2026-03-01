<?php
// db_connection.php: Database connection file
$servername = "localhost:3308"; // Change if necessary
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "test_db"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Management Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e9ecef;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #343a40;
            margin-bottom: 20px;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 0 auto;
        }
        label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Asset Management Form</h1>
    <form id="assetForm" method="POST" action="">
        <label for="category">Asset Category:</label>
        <select id="category" name="category">
            <option value="Laptop">Laptop</option>
            <option value="CPU">CPU</option>
            <option value="Monitor">Monitor</option>
            <option value="Headphone">Headphone</option>
            <option value="Mouse">Mouse</option>
            <option value="Keyboard">Keyboard</option>
            <option value="Charging">Charging</option>
            <option value="Camera">Camera</option>
            <option value="WiFi">WiFi</option>
            <option value="Wireless Mouse">Wireless Mouse</option>
            <option value="Printer">Printer</option>
            <option value="AC">AC</option>
            <option value="Adaptor">Adaptor</option>
        </select>

        <label for="location">Asset Location:</label>
        <select id="location" name="location">
            <option value="Admin Office">Admin Office</option>
            <option value="Staff Room">Staff Room</option>
            <option value="Lab">Lab</option>
            <option value="Lab1">Lab1</option>
            <option value="Account Office">Account Office</option>
            <option value="Library">Library</option>
            <option value="Conference Hall">Conference Hall</option>
        </select>

        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" required>

        <label for="status">Status:</label>
        <select id="status" name="status">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
            <option value="Repair">Repair</option>
        </select>

        <button type="submit">Save</button>
    </form>

    <?php
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO assets (category, location, quantity, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $category, $location, $quantity, $status);

        // Set parameters and execute
        $category = $_POST['category'];
        $location = $_POST['location'];
        $quantity = $_POST['quantity'];
        $status = $_POST['status'];

        if ($stmt->execute()) {
            // Redirect to asset list page
            header("Location: asset_list.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }
    ?>
</body>
</html>
