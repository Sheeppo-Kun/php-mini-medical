<?php
$config = require __DIR__ . '/../src/Config/config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $config['app_name']; ?></title>
</head>
<body>

<h1><?php echo $config['app_name']; ?></h1>

<p>Welcome to the Medical Supplies Management System</p>

<ul>
    <li><a href="/supplies.php">View Supplies List</a></li>
</ul>

</body>
</html>