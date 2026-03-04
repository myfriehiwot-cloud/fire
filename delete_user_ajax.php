<?php
session_start();
require 'config.php';
header('Content-Type: application/json');

if(!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){
    echo json_encode(['error'=>'Unauthorized']);
    exit;
}

if(!isset($_GET['id'])){
    echo json_encode(['error'=>'User ID missing']);
    exit;
}

$id = intval($_GET['id']);
$stmt = $mysqli->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i",$id);
if($stmt->execute()){
    echo json_encode(['success'=>'User deleted']);
}else{
    echo json_encode(['error'=>'Delete failed']);
}
