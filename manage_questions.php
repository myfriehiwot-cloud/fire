<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

// Delete question
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM questions WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// List questions
$result = $mysqli->query("
    SELECT q.id, q.question_text, q.marks, e.title AS exam_title
    FROM questions q
    LEFT JOIN exams e ON q.exam_id = e.id
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Questions</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Manage Questions</h2>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Question</th>
    <th>Exam</th>
    <th>Marks</th>
    <th>Action</th>
</tr>

<?php while($q = $result->fetch_assoc()): ?>
<tr>
    <td><?= $q['id'] ?></td>
    <td><?= htmlspecialchars($q['question_text']) ?></td>
    <td><?= htmlspecialchars($q['exam_title']) ?></td>
    <td><?= $q['marks'] ?></td>
    <td>
        <a href="edit_question.php?id=<?= $q['id'] ?>">Edit</a> |
        <a href="manage_questions.php?delete=<?= $q['id'] ?>"
           onclick="return confirm('Delete this question?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

<br>
<a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
