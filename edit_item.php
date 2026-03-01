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

// Fetch item data
$item_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($item_id <= 0) {
    die("Invalid item ID.");
}

// Prepare and execute query
$stmt = $conn->prepare("SELECT item_category, item_sub_category, brand, code, status, location FROM items WHERE id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$stmt->store_result();

// Check if item exists
if ($stmt->num_rows === 0) {
    die("Item not found.");
}

$stmt->bind_result($item_category, $item_sub_category, $brand, $code, $status, $location);
$stmt->fetch();
$stmt->close();

// Fetch distinct values for dropdowns
$categories = mysqli_query($conn, "SELECT DISTINCT item_category FROM items");
$sub_categories = mysqli_query($conn, "SELECT DISTINCT item_sub_category FROM items");
$brands = mysqli_query($conn, "SELECT DISTINCT brand FROM items");
$locations = mysqli_query($conn, "SELECT DISTINCT location FROM items");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_category = $_POST['item_category'];
    $item_sub_category = $_POST['item_sub_category'];
    $brand = $_POST['brand'];
    $code = $_POST['code'];
    $status = $_POST['status'];
    $location = $_POST['location']; // Get location from form submission

    // Prepare and bind
    $stmt = $conn->prepare("UPDATE items SET item_category = ?, item_sub_category = ?, brand = ?, code = ?, status = ?, location = ? WHERE id = ?");
    $stmt->bind_param("ssssssi", $item_category, $item_sub_category, $brand, $code, $status, $location, $item_id);

    // Execute statement
    if ($stmt->execute()) {
        echo "Item updated successfully. <a href='sidebar.php'>Go back to items list</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Close connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item</title>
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

        .form-group select {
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
        <h1>Edit Item</h1>
        <form method="post" action="">
            <div class="form-group">
                <label for="item_category">Item Category:</label>
                <select id="item_category" name="item_category" required>
                    <option value="">Select Category</option>
                    <?php while ($row = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?php echo htmlspecialchars($row['item_category']); ?>" <?php if ($item_category === $row['item_category']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($row['item_category']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="item_sub_category">Item Sub-Category:</label>
                <select id="item_sub_category" name="item_sub_category" required>
                    <option value="">Select Sub-Category</option>
                    <?php while ($row = mysqli_fetch_assoc($sub_categories)): ?>
                        <option value="<?php echo htmlspecialchars($row['item_sub_category']); ?>" <?php if ($item_sub_category === $row['item_sub_category']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($row['item_sub_category']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="brand">Brand:</label>
                <select id="brand" name="brand" required>
                    <option value="">Select Brand</option>
                    <?php while ($row = mysqli_fetch_assoc($brands)): ?>
                        <option value="<?php echo htmlspecialchars($row['brand']); ?>" <?php if ($brand === $row['brand']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($row['brand']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="code">Code:</label>
                <select id="code" name="code" required>
                    <option value="EC" <?php if ($code === 'EC') echo 'selected'; ?>>EC</option>
                    <option value="CP" <?php if ($code === 'CP') echo 'selected'; ?>>CP</option>
                </select>
            </div>
            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="active" <?php if ($status === 'active') echo 'selected'; ?>>Active</option>
                    <option value="inactive" <?php if ($status === 'inactive') echo 'selected'; ?>>Inactive</option>
                </select>
            </div>
            <div class="form-group">
                <label for="location">Location:</label>
                <select id="location" name="location" required>
                    <option value="">Select Location</option>
                    <?php while ($row = mysqli_fetch_assoc($locations)): ?>
                        <option value="<?php echo htmlspecialchars($row['location']); ?>" <?php if ($location === $row['location']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($row['location']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <input type="submit" value="Update Item">
            </div>
        </form>
        <a class="back-link" href="?page=item&id=<?php echo htmlspecialchars($item_id); ?>">Back to List</a>
    </div>
</body>
</html>
