<?php
session_start();
require 'config.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$error = '';
$success = '';

// Fetch current data
$stmt = $mysqli->prepare("SELECT username FROM users WHERE id=?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stmt->bind_result($username);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($password && $password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        if ($password) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare("UPDATE users SET username=?, password=? WHERE id=?");
            $stmt->bind_param("ssi", $new_username, $hash, $student_id);
        } else {
            $stmt = $mysqli->prepare("UPDATE users SET username=? WHERE id=?");
            $stmt->bind_param("si", $new_username, $student_id);
        }
        if ($stmt->execute()) {
            $success = "Profile updated successfully!";
            $username = $new_username;
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Update Profile</h2>
    <?php if($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <?php if($success): ?><p class="success"><?= $success ?></p><?php endif; ?>
    <form method="post">
        <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required>
        <input type="password" name="password" placeholder="New Password (leave blank if unchanged)">
        <input type="password" name="confirm_password" placeholder="Confirm New Password">
        <button type="submit">Update Profile</button>
    </form>
</div>
</body>
</html>
