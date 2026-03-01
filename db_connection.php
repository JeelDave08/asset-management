<?php
// db_connection.php

$servername = "localhost:3308";
$username = "root";
$password = ""; // Replace with your database password
$dbname = "test_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
