<?php
session_start();
include '../config/db.php';

// Only allow admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit;
}

$admin_id = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name             = $_POST['name'] ?? '';
    $phone            = $_POST['phone'] ?? '';
    $old_password     = $_POST['old_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Fetch current admin password
    $res   = mysqli_query($conn, "SELECT password FROM users WHERE user_id='$admin_id'");
    $admin = mysqli_fetch_assoc($res);

    // Verify old password
    if (!password_verify($old_password, $admin['password'])) {
        $_SESSION['error'] = "Current password is incorrect.";
        header("Location: profile.php");
        exit;
    }

    // If new password provided, check confirmation
    if (!empty($new_password)) {
        if ($new_password !== $confirm_password) {
            $_SESSION['error'] = "New password and confirm password do not match.";
            header("Location: profile.php");
            exit;
        }
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $update_sql        = "UPDATE users SET name='$name', phone='$phone', password='$new_password_hash' WHERE user_id='$admin_id'";
    } else {
        // Update profile without changing password
        $update_sql = "UPDATE users SET name='$name', phone='$phone' WHERE user_id='$admin_id'";
    }

    mysqli_query($conn, $update_sql);
    $_SESSION['success'] = "Profile updated successfully.";
    header("Location: profile.php");
    exit;
}

// Initial page load: fetch admin info
$res   = mysqli_query($conn, "SELECT name, email, phone FROM users WHERE user_id='$admin_id'");
$admin = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Admin Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-5" style="max-width:600px">
    <h4 class="mb-4">Edit Profile</h4>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <!-- Name -->
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name"
                   class="form-control"
                   value="<?= htmlspecialchars($admin['name']) ?>" required>
        </div>

        <!-- Email (readonly) -->
        <div class="mb-3">
            <label>Email</label>
            <input type="email"
                   class="form-control"
                   value="<?= htmlspecialchars($admin['email']) ?>"
                   readonly>
        </div>

        <!-- Phone -->
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone"
                   class="form-control"
                   value="<?= htmlspecialchars($admin['phone']) ?>">
        </div>

        <hr>

        <!-- Old password -->
        <div class="mb-3">
            <label>Current Password</label>
            <input type="password" name="old_password"
                   class="form-control" required>
        </div>

        <!-- New password -->
        <div class="mb-3">
            <label>New Password (optional)</label>
            <input type="password" name="new_password"
                   class="form-control">
        </div>

        <!-- Confirm new password -->
        <div class="mb-3">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password"
                   class="form-control">
            <small class="text-muted">
                Required only if you enter a new password
            </small>
        </div>

        <button class="btn btn-success w-100">
            Save Changes
        </button>

        <a href="profile.php" class="btn btn-secondary w-100 mt-2">
            Cancel
        </a>
    </form>
</div>

</body>
</html>