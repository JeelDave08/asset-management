<?php
// Error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection details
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
$name = $status = "";
$name_err = $status_err = "";

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate name (from the dropdown)
    if (empty(trim($_POST["name"]))) {
        $name_err = "Please select a subcategory name.";
    } else {
        $name = trim($_POST["name"]);
    }

    // Validate status
    if (empty(trim($_POST["status"]))) {
        $status_err = "Please select a status.";
    } else {
        $status = trim($_POST["status"]);
    }

    // Check input errors before inserting in database
    if (empty($name_err) && empty($status_err)) {
        // Prepare an insert statement (no 'code' field needed)
        $sql = "INSERT INTO item_subcategory (name, status) VALUES (?, ?)";

        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "ss", $param_name, $param_status);

            // Set parameters
            $param_name = $name;
            $param_status = $status;

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                header("Location: sidebar.php"); // Redirect to subcategories page
                exit(); // Ensure no further code is executed after redirect
            } else {
                echo "Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        } else {
            echo "Failed to prepare the SQL statement.";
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
    <title>Add Subcategory</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* General body styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }

        /* Container for content */
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-group .error {
            color: #dc3545;
            font-size: 14px;
        }

        .form-actions {
            margin-top: 20px;
        }

        .form-actions input[type="submit"] {
            background-color: #28a745;
            border: none;
            color: #fff;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .form-actions input[type="submit"]:hover {
            background-color: #218838;
        }

        .form-actions a {
            display: inline-block;
            margin-left: 10px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        .form-actions a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Subcategory</h1>
        <form action="add_subcategory.php" method="post">
            <!-- Dropdown for predefined subcategory names -->
            <div class="form-group">
                <label for="name">Subcategory Name</label>
                <select name="name" id="name">
                    <option value="">Select Subcategory</option>
                    <option value="laptop" <?php echo $name == 'laptop' ? 'selected' : ''; ?>>Laptop</option>
                    <option value="cpu" <?php echo $name == 'cpu' ? 'selected' : ''; ?>>CPU</option>
                    <option value="monitor" <?php echo $name == 'monitor' ? 'selected' : ''; ?>>Monitor</option>
                    <option value="headphone" <?php echo $name == 'headphone' ? 'selected' : ''; ?>>Headphone</option>
                    <option value="mouse" <?php echo $name == 'mouse' ? 'selected' : ''; ?>>Mouse</option>
                    <option value="keyboard" <?php echo $name == 'keyboard' ? 'selected' : ''; ?>>Keyboard</option>
                    <option value="charging" <?php echo $name == 'charging' ? 'selected' : ''; ?>>Charging</option>
                    <option value="camera" <?php echo $name == 'camera' ? 'selected' : ''; ?>>Camera</option>
                    <option value="wifi" <?php echo $name == 'wifi' ? 'selected' : ''; ?>>WiFi</option>
                    <option value="wireless mouse" <?php echo $name == 'wireless mouse' ? 'selected' : ''; ?>>Wireless Mouse</option>
                    <option value="printer" <?php echo $name == 'printer' ? 'selected' : ''; ?>>Printer</option>
                    <option value="ac" <?php echo $name == 'ac' ? 'selected' : ''; ?>>AC</option>
                    <option value="adaptor" <?php echo $name == 'adaptor' ? 'selected' : ''; ?>>Adaptor</option>
                </select>
                <span class="error"><?php echo $name_err; ?></span>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="">Select Status</option>
                    <option value="active" <?php echo $status == 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo $status == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                </select>
                <span class="error"><?php echo $status_err; ?></span>
            </div>

            <div class="form-actions">
                <input type="submit" value="Add Subcategory">
            </div>
        </form>
    </div>
</body>
</html>
