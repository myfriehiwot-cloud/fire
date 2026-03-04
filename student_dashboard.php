<?php
session_start();
require 'config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'student'){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>

<style>
/* ===== RESET ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

/* ===== BODY ===== */
body{
    background: linear-gradient(135deg,#ffd6e8,#ffeaf3);
    min-height:100vh;
}

/* ===== DASHBOARD ===== */
.dashboard{
    max-width:1100px;
    margin:40px auto;
    padding:20px;
}

/* ===== HEADER ===== */
.header{
    background: linear-gradient(135deg,#ff5fa2,#ff8fc7);
    color:#fff;
    padding:25px 30px;
    border-radius:16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
    animation: slideDown 0.7s ease;
}

.header h1{
    font-size:1.9rem;
}

/* ===== LOGOUT ===== */
.logout{
    text-decoration:none;
    background:#fff;
    color:#ff3385;
    padding:10px 22px;
    border-radius:30px;
    font-weight:600;
    transition:0.3s;
}

.logout:hover{
    background:#ff3385;
    color:#fff;
    transform:scale(1.05);
}

/* ===== CARDS ===== */
.cards{
    margin-top:40px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
}

/* ===== CARD ===== */
.card{
    background:#fff;
    padding:35px 25px;
    border-radius:18px;
    text-align:center;
    box-shadow:0 12px 30px rgba(0,0,0,0.1);
    transition:0.4s;
    position:relative;
    overflow:hidden;
}

.card::before{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(135deg,#ff69b4,#ff9ad5);
    opacity:0;
    transition:0.4s;
}

.card:hover::before{
    opacity:0.15;
}

.card:hover{
    transform:translateY(-10px);
    box-shadow:0 20px 45px rgba(0,0,0,0.2);
}

.card h2{
    color:#ff3385;
    margin-bottom:15px;
    position:relative;
}

.card p{
    color:#555;
    margin-bottom:25px;
    position:relative;
}

/* ===== BUTTON ===== */
.btn{
    text-decoration:none;
    display:inline-block;
    background:linear-gradient(135deg,#ff5fa2,#ff8fc7);
    color:#fff;
    padding:14px 30px;
    border-radius:30px;
    font-weight:600;
    transition:0.3s;
    position:relative;
}

.btn:hover{
    background:linear-gradient(135deg,#ff3385,#ff69b4);
    transform:scale(1.08);
}

/* ===== ANIMATION ===== */
@keyframes slideDown{
    from{opacity:0;transform:translateY(-20px);}
    to{opacity:1;transform:translateY(0);}
}
</style>
</head>

<body>
        
<style>

.home-img{
    display:block;
    margin:30px auto;
}


</style>
<img src="data:image/webp;base64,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" class="home-img" alt="Online Exam" height="300"width="500">

<div class="dashboard">

    <div class="header">
        <h1>🎓 Student Dashboard</h1>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="cards">

        <div class="card">
            <h2>📝 Start Exam</h2>
            <p>Take available exams and test your knowledge.</p>
            <a href="start_exam.php" class="btn">Start Now</a>
        </div>

        <div class="card">
            <h2>📊 View Results</h2>
            <p>Check your exam scores and performance.</p>
            <a href="view_results.php" class="btn">View Results</a>
        </div>

    </div>

</div>

</body>
</html>

