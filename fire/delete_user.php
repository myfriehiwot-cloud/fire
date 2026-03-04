<?php
require "config.php";
require "functions.php";

if(!is_admin()) die("Access Denied");

$id = intval($_GET['id']);
$mysqli->query("DELETE FROM users WHERE id=$id");
redirect("manage_users.php");
?>