 
<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>

<style>
/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Tahoma;
}

/* BODY */
body{
    background:linear-gradient(135deg,#e3f2fd,#fce4ec);
    min-height:100vh;
    padding:40px;
}

/* CONTAINER */
.container{
    background:#fff;
    max-width:1000px;
    margin:auto;
    padding:30px;
    border-radius:16px;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
    animation:fadeIn .6s ease;
}

/* HEADINGS */
h2,h3{
    color:#1e88e5;
    margin-bottom:15px;
}

/* MESSAGES */
.success{
    background:#e8f5e9;
    color:#2e7d32;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
}
.error{
    background:#ffebee;
    color:#c62828;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
}

/* FORM */
form{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:12px;
    margin-bottom:30px;
}

input,select{
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    transition:.3s;
}
input:focus,select:focus{
    border-color:#1e88e5;
    box-shadow:0 0 6px rgba(30,136,229,.4);
    outline:none;
}

/* BUTTONS */
button{
    padding:10px 16px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    transition:.3s;
}

.add-btn{
    background:linear-gradient(135deg,#1e88e5,#42a5f5);
    color:#fff;
}
.add-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(0,0,0,.2);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th{
    background:#1e88e5;
    color:#fff;
    padding:12px;
}
td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

tr:hover{
    background:#f1f6ff;
}

/* ACTION BUTTONS */
.update-btn{
    background:#43a047;
    color:#fff;
}
.update-btn:hover{
    background:#2e7d32;
    transform:scale(1.05);
}

.delete-btn{
    background:#e53935;
    color:#fff;
}
.delete-btn:hover{
    background:#c62828;
    transform:scale(1.05);
}

/* LOGOUT */
.logout{
    float:right;
    text-decoration:none;
    background:#e53935;
    color:#fff;
    padding:8px 14px;
    border-radius:8px;
}
.logout:hover{
    background:#c62828;
}

/* ANIMATION */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}
</style>
</head>

<body>
    <?php
session_start();
require 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$error = $success = "";

// ADD USER
if (isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = $_POST['role'];

    if (!preg_match("/^[A-Za-z]+$/", $username)) {
        $error = "Username must contain only letters!";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare(
            "INSERT INTO users (username,email,password,role) VALUES (?,?,?,?)"
        );
        $stmt->bind_param("ssss", $username, $email, $hash, $role);

        if ($stmt->execute()) {
            $success = "User added successfully!";
        } else {
            $error = "Error adding user!";
        }
    }
}

// DELETE USER
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $success = "User deleted successfully!";
    } else {
        $error = "Delete failed!";
    }
}

$result = $mysqli->query(
    "SELECT id, username, email, role FROM users WHERE role = 'student'"
);
?>
    
<div class="container">

<a href="logout.php" class="logout">Logout</a>
<a href="admin_dashboard.php" class="admin_dashboard">back to dashboard</a>

<h2>Manage Users</h2>

<?php if($error) echo "<div class='error'>$error</div>"; ?>
<?php if($success) echo "<div class='success'>$success</div>"; ?>


<h3>Existing Users</h3>
<table>
<tr>
    <th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Actions</th>
</tr>

<?php while($u = $result->fetch_assoc()): ?>
<tr>
    <td><?= $u['id'] ?></td>
    <td><?= htmlspecialchars($u['username']) ?></td>
    <td><?= htmlspecialchars($u['email']) ?></td>
    <td><?= $u['role'] ?></td>
    <td>
        <a href="edit_user.php?id=<?= $u['id'] ?>">
            <button class="update-btn">Update</button>
        </a>
        <a href="manage_users.php?delete=<?= $u['id'] ?>"
           onclick="return confirm('Delete this user?')">
            <button class="delete-btn">Delete</button>
              
        </a>
        
    </td>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>
