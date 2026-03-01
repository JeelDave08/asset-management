<?php
// Include the database connection file
include 'db_connection.php';

// Check if an ID is set in POST request
if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    // Prepare and execute the delete statement
    $stmt = $conn->prepare("DELETE FROM assets WHERE id = ?");
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        header('Location: asset_list.php');
        exit();
    } else {
        echo "Error deleting asset: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "No asset ID provided.";
}

$conn->close();
?>
