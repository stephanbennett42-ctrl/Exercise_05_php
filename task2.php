<?php
$hostName = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];
$phpVersion = phpversion();
$requestMethod = $_SERVER['REQUEST_METHOD'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title> Task 2 - Server Details </title>
</head>
<body>
  <h2> Server Information </h2>
  <ul>
    <li><strong>Host Name:</strong> <?php echo htmlspecialchars($hostName); ?></li>
    <li><strong>PHP Version:</strong> <?php echo htmlspecialchars($phpVersion); ?></li>
    <li><strong>Request Method:</strong> <?php echo htmlspecialchars($requestMethod); ?></li>
  </ul>
</body>
</html>