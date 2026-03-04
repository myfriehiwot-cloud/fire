<?php
session_start();
require 'config.php';

// 🔐 Admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get exam id
if (!isset($_GET['id'])) {
    header("Location: manage_exams.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch exam
$stmt = $mysqli->prepare("SELECT * FROM exams WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$exam = $result->fetch_assoc();

if (!$exam) {
    die("Exam not found");
}

// Update exam
if (isset($_POST['update_exam'])) {
    $title = $_POST['title'];
    $duration = $_POST['duration'];
    $marks = $_POST['marks'];

    $stmt = $mysqli->prepare(
        "UPDATE exams SET title=?, duration_minutes=?, total_marks=? WHERE id=?"
    );
    $stmt->bind_param("siii", $title, $duration, $marks, $id);
    $stmt->execute();

    header("Location: manage_exams.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Exam</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Exam</h2>

    <form method="post">
        <input type="text" name="title" value="<?= $exam['title'] ?>"placeholder="please insert exam title" required>
        <input type="number" name="duration" value="<?= $exam['duration_minutes'] ?>" placeholder="please insert exam duration"required>
        <input type="number" name="marks" value="<?= $exam['total_marks'] ?>" placeholder="please insert exam mark"required>
        <button type="submit" name="update_exam">Update Exam</button>
    </form>

    <br>
    <a href="manage_exams.php">⬅ Back</a>
</div>
</body>
</html>
