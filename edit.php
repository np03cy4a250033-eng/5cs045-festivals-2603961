<?php
session_start();
require 'connect.php';

$festival_id = $_GET['id'] ?? null;
$festival_data = null;
$error = null;
$success = null;

// Fetch existing festival data
if ($festival_id) {
    try {
        $stmt = $pdo->prepare("SELECT festival_id, festival_name, days, city_id FROM exam_festivals WHERE festival_id = ?");
        $stmt->execute([$festival_id]);
        $festival_data = $stmt->fetch();
    } catch (PDOException $e) {
        $error = 'Database error: Could not retrieve festival. ' . $e->getMessage();
    }
} else {
    $error = 'Invalid Festival ID provided.';
}

// Handle form submission (PRG pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $festival_data) {
    $festival_name = trim($_POST['festival_name'] ?? '');
    $days = trim($_POST['days'] ?? '');
    $city_id = trim($_POST['city_id'] ?? '');

    if (empty($festival_name) || empty($days) || empty($city_id)) {
        $error = 'All fields (Festival Name, Days, City ID) are required.';
    } else {
        try {
            // Use prepared statements for update
            $stmt = $pdo->prepare("UPDATE exam_festivals SET festival_name = ?, days = ?, city_id = ? WHERE festival_id = ?");
            $stmt->execute([$festival_name, (int)$days, (int)$city_id, $festival_id]);

            // Set flash message and redirect
            $_SESSION['flash'] = ['type' => 'success', 'text' => 'Festival updated successfully!'];
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Database error during update: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Festival</title>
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
            <h2>Edit Festival (ID: <?= htmlspecialchars($festival_id) ?>)</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="festival_name">Festival Name:</label>
                    <input type="text" id="festival_name" name="festival_name" value="<?= htmlspecialchars($festival_data['festival_name']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="days">Days:</label>
                    <input type="number" id="days" name="days" value="<?= htmlspecialchars($festival_data['days']) ?>" required min="1">
                </div>
                <div class="form-group">
                    <label for="city_id">City ID:</label>
                    <input type="number" id="city_id" name="city_id" value="<?= htmlspecialchars($festival_data['city_id']) ?>" required min="1">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body >
</html>
