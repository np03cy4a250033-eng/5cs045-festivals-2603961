<?php
session_start();
require 'connect.php';

$festival_id = $_GET['id'] ?? null;
$error = null;
$success = null;

// Check if ID is provided
if (!$festival_id || !is_numeric($festival_id)) {
    $error = 'Invalid Festival ID provided.';
} else {
    try {
        // Use prepared statements for deletion
        $stmt = $pdo->prepare("DELETE FROM exam_festivals WHERE festival_id = ?");
        $stmt->execute([$festival_id]);

        // Check if any row was affected
        if ($stmt->rowCount() > 0) {
            $success = 'Festival deleted successfully!';
        } else {
            $error = 'No festival found with that ID.';
        }
    } catch (PDOException $e) {
        $error = 'Database error during deletion: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Festival</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="body-page">
    <header>
        <div class="container">
            <h1>Festival Manager</h1>
        </div>
    </header>

    <div class="container">
        <?php if ($error): ?>
            <div class="flash-message flash-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="flash-message flash-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>Festival Deletion</h2>
            <p>This action is permanent. You are deleting Festival ID: <?= htmlspecialchars($festival_id) ?>.</p>
            
            <?php if (!$error && !$success): ?>
                <p>Please confirm the deletion.</p>
                <form method="GET" action="delete.php?id=<?= htmlspecialchars($festival_id) ?>">
                    <button type="submit" class="btn btn-danger">Confirm Delete</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body >
</html>
