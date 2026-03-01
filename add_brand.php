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

// Define variables and initialize with empty values
$brand = $status = "";
$brand_err = $status_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate brand
    if (empty(trim($_POST["brand"]))) {
        $brand_err = "Please select a brand.";
    } else {
        $brand = trim($_POST["brand"]);
    }

    // Validate status
    if (empty(trim($_POST["status"]))) {
        $status_err = "Please select a status.";
    } else {
        $status = trim($_POST["status"]);
    }

    // Check input errors before inserting in database
    if (empty($brand_err) && empty($status_err)) {
        // Prepare an insert statement
        $sql = "INSERT INTO brand (name, status) VALUES (?, ?)";

        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "ss", $param_brand, $param_status);

            // Set parameters
            $param_brand = $brand;
            $param_status = $status;

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Redirect to the list page
                header("Location: sidebar.php");
                exit();
            } else {
                echo "Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }
    }

    // Close connection
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Brand</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4; /* Light gray background */
        }
		.animated-banner{
		margin-top:-100px;
		width:120%;
		}
        
        .container {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 100%;
            max-width: 600px;
            box-sizing: border-box;
            text-align: center;
			margin-left:300px;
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
        }

        label {
            font-size: 18px;
            margin: 10px 0 5px;
            display: block;
        }

        select, button {
            font-size: 16px;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 100%;
            box-sizing: border-box;
        }

        button {
            background-color: #28a745; /* Green background */
            color: #fff;
            font-size: 16px;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        button:hover {
            background-color: #218838; /* Darker green on hover */
            transform: scale(1.05);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff; /* Blue color */
            font-size: 16px;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .error {
            color: #dc3545; /* Red color for error messages */
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Brand</h1>
        <form action="add_brand.php" method="post">
            <label for="brand">Brand Name</label>
            <select id="brand" name="brand">
                <option value="">Select Brand</option>
                <option value="HP" <?php echo $brand == 'HP' ? 'selected' : ''; ?>>HP</option>
                <option value="DELL" <?php echo $brand == 'DELL' ? 'selected' : ''; ?>>DELL</option>
                <option value="SAMSUNG" <?php echo $brand == 'SAMSUNG' ? 'selected' : ''; ?>>SAMSUNG</option>
                <option value="ASUS" <?php echo $brand == 'ASUS' ? 'selected' : ''; ?>>ASUS</option>
                <option value="TAPO" <?php echo $brand == 'TAPO' ? 'selected' : ''; ?>>TAPO</option>
                <option value="JIO" <?php echo $brand == 'JIO' ? 'selected' : ''; ?>>JIO</option>
            </select>
            <span class="error"><?php echo $brand_err; ?></span>

            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Select Status</option>
                <option value="active" <?php echo $status == 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo $status == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>
            <span class="error"><?php echo $status_err; ?></span>

            <button type="submit">Add Brand</button>
        </form>
        <a class="back-link" href="sidebar.php">Back to List</a>
    </div>
</body>
</html>
