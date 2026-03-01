<?php
// Database configuration
$servername = "localhost:3308";
$username = "root";
$password = "";
$dbname = "test_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = $_POST['username'];
    $password = $_POST['password'];  // No hashing applied
    $college_name = $_POST['college_name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $terms = isset($_POST['terms']) ? 1 : 0;

    // Validate required fields
    if (empty($username) || empty($password) || empty($college_name) || empty($email) || empty($address) || empty($gender)) {
        die("Please fill all the required fields.");
    }

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO reg (username, password, college_name, email, address, gender, terms_accepted) VALUES (?, ?, ?, ?, ?, ?, ?)");

    // Check if prepare() failed
    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }

    // Bind parameters to the SQL statement
    $stmt->bind_param("ssssssi", $username, $password, $college_name, $email, $address, $gender, $terms);

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect to the login page on successful registration
        header("Location: login.html?success=Registration successful. Please log in.");
        exit();
    } else {
        // Output error if execution fails
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
