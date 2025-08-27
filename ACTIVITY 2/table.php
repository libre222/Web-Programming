<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dynamic Table</title>
    <style>
        table { border-collapse: collapse; width: 60%; margin: 20px auto; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background: #4CAF50; color: white; }
        tr.low { color: red; font-weight: bold; }
    </style>
</head>
<body>

<?php
$products = [
    ["name"=>"Squash", "price"=>10.50, "stock"=>12],
    ["name"=>"Broccoli", "price"=>5.60, "stock"=>7],
    ["name"=>"Lettuce", "price"=>7.00, "stock"=>5],
    ["name"=>"Eggplant", "price"=>12.75, "stock"=>20],
    ["name"=>"Cabbage", "price"=>8.90, "stock"=>15],
    ["name"=>"Carrots", "price"=>14.30, "stock"=>9],
];
?>

<table>
    <tr>
        <th>No.</th>
        <th>Product Name</th>
        <th>Price (₱)</th>
        <th>Stock</th>
    </tr>

    <?php $no=1; foreach($products as $p): ?>
        <tr class="<?= ($p["stock"] < 10) ? 'low' : '' ?>">
            <td><?= $no++ ?></td>
            <td><?= $p["name"] ?></td>
            <td>₱<?= number_format($p["price"], 2) ?></td>
            <td><?= $p["stock"] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>