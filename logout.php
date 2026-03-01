<?php
session_start(); // Start the session

// Destroy the session to log the user out
if (isset($_SESSION['user_id'])) {
    unset($_SESSION['user_id']); // Unset specific session variable
}

// Destroy the entire session
session_destroy();

// Redirect to the login page (or home page)
header("Location: index.php"); // Change to your login page
exit; // Ensure no further code is executed
?>
