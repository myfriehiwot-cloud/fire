<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

$id = intval($_GET['id']);

// fetch question
$stmt = $mysqli->prepare("SELECT * FROM questions WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$q = $stmt->get_result()->fetch_assoc();

if (!$q) {
    die("Question not found!");
}

// update question
if (isset($_POST['update'])) {
    $question = $_POST['question_text'];
    $a = $_POST['option_a'];
    $b = $_POST['option_b'];
    $c = $_POST['option_c'];
    $d = $_POST['option_d'];
    $correct = $_POST['correct'];
    $marks = $_POST['marks'];

    $stmt = $mysqli->prepare("
        UPDATE questions
        SET question_text=?, option_a=?, option_b=?, option_c=?, option_d=?, correct=?, marks=?
        WHERE id=?
    ");
    $stmt->bind_param("ssssssii",
        $question, $a, $b, $c, $d, $correct, $marks, $id
    );

    $stmt->execute();
    header("Location: manage_questions.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Question</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Question</h2>

<form method="post">
    <textarea name="question_text" required><?= htmlspecialchars($q['question_text']) ?></textarea><br><br>

    <input type="text" name="option_a" value="<?= $q['option_a'] ?>" required><br>
    <input type="text" name="option_b" value="<?= $q['option_b'] ?>" required><br>
    <input type="text" name="option_c" value="<?= $q['option_c'] ?>" required><br>
    <input type="text" name="option_d" value="<?= $q['option_d'] ?>" required><br>

    <select name="correct">
        <option value="A" <?= $q['correct']=='A'?'selected':'' ?>>A</option>
        <option value="B" <?= $q['correct']=='B'?'selected':'' ?>>B</option>
        <option value="C" <?= $q['correct']=='C'?'selected':'' ?>>C</option>
        <option value="D" <?= $q['correct']=='D'?'selected':'' ?>>D</option>
    </select><br><br>

    <input type="number" name="marks" value="<?= $q['marks'] ?>" placeholder="mark"required><br><br>

    <button type="submit" name="update">Update Question</button>
</form>

<br>
<a href="manage_questions.php">Back</a>

</body>
</html>
