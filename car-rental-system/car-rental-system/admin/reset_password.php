<?php
session_start();
include '../config/db.php';

/* Admin login check */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit;
}

$admin_id     = $_SESSION['user_id'];
$new_password = $_POST['new_password'] ?? '';

if (strlen($new_password) < 6) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

/* Hash password */
$hashed = password_hash($new_password, PASSWORD_DEFAULT);

/* Update password */
$stmt = $conn->prepare("
    UPDATE users 
    SET password = ?
    WHERE user_id = ?
");
$stmt->bind_param("si", $hashed, $admin_id);
$stmt->execute();

/* 回到上一页 */
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
?>