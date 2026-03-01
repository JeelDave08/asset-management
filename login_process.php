<?php
// Start the session
session_start();

// Database connection
$conn = new mysqli('localhost:3306', 'root', '', 'test_db');

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the username and password from the form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if the credentials match any of the 3 admins
    if (($username == 'jeel' && $password == 'jeel3183') || 
        ($username == 'disha' && $password == 'disha2012') || 
        ($username == 'dipali' && $password == 'dipali2005')) {
        
        // Success: Set session variable and redirect to admin dashboard
        $_SESSION['admin'] = $username;
        header('Location: sidebar.php');
        exit();
    } else {
        // Failure: Display error message
        echo "<p style='color:red; text-align:center;'>Invalid Username or Password.</p>";
    }
}

$conn->close();
?>
