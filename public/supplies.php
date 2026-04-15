<?php

$supplies = require __DIR__ . '/../src/Data/supplies.php';
require __DIR__ . '/../src/Helpers/functions.php';

$totalItems = count($supplies);
$totalQuantity = getTotalQuantity($supplies);
$availableSupplies = getAvailableSupplies($supplies);
$availableCount = count($availableSupplies);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Supplies</title>
</head>
<body>

<h1>Medical Supplies</h1>

<h2>Statistics</h2>
<ul>
    <li>Total items: <?php echo $totalItems; ?></li>
    <li>Total quantity: <?php echo $totalQuantity; ?></li>
    <li>Available items: <?php echo $availableCount; ?></li>
</ul>

<h2>Supplies List</h2>

<?php foreach ($supplies as $item): ?>
    <div style="border:1px solid #ccc; margin:10px; padding:10px;">
        <p><strong>Name:</strong> <?php echo formatSupplyName($item['name']); ?></p>
        <p><strong>Category:</strong> <?php echo $item['category']; ?></p>
        <p><strong>Quantity:</strong> <?php echo $item['quantity']; ?></p>
        <p><strong>Status:</strong> <?php echo getSupplyStatus($item['quantity']); ?></p>
    </div>
<?php endforeach; ?>
<a href="/">← Back to Home</a>

</body>
</html>