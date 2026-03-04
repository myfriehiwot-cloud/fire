<?php
require 'config.php';
$error = $success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $new_password = trim($_POST['new_password']);
    $confirm = trim($_POST['confirm_password']);

    if ($new_password !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        $hash = password_hash($new_password, PASSWORD_DEFAULT);

        $stmt = $mysqli->prepare(
            "UPDATE users SET password=? WHERE username=?"
        );
        $stmt->bind_param("ss", $hash, $username);

        if ($stmt->execute() && $stmt->affected_rows === 1) {
            $success = "Password updated successfully. You can login now.";
        } else {
            $error = "User not found!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<style>
body{font-family:Arial;background:#f5f5f5}
.box{width:350px;margin:80px auto;background:#fff;padding:25px;border-radius:10px}
input,button{width:100%;padding:10px;margin:8px 0}
button{background:#1e88e5;color:#fff;border:none}
.error{color:red}
.success{color:green}
</style>
</head>
<body>

<div class="box">
<h3>Reset Password</h3>

<?php if($error) echo "<p class='error'>$error</p>"; ?>
<?php if($success) echo "<p class='success'>$success</p>"; ?>

<form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="new_password" placeholder="New Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <button type="submit">Reset Password</button>
</form>

<p><a href="login.php">Back to Login</a></p>
</div>

</body>
</html>
