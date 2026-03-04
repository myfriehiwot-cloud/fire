<?php
session_start();
require 'config.php';

// Admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$error = $success = '';

// Fetch all exams
$exams_result = $mysqli->query("SELECT id, title FROM exams");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exam_id = intval($_POST['exam_id']);
    $question_text = trim($_POST['question_text']);
    $option_a = trim($_POST['option_a']);
    $option_b = trim($_POST['option_b']);
    $option_c = trim($_POST['option_c']);
    $option_d = trim($_POST['option_d']);
    $correct = $_POST['correct'];
    $marks = intval($_POST['marks']);

    $stmt = $mysqli->prepare("INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct, marks) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("issssssi", $exam_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct, $marks);

    if ($stmt->execute()) {
        $success = "Question added successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Question</title>
    <link rel="stylesheet" href="style.css">
      <a href="logout.php" class="logout">Logout</a>
</head>
<body>
          <a href="admin_dashboard.php" class="back">← Back to admin_dashboard</a>
<div class="container">
    <h2>Add New Question</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <?php if($success) echo "<p class='success'>$success</p>"; ?>

    <form method="post">
        <label>Exam:</label>
        <select name="exam_id" required>
            <option value="">Select Exam</option>
            <?php while($exam = $exams_result->fetch_assoc()): ?>
                <option value="<?= $exam['id'] ?>"><?= htmlspecialchars($exam['title']) ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <input type="text" name="question_text" placeholder="Question Text" required><br>
        <input type="text" name="option_a" placeholder="Option A" required><br>
        <input type="text" name="option_b" placeholder="Option B" required><br>
        <input type="text" name="option_c" placeholder="Option C" required><br>
        <input type="text" name="option_d" placeholder="Option D" required><br>

        <label>Correct Option:</label>
        <select name="correct" required>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
        </select><br><br>

        <input type="number" name="marks" placeholder="Marks" required><br>
        <button type="submit">Add Question</button>
    </form>
</div>
</body>
</html>
