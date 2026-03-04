<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

// Delete exam
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM exams WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// List exams
$result = $mysqli->query("SELECT * FROM exams");
?>
<html>
    <head>
        <body>
             <link rel="stylesheet" href="style.css">
<h2>Manage Exams</h2>
<table border="1">
<tr><th>ID</th><th>Title</th><th>Duration</th><th>Total Marks</th><th>Action</th></tr>
<?php while($exam = $result->fetch_assoc()): ?>
<tr>
    <td><?= $exam['id'] ?></td>
    <td><?= $exam['title'] ?></td>
    <td><?= $exam['duration_minutes'] ?></td>
    <td><?= $exam['total_marks'] ?></td>
    <td>
        <a href="edit_exam.php?id=<?= $exam['id'] ?>">Edit</a> |
        <a href="?delete=<?= $exam['id'] ?>" onclick="return confirm('Delete this exam?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
<a href="admin_dashboard.php">Back to Dashboard</a>
</body>
</head>
</html>