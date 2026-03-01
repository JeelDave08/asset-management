<?php
// Start session
session_start();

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

$image = ""; // Initialize the image variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get login form data
    $username = $_POST['username'];
    $password = $_POST['password'];
    $captcha_input = $_POST['captcha_input']; // User-entered CAPTCHA
    $generated_captcha = $_POST['generated_captcha']; // Actual CAPTCHA generated

    // Validate required fields
    if (empty($username) || empty($password)) {
        die("Please fill in both fields.");
    }

    // Check if the CAPTCHA input matches the generated CAPTCHA
    if ($captcha_input !== $generated_captcha) {
        echo "<script>alert('Incorrect CAPTCHA. Please try again.'); window.history.back();</script>";
        exit();
    }

    // Prepare SQL statement to check user credentials
    $stmt = $conn->prepare("SELECT * FROM reg WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);

    // Execute the statement
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION['username'] = $username;

        // Set the image based on gender
        if ($row['gender'] == 'male') {
            $image = 'path/to/male_image.jpg'; // Replace with the correct path to your male image
        } elseif ($row['gender'] == 'female') {
            $image = 'path/to/female_image.jpg'; // Replace with the correct path to your female image
        }

        // Redirect to the welcome page
        header("Location: welcome.php");
        exit();
    } else {
        echo "Invalid username or password.";
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
