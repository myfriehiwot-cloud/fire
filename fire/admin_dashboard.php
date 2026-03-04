<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}


?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<style>

.home-img{
    display:block;
    margin:30px auto;
}


</style>
    <img src="https://th.bing.com/th/id/OIP.Sb2sJXWWs295BxTY7WZ1QAHaEL?w=305&h=180&c=7&r=0&o=7&cb=ucfimg2&pid=1.7&rm=3&ucfimg=1" class="home-img" alt="Online Exam" height="300"width="500">

  <a href="logout.php">Logout</a>  
<div class="container">
    <h1>Welcome, Admin!</h1>
    <p>Manage your exams, questions, and users here.</p>
<nav>
    <ul>
        <li><a href="manage_users.php">Manage Users</a></li>
        <li><a href="manage_exams.php">Manage Exams</a></li>
        <li><a href="manage_questions.php">Manage Questions</a></li>
        <li><a href="add_questions.php">Add Questions</a></li> <!-- new link -->
        <li><a href="view_results.php">View Results</a></li>
        <li><a href="add_exam.php">add exam_course</a></li>
        <li><a href="admin_logout.php">Logout</a></li>
   
    </ul>
</nav>
<link rel="stylesheet" href="admin_dashboard.css">
           
</div>
</body>
</html>
