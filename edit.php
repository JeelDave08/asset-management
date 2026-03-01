<?php
// Database connection
$servername = "localhost:3308";
$username = "root";
$password = "";
$database = "test_db";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "UPDATE items SET name='$name', code='$code', status='$status' WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Get existing item details
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql = "SELECT * FROM items WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$item = mysqli_fetch_assoc($result);

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item</title>
    <style>
        /* Basic styling for the entire page */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f7f7f7; /* Very light gray background */
        }

        /* Container for centering the form */
        .container {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 100%;
            max-width: 500px;
            box-sizing: border-box;
            text-align: center;
        }

        h1 {
            margin-top: 0;
            color: #333; /* Dark gray color for the heading */
            font-size: 24px;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        label {
            margin-bottom: 8px;
            font-weight: bold;
            color: #333; /* Dark gray color for labels */
            font-size: 16px;
        }

        input[type="text"],
        select {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #007bff; /* Blue button background */
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }

        a {
            display: block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
            font-size: 16px;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Item</h1>
        <?php if ($item): ?>
            <form method="post" action="">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($item['id']); ?>">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required>
                <label for="code">Code:</label>
                <input type="text" id="code" name="code" value="<?php echo htmlspecialchars($item['code']); ?>">
                <label for="status">Status:</label>
                <select id="status" name="status">
                    <option value="active" <?php if ($item['status'] == 'active') echo 'selected'; ?>>Active</option>
                    <option value="inactive" <?php if ($item['status'] == 'inactive') echo 'selected'; ?>>Inactive</option>
                </select>
                <input type="submit" value="Update Item">
            </form>
        <?php else: ?>
            <p>Item not found</p>
        <?php endif; ?>
        <a href="index.php">Back to list</a>
    </div>
</body>
</html>
