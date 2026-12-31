<?php
session_start();
require 'connect.php';

// Handle flash messages
$flash_message = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Fetch all festivals
try {
    $stmt = $pdo->query("SELECT festival_id, festival_name, days, city_id FROM exam_festivals ORDER BY festival_id DESC");
    $festivals = $stmt->fetchAll();
} catch (PDOException $e) {
    $flash_message = ['type' => 'error', 'text' => 'Database error: Could not retrieve festivals. ' . $e->getMessage()];
    $festivals = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Festival Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Festival </h1>
        </div>
    </header>

    <div class="container">
        <?php if ($flash_message): ?>
            <div class="flash-message flash-<?= htmlspecialchars($flash_message['type']) ?>">
                <?= htmlspecialchars($flash_message['text']) ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>Festival List</h2>
            <p>Manage your upcoming festivals.</p>
            
            <!-- Add/New Button -->
            <a href="add.php" class="btn btn-primary" style="margin-bottom: 1.5rem; display: inline-block;">Add New Festival</a>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Festival Name</th>
                            <th>Days</th>
                            <th>City ID</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($festivals) > 0): ?>
                            <?php foreach ($festivals as $festival): ?>
                                <tr>
                                    <td><?= htmlspecialchars($festival['festival_id']) ?></td>
                                    <td><?= htmlspecialchars($festival['festival_name']) ?></td>
                                    <td><?= htmlspecialchars($festival['days']) ?></td>
                                    <td><?= htmlspecialchars($festival['city_id']) ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= htmlspecialchars($festival['festival_id']) ?>" class="btn btn-secondary" style="margin-right: 5px;">Edit</a>
                                        <a href="delete.php?id=<?= htmlspecialchars($festival['festival_id']) ?>" class="btn btn-danger">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">No festivals found. Use the 'Add New Festival' button to get started.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
