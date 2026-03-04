<?php
session_start();
require 'config.php';

// Student only
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'student'){
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['user_id'];
$exam_id = intval($_GET['exam_id'] ?? 0);
if(!$exam_id) die("Invalid exam ID");

// Fetch exam info
$exam = $mysqli->query("SELECT * FROM exams WHERE id=$exam_id")->fetch_assoc();
if(!$exam) die("Exam not found");

// Fetch questions
$questions = $mysqli->query("SELECT * FROM questions WHERE exam_id=$exam_id");
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($exam['title']) ?> - Take Exam</title>
    <link rel="stylesheet" href="style.css">
      <a href="logout.php" class="logout">Logout</a>
</head>
<body>
<div class="container">
<h2>Exam: <?= htmlspecialchars($exam['title']) ?></h2>
<form method="post" action="submit_exam.php">
<input type="hidden" name="exam_id" value="<?= $exam_id ?>">
<?php while($q = $questions->fetch_assoc()): ?>
    <div class="question">
        <p><?= htmlspecialchars($q['question_text']) ?> (<?= $q['marks'] ?> marks)</p>
        <input type="radio" name="ans_<?= $q['id'] ?>" value="A" required> <?= htmlspecialchars($q['option_a']) ?><br>
        <input type="radio" name="ans_<?= $q['id'] ?>" value="B"> <?= htmlspecialchars($q['option_b']) ?><br>
        <input type="radio" name="ans_<?= $q['id'] ?>" value="C"> <?= htmlspecialchars($q['option_c']) ?><br>
        <input type="radio" name="ans_<?= $q['id'] ?>" value="D"> <?= htmlspecialchars($q['option_d']) ?><br>
    </div>
<?php endwhile; ?>
<button type="submit">Submit Exam</button>
    <a href="student_dashboard.php" class="back">← Back to Dashboard</a>
        <a href="start_exam.php" class="back">← Back to start_exam</a>
</button>
</form>
</div>
</body>
</html>
