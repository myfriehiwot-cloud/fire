<?php

require 'config.php';

require "functions.php";

if(!is_logged_in() || !is_admin()) die("Access Denied");

$exams = $mysqli->query("SELECT * FROM exams ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Manage Exams</title><link rel="stylesheet" href="style.css"></head>
<body>
    <link rel="stylesheet" href="style.css">

<div class="container"><div class="card">
<h2>Manage Exams</h2>
<?php while($e = $exams->fetch_assoc()): ?>
<div class="exam-card">
    <h4><?= htmlspecialchars($e['title']) ?></h4>
    <p>Duration: <?= $e['duration_minutes'] ?> min | Total Marks: <?= $e['total_marks'] ?></p>
    <a class="btn btn-primary" href="add_questions.php?exam_id=<?= $e['id'] ?>">Add Questions</a>
</div>
<?php endwhile; ?>
<a class="btn btn-ghost" href="dashboard.php">Back</a>
</div></div>
</body>
</html>
