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

// Auto-generate code (incremental)
$query = "SELECT COUNT(*) as item_count FROM items";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$new_code = sprintf("%03d", $row['item_count'] + 1);  // Example: 001, 002, 003, etc.

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_category = $_POST['item_category'];
    $item_sub_category = $_POST['item_sub_category'];
    $brand = $_POST['brand'];
    $code = $_POST['code'];  // Auto-generated code
    $status = $_POST['status'];
    $location = $_POST['location']; // Get location from form submission

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO items (item_category, item_sub_category, brand, code, status, location) VALUES (?, ?, ?, ?, ?, ?)");
    
    if ($stmt) {
        $stmt->bind_param("ssssss", $item_category, $item_sub_category, $brand, $code, $status, $location);

        // Execute statement
        if ($stmt->execute()) {
            echo "New item added successfully. <a href='sidebar.php'>Go back to items list</a>";
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close statement
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Item</title>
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
            max-width: 600px;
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

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group select, .form-group input {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .form-group input[type="submit"] {
            background-color: #007bff; /* Blue background */
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .form-group input[type="submit"]:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Item</h1>
        <form method="post" action="">
            <!-- Item Category Dropdown -->
            <div class="form-group">
                <label for="item_category">Item Category:</label>
                <select id="item_category" name="item_category" required>
                    <option value="">Select Category</option>
                    <option value="Computer Peripherals">Computer Peripherals</option>
                    <option value="Electronics">Electronics</option>
                </select>
            </div>
            
            <!-- Item Sub-Category Dropdown -->
            <div class="form-group">
                <label for="item_sub_category">Item Sub-Category:</label>
                <select id="item_sub_category" name="item_sub_category" required>
                    <option value="">Select Sub-Category</option>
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
            </div>

            <!-- Brand Dropdown -->
            <div class="form-group">
                <label for="brand">Brand:</label>
                <select id="brand" name="brand" required>
                    <option value="">Select Brand</option>
                    <option value="Dell">Dell</option>
                    <option value="Asus">Asus</option>
                    <option value="HP">HP</option>
                    <option value="Samsung">Samsung</option>
                    <option value="Tapo">Tapo</option>
                    <option value="Jio">Jio</option>
                </select>
            </div>

            <!-- Auto-generated Code -->
            <div class="form-group">
                <label for="code">Code:</label>
                <input type="text" id="code" name="code" value="<?php echo $new_code; ?>" readonly>
            </div>

            <!-- Status Dropdown -->
            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <!-- Location Dropdown -->
            <div class="form-group">
                <label for="location">Location:</label>
                <select id="location" name="location" required>
                    <option value="">Select Location</option>
                    <option value="Admin Office">Admin Office</option>
                    <option value="Staff Room">Staff Room</option>
                    <option value="Lab">Lab</option>
                    <option value="Lab1">Lab1</option>
                    <option value="Account Office">Account Office</option>
                    <option value="Library">Library</option>
                    <option value="Conference Hall">Conference Hall</option>
                </select>
            </div>

            <!-- Submit Button -->
            <div class="form-group">
                <input type="submit" value="Add Item">
            </div>
        </form>
        <a class="back-link" href="sidebar.php">Back to List</a>
    </div>
</body>
</html>
