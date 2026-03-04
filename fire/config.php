<?php
// Start session only if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ===== DATABASE CONFIG (XAMPP) ===== */
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "root";          // ✅ XAMPP default (EMPTY)
$DB_NAME = "kidist";
       // ✅ XAMPP MySQL default port

$mysqli =mysqli_connect(
    $DB_HOST,
    $DB_USER,
    $DB_PASS,
    $DB_NAME,
  
);

if ($mysqli->connect_error) {
    die("❌ DB Connection Failed: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");


