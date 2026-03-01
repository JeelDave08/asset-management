<?php

class ITAsset {
    private $Code;
    private $name;
    private $purchaseDate;
    private $warrantyPeriod;
    private $warrantyExpiration;

    public function __construct($assetCode, $name, $purchaseDate, $warrantyPeriod) {
        $this->Code = $assetCode;
        $this->name = $name;
        $this->purchaseDate = $purchaseDate;
        $this->warrantyPeriod = $warrantyPeriod;
        $this->warrantyExpiration = $this->calculateWarrantyExpiration();
    }

    private function calculateWarrantyExpiration() {
        $purchaseDate = new DateTime($this->purchaseDate);
        return $purchaseDate->modify("+{$this->warrantyPeriod} years");
    }

    public function isWarrantyActive() {
        $now = new DateTime();
        return $now < $this->warrantyExpiration;
    }

    public function getDetails() {
        return [
            'Code' => $this->Code,
            'Name' => $this->name,
            'Warranty Expiration' => $this->warrantyExpiration->format('Y-m-d'),
            'Active' => $this->isWarrantyActive() ? "Yes" : "No"
        ];
    }
}

// Initialize assets array
$assets = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assetCode = $_POST['Code'];
    $name = $_POST['name'];
    $purchaseDate = $_POST['purchaseDate'];
    $warrantyPeriod = $_POST['warrantyPeriod'];

    $assets[] = new ITAsset($assetCode, $name, $purchaseDate, $warrantyPeriod);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Asset Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
        }
        h1 {
            color: #007BFF;
        }
        form {
            margin-bottom: 20px;
            padding: 20px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        form:hover {
            transform: scale(1.01);
        }
        input, button {
            margin-bottom: 10px;
            padding: 10px;
            width: calc(100% - 22px);
            border: 1px solid #ccc;
            border-radius: 4px;
            transition: border-color 0.3s;
        }
        input:focus {
            border-color: #007BFF;
            outline: none;
        }
        button {
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #e0e0e0;
        }
        .active {
            color: green;
            font-weight: bold;
        }
        .inactive {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>IT Asset Management</h1>

<form method="POST">
    <label for="Code">Asset Code</label>
    <input type="text" id="Code" name="Code" placeholder="Enter Asset Code" required>
    
    <label for="name">Asset Name</label>
    <input type="text" id="name" name="name" placeholder="Enter Asset Name" required>
    
    <label for="purchaseDate">Purchase Date</label>
    <input type="date" id="purchaseDate" name="purchaseDate" required>
    
    <label for="warrantyPeriod">Warranty Period (years)</label>
    <input type="number" id="warrantyPeriod" name="warrantyPeriod" required min="1">
    
    <button type="submit">Add Asset</button>
</form>

<table>
    <tr>
        <th>Asset Code</th>
        <th>Name</th>
        <th>Warranty Expiration</th>
        <th>Active</th>
    </tr>
    <?php foreach ($assets as $asset): ?>
        <?php $details = $asset->getDetails(); ?>
        <tr>
            <td><?php echo htmlspecialchars($details['Code']); ?></td>
            <td><?php echo htmlspecialchars($details['Name']); ?></td>
            <td><?php echo htmlspecialchars($details['Warranty Expiration']); ?></td>
            <td class="<?php echo $details['Active'] == 'Yes' ? 'active' : 'inactive'; ?>">
                <?php echo htmlspecialchars($details['Active']); ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
