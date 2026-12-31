<?php
session_start();
require 'connect.php';

// Initialize form data
$festival_data = [
    'festival_name' => '',
    'days' => '',
    'city_id' => ''
];
$error = null;
$success = null;

// Handle form submission (PRG pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    $festival_name = trim($_POST['festival_name'] ?? '');
    $days = trim($_POST['days'] ?? '');
    $city_id = trim($_POST['city_id'] ?? '');

    if (empty($festival_name) || empty($days) || empty($city_id)) {
        $error = 'All fields (Festival Name, Days, City ID) are required.';
    } else {
        try {
            // Use prepared statements
            $stmt = $pdo->prepare("INSERT INTO exam_festivals (festival_name, days, city_id) VALUES (?, ?, ?)");
            $stmt->execute([$festival_name, (int)$days, (int)$city_id]);

            // Set flash message and redirect
            $_SESSION['flash'] = ['type' => 'success', 'text' => 'Festival added successfully!'];
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Festival</title>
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
            <h2>Add New Festival</h2>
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
                    <button type="submit" class="btn btn-primary">Save Festival</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
