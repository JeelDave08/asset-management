<?php
// Database connection
$servername = "localhost:3308";
$username = "root";
$password = "";
$dbname = "test_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);
    $rating = (int)$_POST['rating'];

    // Insert feedback into the database
    $sql = "INSERT INTO feedback_table (feedback, rating) VALUES ('$feedback', '$rating')";
    if (mysqli_query($conn, $sql)) {
        // Redirect to thank you page
        header("Location: submit_feedback.php");
        exit();
    }
}

// Fetch feedback
$sql = "SELECT feedback, rating FROM feedback_table";
$result = mysqli_query($conn, $sql);
$feedbacks = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $feedbacks[] = $row;
    }
}

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h2 {
            color: #333;
            margin-bottom: 10px;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .feedback-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .feedback-table th, .feedback-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .feedback-table th {
            background-color: #007bff;
            color: white;
        }
        .feedback-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .star-rating {
            font-size: 20px;
            color: gold;
        }
    </style>
</head>
<body>
    <h2>Feedback System</h2>
    
    <form method="post" action="">
        <label for="feedback">Your Feedback:</label>
        <textarea id="feedback" name="feedback" rows="4" required></textarea>

        <label for="rating">Rate Us:</label>
        <select id="rating" name="rating" required>
            <option value="">Select a rating</option>
            <option value="5">★★★★★</option>
            <option value="4">★★★★☆</option>
            <option value="3">★★★☆☆</option>
            <option value="2">★★☆☆☆</option>
            <option value="1">★☆☆☆☆</option>
        </select>

        <button type="submit">Submit Feedback</button>
    </form>

    <h2>Previous Feedback</h2>
    <table class="feedback-table">
        <thead>
            <tr>
                <th>Feedback</th>
                <th>Rating</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($feedbacks as $feedback) { ?>
                <tr>
                    <td><?= htmlspecialchars($feedback['feedback']); ?></td>
                    <td class="star-rating"><?= str_repeat('★', $feedback['rating']) . str_repeat('☆', 5 - $feedback['rating']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
