<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['student','admin'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

/* ================= DELETE (ADMIN ONLY) ================= */
if ($role === 'admin' && isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM results WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* ================= FETCH RESULTS ================= */
if ($role === 'admin') {

    // ADMIN: one row per student per exam (NO DUPLICATE)
    $sql = "
        SELECT 
            MIN(r.id) AS id,
            u.username,
            e.title,
            SUM(r.score) AS total_score
        FROM results r
        JOIN users u ON u.id = r.student_id
        JOIN exams e ON e.id = r.exam_id
        GROUP BY r.student_id, r.exam_id
        ORDER BY e.created_at DESC
    ";
    $stmt = $mysqli->prepare($sql);

} else {

    // STUDENT: only his/her exams
    $sql = "
        SELECT 
            e.title,
            SUM(r.score) AS total_score
        FROM results r
        JOIN exams e ON e.id = r.exam_id
        WHERE r.student_id = ?
        GROUP BY r.exam_id
        ORDER BY e.created_at DESC
    ";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Exam Results</title>

<style>
    .home-img{
    display:block;
    margin:30px auto;
}
* { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
body { background:linear-gradient(135deg,#cfd9df,#e2ebf0); min-height:100vh; display:flex; justify-content:center; align-items:flex-start; padding-top:50px; color:#333; }
.container { background:#fff; width:95%; max-width:900px; padding:30px; border-radius:15px; box-shadow:0 12px 30px rgba(0,0,0,0.1); animation:fadeIn 0.6s ease-in-out; }
h2 { text-align:center; color:#1e3c72; margin-bottom:20px; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
table th { background:linear-gradient(135deg,#2193b0,#6dd5ed); color:#fff; padding:12px; font-weight:bold; text-align:center; border-radius:8px 8px 0 0; }
table td { padding:12px; text-align:center; border-bottom:1px solid #ddd; transition: transform 0.3s, background 0.3s; }
table tr:hover td { background:#f1f5ff; transform:translateX(5px); }
.logout { display:inline-block; margin-top:20px; padding:12px 25px; background:linear-gradient(135deg,#38ef7d,#11998e); color:#fff; text-decoration:none; font-weight:bold; border-radius:8px; transition:all 0.3s ease; }
.logout:hover { background:linear-gradient(135deg,#11998e,#38ef7d); transform:translateY(-3px); box-shadow:0 8px 20px rgba(0,0,0,0.2); }
.delete-btn { padding:5px 10px; background:red; color:#fff; border:none; border-radius:5px; cursor:pointer; text-decoration:none; }
.delete-btn:hover { background:#b30000; }
p { text-align:center; font-size:16px; color:#555; }
@keyframes fadeIn { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
</style>
</head>
<body>
    <img src="   data:image/webp;base64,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   " class="home-img" alt="Online Exam" height="300"width="500">
<div class="container">
<h2><?= $role==='admin' ? "All Students Results" : "Your Exam Results" ?></h2>

<?php if ($result->num_rows === 0): ?>
    <p>No results yet.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <?php if($role==='admin'): ?><th>Student</th><?php endif; ?>
                <th>Exam</th>
                <th>Score</th>
                <?php if($role==='admin'): ?><th>Action</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <?php if($role==='admin'): ?><td><?= htmlspecialchars($row['username']) ?></td><?php endif; ?>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['total_score']) ?></td>
                    <?php if($role==='admin'): ?>
                        <td>
                            <a class="delete-btn" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this result?');">Delete</a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>

<a class="logout" href="<?= $role==='admin' ? 'admin_dashboard.php' : 'student_dashboard.php' ?>">Back to Dashboard</a>
</div>
</body>
</html>
