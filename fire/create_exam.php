<?php
require "config.php";
require "functions.php";

if(!is_logged_in() || !is_admin()) die("Access Denied");

$error = "";
if(isset($_POST['create'])){
    $title = sanitize($_POST['title']);
    $duration = intval($_POST['duration']);
    $total_marks = intval($_POST['total_marks']);
    $created_by = $_SESSION['user_id'];

    $stmt = $mysqli->prepare("INSERT INTO exams(title,duration_minutes,total_marks,created_by) VALUES(?,?,?,?)");
    $stmt->bind_param("siii",$title,$duration,$total_marks,$created_by);
    if($stmt->execute()){
        redirect("manage_exam.php");
    } else {
        $error = "Failed to create exam!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head><title>Create Exam</title><link rel="stylesheet" href="style.css"></head>
<body>
    <link rel="stylesheet" href="style.css">

<div class="container"><div class="card">
<h2>Create Exam</h2>
<?php if($error!="") echo "<div class='alert alert-error'>$error</div>"; ?>
<form method="post">
    <div class="form-row"><label>Exam Title</label><input type="text" name="title" required></div>
    <div class="form-row"><label>Duration (minutes)</label><input type="number" name="duration" value="30" required></div>
    <div class="form-row"><label>Total Marks</label><input type="number" name="total_marks" value="100" required></div>
    <button class="btn" type="submit" name="create">Create Exam</button>
</form>
<a class="btn btn-ghost" href="dashboard.php">Back</a>
</div></div>
</body>
</html>
