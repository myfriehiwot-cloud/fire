<?php
session_start();
require 'config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'student'){
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['user_id'];

// Fetch all exams
$result = $mysqli->query("SELECT * FROM exams");
?>
<!DOCTYPE html>
<html>
<head>
    <style>

.home-img{
    display:block;
    margin:30px auto;
}


</style>
    <meta charset="UTF-8">
    <title>Start Exam</title>
    <style>
        /* ===== RESET ===== */
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }

        /* ===== BODY ===== */
        body {
            background: linear-gradient(135deg, #ffe6f0, #ffd6e8);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:flex-start;
            padding:50px 0;
            color:#333;
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width:800px;
            width:90%;
            background:#fff;
            border-radius:20px;
            padding:30px 40px;
            box-shadow:0 15px 40px rgba(0,0,0,0.15);
            animation:fadeIn 0.7s ease;
        }

        h2 {
            text-align:center;
            margin-bottom:25px;
            color:#ff3385;
        }

        /* ===== EXAM LIST ===== */
        ul {
            list-style:none;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
        }

        ul li a {
            display:block;
            padding:20px;
            text-align:center;
            background:linear-gradient(135deg,#ff5fa2,#ff8fc7);
            color:#fff;
            font-weight:600;
            border-radius:15px;
            text-decoration:none;
            transition:0.4s;
            box-shadow:0 8px 20px rgba(0,0,0,0.1);
        }

        ul li a:hover {
            transform:translateY(-5px) scale(1.03);
            box-shadow:0 15px 35px rgba(0,0,0,0.2);
            background:linear-gradient(135deg,#ff3385,#ff69b4);
        }

        /* BACK LINK */
        a.back {
            display:inline-block;
            margin-top:25px;
            text-decoration:none;
            color:#ff3385;
            font-weight:600;
            padding:10px 20px;
            border-radius:12px;
            border:2px solid #ff3385;
            transition:0.3s;
        }

        a.back:hover {
            background:#ff3385;
            color:#fff;
            transform:scale(1.05);
        }

        /* ===== ANIMATION ===== */
        @keyframes fadeIn {
            from {opacity:0; transform:translateY(15px);}
            to {opacity:1; transform:translateY(0);}
        }
    </style>
</head>
<body>

    <img src="data:image/webp;base64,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" class="home-img" alt="Online Exam" height="300"width="500">
<div class="container">
    <h2>Available Exams</h2>
    <?php if($result->num_rows === 0): ?>
        <p style="text-align:center;">No exams available now.</p>
    <?php else: ?>
        <ul>
        <?php while($exam = $result->fetch_assoc()): ?>
            <li>
                <a href="take_exam.php?exam_id=<?= $exam['id'] ?>">
                    <?= htmlspecialchars($exam['title']) ?> <br>
                    (<?= $exam['duration_minutes'] ?> mins)
                </a>
            </li>
        <?php endwhile; ?>
        </ul>
    <?php endif; ?>
    <a href="student_dashboard.php" class="back">← Back to Dashboard</a>
      <a href="logout.php" class="logout">Logout</a>
        
</div>
</body>
</html>

