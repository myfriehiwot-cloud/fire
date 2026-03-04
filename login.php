<?php
session_start();
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $mysqli->prepare("SELECT id, password, role FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['role'] = $role;

            if ($role === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: student_dashboard.php");
            }
            exit;
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "User not found!";
    }
}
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
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
     <a href="index.php" class="back-btn">← Back to Home</a>
     <img src="data:image/webp;base64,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" class="home-img" alt="Online Exam" height="300" width="300">

</head>
<body>
    
<div class="container">
    <h2>Login</h2>

    <?php if($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>

    <p>Student? <a href="student_register.php">Register here</a></p>
    <p><a href="forgot_password.php">Forgot password?</a></p>

</div>
</body>
</html>
