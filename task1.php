<?php
// Initialize output message
$output = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Collect input using $_REQUEST and sanitize basic HTML characters

  $name = htmlspecialchars($_REQUEST['name'] ?? '');
  $email = htmlspecialchars($_REQUEST['email'] ?? '');
  $message = htmlspecialchars($_REQUEST['message'] ?? '');

  $output = "Name: $name, Email: $email, Message: $message";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title> Task 1 - $_REQUEST Form </title>
</head>
<body>
  
  <h2> Contact Form </h2>
  <?php if ($output): ?>
    <p><strong>Result:</strong> <?php echo $output; ?></p>
    <hr>
    <?php endif; ?>

    <form action="task1.php" method="POST">
      <label for="name">Name:</label><br>
      <input type="text" id="name" name="name"><br><br>

      <label for="email">Email:</label><br>
      <input type="email" id="email" name="email"><br><br>

      <label for="message">Message:</label><br>
      <textarea id="message" name="message"></textarea><br><br>

      <input type="submit" value="Submit">
    </form>
</body>
