<?php
session_start();
require 'config.php';

// Admin only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Initialize message
$message = '';

if (isset($_POST['add_exam'])) {
    // Collect and sanitize form input
    $title = trim($_POST['title']);
    $duration = intval($_POST['duration_minutes']);
    $total_marks = intval($_POST['total_marks']);
    $created_by = $_SESSION['user_id']; // current admin

    // Validation
    if (empty($title)) {
        $message = "Exam title is required.";
    } elseif ($duration <= 0) {
        $message = "Duration must be greater than 0.";
    } elseif ($total_marks <= 0) {
        $message = "Total marks must be greater than 0.";
    } else {
        // Insert into exams
        $stmt = $mysqli->prepare(
            "INSERT INTO exams (title, duration_minutes, total_marks, created_by, created_at) 
             VALUES (?, ?, ?, ?, NOW())"
        );
        $stmt->bind_param("siii", $title, $duration, $total_marks, $created_by);

        if ($stmt->execute()) {
            $message = "Exam added successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Exam</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Add New Exam</h2>
    <?php if($message): ?>
        <p class="info"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="title" placeholder="Exam Title" required><br>
        <input type="number" name="duration_minutes" placeholder="Duration (minutes)" required><br>
        <input type="number" name="total_marks" placeholder="Total Marks" required><br>
        <button type="submit" name="add_exam">Add Exam</button>
    </form>
    <p><a href="admin_dashboard.php">Back to Dashboard</a></p>
</div>
</body>
</html>
