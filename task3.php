<?php
$host = 'localhost';
$dbname = 'my_app_db';
$username = 'root';
$password = '';

try {
  //1. connect to mySQL Server
  $pdo = new PDO("mysql:host=$host", $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
  ]);
// 2. create Datbase if it doesnt exist
$pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
$pdo->exec("USE '$dbname'");

//3. create 'users' table
$sqlTable = "CREATE TABLE IF NOT EXISTS users (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)";
$pdo->exec($sqlTable);
echo "Database and table created succesfully.<br>";

// 4. Insert a simple data
$stmt =$pdo->prepare("INSERT INTO users (name, email) VALUES (:name, :email)");
$stmt->execute([
        ':name' => 'John',
        ':email' => 'john@example.com'
    ]);

    echo "Simple record inserted successfully! Insert ID: ". $pdo->lastInsertId();
} catch (PDOException $e){
  echo "Database Error: " . $e->getMessage();
}

?>