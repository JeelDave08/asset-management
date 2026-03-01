<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full-Round Pie Chart</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #222;
            font-family: Arial, sans-serif;
        }

        .pie-chart {
            position: relative;
        }

        .pie-chart svg {
            display: block;
            width: 200px;
            height: 200px;
        }

        text {
            font-size: 14px;
            font-weight: bold;
            text-anchor: middle;
            fill: #fff;
        }
    </style>
</head>
<body>
    <div class="pie-chart">
        <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <!-- Background Circle -->
            <circle cx="100" cy="100" r="100" fill="#333"/>
            <!-- Pie Slice 1 -->
            <path d="M 100,100 L 200,100 A 100,100 0 0,1 150,180 Z" fill="#555"/>
            <!-- Pie Slice 2 -->
            <path d="M 100,100 L 150,180 A 100,100 0 0,1 50,180 Z" fill="#777"/>
            <!-- Pie Slice 3 -->
            <path d="M 100,100 L 50,180 A 100,100 0 0,1 100,100 Z" fill="#999"/>
            <!-- Labels -->
            <text x="100" y="40">30%</text>
            <text x="160" y="80">40%</text>
            <text x="100" y="160">30%</text>
        </svg>
    </div>
</body>
</html>
