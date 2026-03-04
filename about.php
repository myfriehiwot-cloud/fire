<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us</title>
<style>
/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* BODY */
body {
    background: #e6f9e6; /* soft green background */
    padding: 50px;
    color: #333;
    transition: background 0.3s;
}

/* CONTAINER */
.container {
    background: #fff;
    padding: 40px;
    max-width: 800px;
    margin: auto;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    animation: fadeIn 0.6s ease-in-out;
    transition: transform 0.3s, box-shadow 0.3s;
}

.container:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

/* HEADINGS */
h2 {
    color: #27ae60; /* green */
    margin-bottom: 20px;
    text-align: center;
}

/* PARAGRAPHS */
p {
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 15px;
    text-align: justify;
}

/* LINKS */
a {
    text-decoration: none;
    color: #27ae60;
    font-weight: bold;
    transition: 0.3s;
}

a:hover {
    color: #1e8449;
    transform: translateY(-2px);
}

/* ANIMATION */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<div class="container">
    <h2>About Us</h2>
    <p>
        Our Online Exam Management System is designed to simplify examinations
        for schools and universities. It provides a secure, efficient,
        and user-friendly platform for online exams.
    </p>
    <p>
        Admins manage exams and users, while students take exams and view results.
    </p>
    <br>
    <a href="index.php">← Back to Home</a>
</div>

</body>
</html>
