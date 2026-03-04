<?php
//<img src="images/exam.png" class="home-img" alt="Online Exam">

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";      // xampp -> ""
$DB_NAME = "kidist";
$DB_PORT = 3307;


$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, "", $DB_PORT);

if ($mysqli->connect_error) {
    die("❌ Connection failed: " . $mysqli->connect_error);
}


$sql = "

CREATE DATABASE IF NOT EXISTS OEMS;
USE OEMS;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS exams (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  duration_minutes INT NOT NULL DEFAULT 30,
  total_marks INT DEFAULT 0,
  created_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS questions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  exam_id INT NOT NULL,
  question_text TEXT NOT NULL,
  option_a VARCHAR(255) NOT NULL,
  option_b VARCHAR(255) NOT NULL,
  option_c VARCHAR(255) NOT NULL,
  option_d VARCHAR(255) NOT NULL,
  correct CHAR(1) NOT NULL,
  marks INT DEFAULT 1,
  FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  exam_id INT NOT NULL,
  score INT NOT NULL,
  taken_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
);

";

/* ================================
   EXECUTE
================================ */
if ($mysqli->multi_query($sql)) {
    do {
        // flush results
    } while ($mysqli->next_result());

    echo "<h2>✅ Database & Tables Created Successfully!</h2>";
} else {
    echo "❌ Error: " . $mysqli->error;
}

$mysqli->close();
?>
