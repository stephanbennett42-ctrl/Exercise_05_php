<?php
// Connection details
$dsn = "mysql:host=localhost;dbname=my_app_db;charset=utf8mb4";
$user = "root";
$pass = "";

try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // 1. CREATE (Insert)
    $insertStmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $insertStmt->execute(['Alice Smith', 'alice@example.com']);
    $newUserId = $pdo->lastInsertId();
    echo "1. Created user with ID: $newUserId<br>";

    // 2. READ (Retrieve)
    $readStmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $readStmt->execute([$newUserId]);
    $userRecord = $readStmt->fetch(PDO::FETCH_ASSOC);
    echo "2. Retrieved User: " . $userRecord['name'] . " (" . $userRecord['email'] . ")<br>";

    // 3. UPDATE
    $updateStmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
    $updateStmt->execute(['alice.new@example.com', $newUserId]);
    echo "3. Updated Email for User ID: $newUserId<br>";

    // 4. DELETE
    $deleteStmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $deleteStmt->execute([$newUserId]);
    echo "4. Deleted User ID: $newUserId<br>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>