<?php
// Error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection parameters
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

// Initialize message
$message = '';

// Check if 'id' parameter is set
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize the 'id' parameter to be an integer

    // Prepare and execute the SQL DELETE query
    $sql = "DELETE FROM item_subcategory WHERE id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Subcategory deleted successfully.";
        } else {
            $message = "Error deleting subcategory: " . mysqli_stmt_error($stmt);
        }

        // Free result and close statement
        mysqli_stmt_close($stmt);
    } else {
        $message = "Error preparing SQL query: " . mysqli_error($conn);
    }
} else {
    $message = "No ID specified.";
}

// Close connection
mysqli_close($conn);

// Redirect with JavaScript alert
echo "<script>
    alert('$message');
    window.location.href = 'sidebar.php?page=subcategory';
</script>";
?>
