<?php
session_start();
if (!isset($_SESSION['admin'])) header("Location: admin.php");

$conn = new mysqli("localhost", "root", "", "yanbu_health");
if ($conn->connect_error) die("فشل الاتصال");

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    $conn->query("UPDATE requests SET status='confirmed' WHERE id=$id");
}

header("Location: admin.php");
?>