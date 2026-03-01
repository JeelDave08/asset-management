<?php
// Enable error reporting for debugging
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

// Get the brand ID from the URL
$brand_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Initialize variables for brand data
$brand_name = '';
$brand_status = '';

// Fetch the brand data if the ID is valid
if ($brand_id > 0) {
    $sql = "SELECT * FROM brand WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $brand_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $brand = mysqli_fetch_assoc($result);
        $brand_name = $brand['name'];
        $brand_status = $brand['status'];
    } else {
        echo "Brand not found.";
        exit;
    }

    mysqli_stmt_close($stmt);
}

// Handle form submission for updating the brand
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand_name = isset($_POST['name']) ? mysqli_real_escape_string($conn, $_POST['name']) : '';
    $brand_status = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : '';

    if ($brand_id > 0 && !empty($brand_name)) {
        $sql = "UPDATE brand SET name = ?, status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssi", $brand_name, $brand_status, $brand_id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: sidebar.php"); // Redirect after successful update
            exit;
        } else {
            echo "Error updating brand: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Please provide a valid name.";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Brand</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #FFFFFF; /* White background */
            color: black;
            margin: 0;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: auto;
            background-color: #F9F9F9; /* Light gray for container */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        h1 {
            margin-top: 0;
            color: #003366; /* Dark blue color for the heading */
            font-size: 24px;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin: 10px 0 5px;
            font-weight: bold;
        }

        input[type="text"], select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #007bff; /* Blue for the submit button */
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }

        a {
            text-decoration: none;
            color: #007bff;
            font-size: 16px;
            display: inline-block;
            margin-top: 20px;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Brand</h1>
        <form action="edit_brand.php?id=<?php echo htmlspecialchars($brand_id); ?>" method="post">
            <label for="name">Name:</label>
            <select id="name" name="name" required>
                <option value="">Select Brand</option>
                <option value="HP" <?php echo $brand_name === 'HP' ? 'selected' : ''; ?>>HP</option>
                <option value="DELL" <?php echo $brand_name === 'DELL' ? 'selected' : ''; ?>>DELL</option>
                <option value="SAMSUNG" <?php echo $brand_name === 'SAMSUNG' ? 'selected' : ''; ?>>SAMSUNG</option>
                <option value="ASUS" <?php echo $brand_name === 'ASUS' ? 'selected' : ''; ?>>ASUS</option>
                <option value="TAPO" <?php echo $brand_name === 'TAPO' ? 'selected' : ''; ?>>TAPO</option>
                <option value="JIO" <?php echo $brand_name === 'JIO' ? 'selected' : ''; ?>>JIO</option>
            </select>

            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="active" <?php echo $brand_status === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo $brand_status === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>

            <input type="submit" value="Update Brand">
        </form>
        <a href="sidebar.php">Back to List</a>
    </div>
</body>
</html>
