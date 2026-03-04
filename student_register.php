<?php
session_start();
require 'config.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email = trim($_POST['email']);

    // Check if username exists
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "Username already exists!";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO users (username,password,role,email) VALUES (?,?, 'student', ?)");
        $stmt->bind_param("sss",$username,$password,$email);
        if ($stmt->execute()) {
            $success = "Student registered successfully! You can now login.";
        } else {
            $error = "Registration failed!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Register</title>
    <link rel="stylesheet" href="style.css">
      <a href="logout.php" class="logout">Logout</a>
</head>
<body>
    <style>

.home-img{
    display:block;
    margin:30px auto;
}


</style>
    <img src="https://th.bing.com/th/id/OIP.usbihMjjWIw63wdT2PRyZAHaEH?w=299&h=180&c=7&r=0&o=7&cb=ucfimg2&pid=1.7&rm=3&ucfimg=1" class="home-img" alt="Online Exam"height="300"width="500">

<div class="container">
    <h2>Student Register</h2>
    <?php if($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <?php if($success): ?><p class="success"><?= $success ?></p><?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Register</button>
    </form>
    <p>Already have account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
