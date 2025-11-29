<!DOCTYPE html>
<html>
<head>
    <title>Simple Clothing Store</title>

    <style>
        body {
            background-color: #222;
            color: white;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #ff99cc;
        }

        table {
            width: 70%;
            margin: auto;
            border-collapse: collapse;
            background-color: #333;
        }

        th, td {
            border: 1px solid #555;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #ff99cc;
        }

        .totals {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<?php



$storeName = "Simple Clothing Store";


$clothes = [
    ["T-Shirt", 300, 12],
    ["Hoodie", 850, 5],
    ["Jeans", 700, 8],
    ["Cap", 180, 20],
    ["Jacket", 1200, 3]
];


$totalItems = 0;
$totalValue = 0;
?>

<h1><?php echo $storeName; ?></h1>

<table>
    <tr>
        <th>Clothing Item</th>
        <th>Price (PHP)</th>
        <th>Stock</th>
    </tr>

    <?php
   
    foreach ($clothes as $item) {
        $name = $item[0];
        $price = $item[1];
        $stock = $item[2];

        
        $totalItems += $stock;
        $totalValue += ($price * $stock);

        
        echo "
        <tr>
            <td>$name</td>
            <td>$price</td>
            <td>$stock</td>
        </tr>";
    }
    ?>
</table>

<div class="totals">
    <h3>Total Items: <?php echo $totalItems; ?></h3>
    <h3>Total Value of All Clothes: PHP <?php echo $totalValue; ?></h3>
</div>

</body>
</html>
