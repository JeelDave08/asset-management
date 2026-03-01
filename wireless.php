<?php
// Sample data for wired and wireless items
$items = [
    ['no' => 1, 'name' => 'Laptop', 'type' => 'wired'],
    ['no' => 2, 'name' => 'CPU', 'type' => 'wired'],
    ['no' => 3, 'name' => 'Monitor', 'type' => 'wired'],
    ['no' => 4, 'name' => 'Headphone', 'type' => 'wired'],
    ['no' => 5, 'name' => 'Mouse', 'type' => 'wired'],
    ['no' => 6, 'name' => 'Keyboard', 'type' => 'wired'],
    ['no' => 7, 'name' => 'Charging', 'type' => 'wired'],
    ['no' => 8, 'name' => 'Camera', 'type' => 'wired'],
    ['no' => 9, 'name' => 'Wi-Fi', 'type' => 'wireless'],
    ['no' => 10, 'name' => 'Wireless Mouse', 'type' => 'wireless'],
    ['no' => 11, 'name' => 'Printer', 'type' => 'wired'],
    ['no' => 12, 'name' => 'AC', 'type' => 'wired'],
    ['no' => 13, 'name' => 'Adaptor', 'type' => 'wired']
];

// Icons using Font Awesome classes with color
$wiredIcon = '<i class="fas fa-plug" style="color: #007bff;"></i>'; // Blue for wired
$wirelessIcon = '<i class="fas fa-wifi" style="color: #28a745;"></i>'; // Green for wireless
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wired/Wireless Items</title>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* General Table Styles */
        table {
            width: 60%;
            margin: 20px auto;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #343a40;
            color: white;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        /* Icon Styling */
        i {
            font-size: 1.2em; /* Adjust icon size */
            margin-right: 8px; /* Spacing between icon and text */
        }
        /* Additional styling for responsive and neat appearance */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h2>Wired and Wireless Items Table</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Item Name</th>
            <th>Type</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?php echo $item['no']; ?></td>
            <td><?php echo $item['name']; ?></td>
            <td>
                <?php 
                // Display icon based on type
                if ($item['type'] == 'wired') {
                    echo $wiredIcon . " Wired";
                } else {
                    echo $wirelessIcon . " Wireless";
                }
                ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
