<?php
session_start();
include '../config/db.php';

// Protect admin pages
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit;
}

$admin_id     = $_SESSION['user_id'];
$name         = mysqli_real_escape_string($conn, $_POST['name']);
$phone        = mysqli_real_escape_string($conn, $_POST['phone']);
$old_password = $_POST['old_password'];
$new_password = $_POST['new_password'];

/* Fetch old password */
$res = mysqli_query(
    $conn,
    "SELECT password FROM users WHERE user_id='$admin_id'"
);
$user = mysqli_fetch_assoc($res);

/* Verify old password */
if (!password_verify($old_password, $user['password'])) {
    $_SESSION['error'] = "Current password is incorrect.";
    header("Location: profile.php");
    exit;
}

/* Update profile (excluding email) */
mysqli_query(
    $conn,
    "UPDATE users
     SET name='$name', phone='$phone'
     WHERE user_id='$admin_id'"
);

/* If new password is provided → update password */
if (!empty($new_password)) {
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
    mysqli_query(
        $conn,
        "UPDATE users
         SET password='$hashed'
         WHERE user_id='$admin_id'"
    );
}

/* Set success message and redirect */
$_SESSION['success'] = "Profile updated successfully.";
header("Location: profile.php");
exit;
?>