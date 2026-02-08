<?php
session_start();
include '../config/db.php';

// Protect admin pages
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

// Get user ID and action from URL
$id     = (int) ($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';

// Allowed actions
$allowed_actions = ['blacklist', 'activate'];

// Check if action is valid
if (!in_array($action, $allowed_actions)) {
    header("Location: manage_users.php");
    exit();
}

// Check if target user exists and is not admin
$stmt = $conn->prepare("SELECT role FROM users WHERE user_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user || $user['role'] === 'admin') {
    // Cannot operate on non-existent users or admins
    header("Location: manage_users.php");
    exit();
}

// Perform status update
$status = $action === 'blacklist' ? 'blacklisted' : 'active';
$stmt = $conn->prepare("UPDATE users SET status = ? WHERE user_id = ?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();
$stmt->close();

// Redirect back to user management page
header("Location: manage_users.php");
exit();
?>