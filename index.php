<?php
// Database configuration
$host = 'localhost';
$db   = 'my_app_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db`");
    $pdo->exec("USE `$db`");

    // Table for storing Name, Email, and Message
    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// --- HANDLE ACTIONS --- //

// 1. Handle Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $idToDelete = (int)$_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$idToDelete]);
    header("Location: index.php");
    exit;
}

// 2. Handle Create & Update Form Submissions
$editMode = false;
$editData = ['id' => '', 'name' => '', 'email' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $id      = $_POST['id'] ?? '';

    if (!empty($name) && !empty($email) && !empty($message)) {
        if (!empty($id)) {
            // Update existing entry
            $stmt = $pdo->prepare("UPDATE messages SET name = ?, email = ?, message = ? WHERE id = ?");
            $stmt->execute([$name, $email, $message, $id]);
        } else {
            // Create new entry
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);
        }
        header("Location: index.php");
        exit;
    }
}

// 3. Load Data for Edit Mode if requested
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $idToEdit = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
    $stmt->execute([$idToEdit]);
    $fetched = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fetched) {
        $editMode = true;
        $editData = $fetched;
    }
}

// Fetch all records for display
$allMessages = $pdo->query("SELECT * FROM messages ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Manager (Full-Stack CRUD)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; line-height: 1.6; }
        form { background: #f4f4f4; padding: 20px; border-radius: 5px; max-width: 500px; }
        input[type=text], input[type=email], textarea { width: 100%; padding: 8px; margin: 5px 0 15px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: left; }
        th { background: #007BFF; color: white; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; color: white; display: inline-block; }
        .btn-edit { background: #28a745; }
        .btn-delete { background: #dc3545; }
    </style>
</head>
<body>

    <h2><?php echo $editMode ? 'Edit Record #' . htmlspecialchars($editData['id']) : 'Add New Record'; ?></h2>
    
    <form action="index.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($editData['id']); ?>">

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($editData['name']); ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($editData['email']); ?>" required>

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="4" required><?php echo htmlspecialchars($editData['message']); ?></textarea>

        <button type="submit"><?php echo $editMode ? 'Update Entry' : 'Submit Entry'; ?></button>
        <?php if ($editMode): ?>
            <a href="index.php">Cancel</a>
        <?php endif; ?>
    </form>

    <h2>Submitted Records</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($allMessages)): ?>
                <tr>
                    <td colspan="5">No records found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($allMessages as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['message']); ?></td>
                        <td>
                            <a class="btn btn-edit" href="index.php?action=edit&id=<?php echo $row['id']; ?>">Edit</a>
                            <a class="btn btn-delete" href="index.php?action=delete&id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>