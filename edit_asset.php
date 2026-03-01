<?php
// Include the database connection file
include 'db_connection.php';

// Fetch the asset data based on the ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT category, location, quantity, code, status FROM assets WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($category, $location, $quantity, $code, $status);
    $stmt->fetch();
    $stmt->close();
} else {
    // Redirect to the asset list if no ID is provided
    header('Location: asset_list.php');
    exit();
}

// Handle the form submission for updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category = $_POST['category'];
    $location = $_POST['location'];
    $quantity = $_POST['quantity'];
    $code = $_POST['code'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE assets SET category = ?, location = ?, quantity = ?, code = ?, status = ? WHERE id = ?");
    $stmt->bind_param('ssissi', $category, $location, $quantity, $code, $status, $id);
    
    if ($stmt->execute()) {
        header('Location: asset_list.php');
        exit();
    } else {
        echo "Error updating asset: " . $conn->error;
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Asset</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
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
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Edit Asset</h1>
    <form action="" method="POST">
        <label for="category">Category:</label>
        <input type="text" name="category" value="<?php echo htmlspecialchars($category); ?>" required>

        <label for="location">Location:</label>
        <input type="text" name="location" value="<?php echo htmlspecialchars($location); ?>" required>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" value="<?php echo htmlspecialchars($quantity); ?>" required>

        <label for="code">Code:</label>
        <input type="text" name="code" value="<?php echo htmlspecialchars($code); ?>" required>

        <label for="status">Status:</label>
        <select name="status" required>
            <option value="Active" <?php echo $status == 'Active' ? 'selected' : ''; ?>>Active</option>
            <option value="Inactive" <?php echo $status == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
            <option value="Repair" <?php echo $status == 'Repair' ? 'selected' : ''; ?>>Repair</option>
        </select><br>

        <input type="submit" value="Update Asset">
    </form>
    <a href="asset_list.php">Back to Asset List</a>
</body>
</html>
