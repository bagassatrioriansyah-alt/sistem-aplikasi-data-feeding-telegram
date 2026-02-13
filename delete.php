<?php
session_start();
if (!isset($_SESSION['login'])) { exit; }
$conn = mysqli_connect("localhost", "root", "", "telegram_monitor");
$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM messages WHERE id = $id");
header("Location: index.php");
exit;
?>