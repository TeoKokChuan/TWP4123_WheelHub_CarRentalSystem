<?php
session_start();
include '../config/db.php';

/*  Admin access protection */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

/* Get current admin ID */
$admin_id = $_SESSION['user_id'];

/*  Fetch admin information */
$stmt = $conn->prepare("
    SELECT name, email, phone, role, created_at
    FROM users
    WHERE user_id = ?
");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Profile</title>

    <!-- Main stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Bootstrap CSS -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    >
</head>

<body>
<div class="d-flex">

    <!-- Sidebar -->
    <?php include '../admin/sidebar.php'; ?>

    <!-- Main content -->
    <div class="flex-grow-1 p-4">
        <h3>Admin Profile</h3>
        <p class="text-muted">View administrator account information</p>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Profile card -->
        <div class="card shadow-sm" style="max-width: 500px;">
            <div class="card-body">

                <!-- Name -->
                <div class="mb-3">
                    <label class="text-muted">Name</label>
                    <div class="fw-bold">
                        <?= htmlspecialchars($admin['name']) ?>
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="text-muted">Email</label>
                    <div>
                        <?= htmlspecialchars($admin['email']) ?>
                    </div>
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label class="text-muted">Phone</label>
                    <div>
                        <?= htmlspecialchars($admin['phone'] ?? '-') ?>
                    </div>
                </div>

                <!-- Role -->
                <div class="mb-3">
                    <label class="text-muted">Role</label><br>
                    <span class="badge bg-danger">
                        <?= ucfirst($admin['role']) ?>
                    </span>
                </div>

                <!-- Account created date -->
                <div class="mb-3">
                    <label class="text-muted">Account Created</label>
                    <div>
                        <?= $admin['created_at'] ?>
                    </div>
                </div>

                <hr>
                <a href="profile_edit.php" class="btn btn-primary">
                    Edit Profile
                </a>
                <br></br>
                <div class="text-muted small">
                    This account has full administrative privileges.
                </div>
            </div>
        </div>
    </div>

</div>
</body>
</html>