<?php
session_start();
require 'config.php';

// Admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// GET ID
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) die("Invalid User ID");

$error = $success = "";

// FETCH USER
$stmt = $mysqli->prepare("SELECT id, username, email, role FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) die("User not found");

// UPDATE USER
if (isset($_POST['update_user'])) {

    $id       = intval($_POST['id']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $role     = $_POST['role'];
    $password = trim($_POST['password']);

    if (!preg_match("/^[A-Za-z]+$/", $username)) {
        $error = "Username must contain only letters!";
    } else {

        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare(
                "UPDATE users SET username=?, email=?, role=?, password=? WHERE id=?"
            );
            $stmt->bind_param("ssssi", $username, $email, $role, $hash, $id);
        } else {
            $stmt = $mysqli->prepare(
                "UPDATE users SET username=?, email=?, role=? WHERE id=?"
            );
            $stmt->bind_param("sssi", $username, $email, $role, $id);
        }

        if ($stmt->execute()) {
            $success = "User updated successfully!";
        } else {
            $error = "Update failed!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<style>
body{
    font-family:Segoe UI;
    background:#f4f8ff;
    padding:40px;
}
.container{
    background:#fff;
    max-width:500px;
    margin:auto;
    padding:30px;
    border-radius:14px;
    box-shadow:0 12px 30px rgba(0,0,0,.12);
}
h2{text-align:center;color:#1e88e5;}
input, select, button{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:6px;
    border:1px solid #ccc;
}
input[readonly]{
    background:#f0f0f0;
}
button{
    background:#1e88e5;
    color:#fff;
    border:none;
    font-size:16px;
    cursor:pointer;
}
button:hover{
    background:#1565c0;
}
.error{color:red;}
.success{color:green;}
a{text-decoration:none;color:#1e88e5;font-weight:bold;}
</style>
</head>

<body>
<div class="container">
<h2>Edit User</h2>

<?php if($error) echo "<p class='error'>$error</p>"; ?>
<?php if($success) echo "<p class='success'>$success</p>"; ?>

<form method="post">

    <!-- SHOW ID -->
    <input type="text" value="User ID: <?= $user['id'] ?>" readonly>

    <!-- HIDDEN ID -->
    <input type="hidden" name="id" value="<?= $user['id'] ?>">

    <input type="text" name="username"
           value="<?= htmlspecialchars($user['username']) ?>" required>

    <input type="email" name="email"
           value="<?= htmlspecialchars($user['email']) ?>" required>

    <select name="role" required>
        <option value="student" <?= $user['role']=='student'?'selected':'' ?>>Student</option>
        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
    </select>

    <input type="password" name="password"
           placeholder="New Password (leave blank to keep old)">

    <button type="submit" name="update_user">Update User</button>
</form>

<br>
<a href="manage_users.php">← Back to Manage Users</a>
</div>
</body>
</html>
