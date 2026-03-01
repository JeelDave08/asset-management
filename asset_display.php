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
</head>
<body>
    <h1>Edit Asset</h1>
    <form action="" method="POST">
        <label for="category">Category:</label>
        <input type="text" name="category" value="<?php echo htmlspecialchars($category); ?>" required><br>

        <label for="location">Location:</label>
        <input type="text" name="location" value="<?php echo htmlspecialchars($location); ?>" required><br>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" value="<?php echo htmlspecialchars($quantity); ?>" required><br>

        <label for="code">Code:</label>
        <input type="text" name="code" value="<?php echo htmlspecialchars($code); ?>" required><br>

        <label for="status">Status:</label>
        <select name="status" required>
            <option value="available" <?php echo $status == 'available' ? 'selected' : ''; ?>>Available</option>
            <option value="unavailable" <?php echo $status == 'unavailable' ? 'selected' : ''; ?>>Unavailable</option>
        </select><br>

        <input type="submit" value="Update Asset">
    </form>
    <a href="asset_list.php">Back to Asset List</a>
</body>
</html>
