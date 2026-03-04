<?php
session_start();
require 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['user_id'];
$exam_id = intval($_POST['exam_id'] ?? 0);

if (!$exam_id) {
    die("Invalid exam ID");
}

/* ✅ CHECK: already submitted? */
$check = $mysqli->prepare(
    "SELECT COUNT(*) FROM results WHERE student_id=? AND exam_id=?"
);
$check->bind_param("ii", $student_id, $exam_id);
$check->execute();
$check->bind_result($attempts);
$check->fetch();
$check->close();

if ($attempts > 0) {
    die("<h3>⚠ You already submitted this exam!</h3>
         <a href='student_dashboard.php'>Back to Dashboard</a>");
}

/* FETCH QUESTIONS */
$qstmt = $mysqli->prepare("SELECT * FROM questions WHERE exam_id=?");
$qstmt->bind_param("i", $exam_id);
$qstmt->execute();
$questions = $qstmt->get_result();

$total_score = 0;

while ($q = $questions->fetch_assoc()) {
    $qid = $q['id'];
    $correct = strtoupper($q['correct']);
    $marks = intval($q['marks']);

    /* ✅ VALIDATE ANSWER */
    if (!isset($_POST["ans_$qid"])) {
        $student_answer = '';
        $is_correct = 0;
        $score = 0;
    } else {
        $student_answer = strtoupper(trim($_POST["ans_$qid"]));
        $is_correct = ($student_answer === $correct) ? 1 : 0;
        $score = $is_correct ? $marks : 0;
    }

    $total_score += $score;

    /* INSERT RESULT (safe) */
    $stmt = $mysqli->prepare(
        "INSERT INTO results 
        (student_id, exam_id, question_id, student_answer, is_correct, score)
        VALUES (?,?,?,?,?,?)"
    );
    $stmt->bind_param(
        "iiisii",
        $student_id,
        $exam_id,
        $qid,
        $student_answer,
        $is_correct,
        $score
    );
    $stmt->execute();
}

/* PREVENT RESUBMIT ON REFRESH */
unset($_POST);

?>
<!DOCTYPE html>
<html>
<head>
<title>Exam Submitted</title>
<style>
body{
    font-family:Segoe UI, Tahoma;
    background:#f4f8ff;
    padding:40px;
    text-align:center;
}
.box{
    background:#fff;
    padding:40px;
    max-width:500px;
    margin:auto;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}
h2{color:#1e88e5;}
a{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#1e88e5;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
}
a:hover{background:#0f4c81;}
</style>
</head>

<body>
<div class="box">
<h2>✅ Exam submitted successfully!</h2>
<p>Your total score:</p>
<h1><?= $total_score ?></h1>
<a href="student_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
