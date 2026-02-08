<?php
// Start session
session_start();

// Database & header
include "../config/db.php";
include "../include/header.php";

/* Login Check */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = "";
$error   = "";

/*Fetch User Info*/
$stmt = $conn->prepare("
    SELECT name, email, phone, status, created_at
    FROM users
    WHERE user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/*Update Profile*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];

    // Basic validation
    if ($name === "" || $phone === "") {
        $error = "Name and phone are required.";
    } else {

        // If user enters a new password
        if ($password !== "") {

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $update = $conn->prepare("
                UPDATE users
                SET name = ?, phone = ?, password = ?
                WHERE user_id = ?
            ");
            $update->bind_param("sssi", $name, $phone, $hashed, $user_id);

        } else {
            // Update without changing password
            $update = $conn->prepare("
                UPDATE users
                SET name = ?, phone = ?
                WHERE user_id = ?
            ");
            $update->bind_param("ssi", $name, $phone, $user_id);
        }

        // Execute update
        if ($update->execute()) {
            $success = "Profile updated successfully.";
            $_SESSION['name'] = $name; // Sync navbar display name
        } else {
            $error = "Failed to update profile.";
        }
    }
}
?>

<div class="container py-5 mt-5" style="max-width:700px">

    <h3 class="fw-bold mb-4">My Profile</h3>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST">

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="<?= htmlspecialchars($user['name']) ?>"
                           required>
                </div>

                <!-- Email (readonly) -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           class="form-control"
                           value="<?= htmlspecialchars($user['email']) ?>"
                           disabled>
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="<?= htmlspecialchars($user['phone']) ?>"
                           required>
                </div>

                <!-- Optional password -->
                <div class="mb-3">
                    <label class="form-label">New Password (optional)</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Leave blank to keep current password">
                </div>

                <!-- Account status -->
                <div class="mb-3">
                    <label class="form-label">Account Status</label><br>
                    <span class="badge <?= $user['status'] === 'active' ? 'bg-success' : 'bg-danger' ?>">
                        <?= ucfirst($user['status']) ?>
                    </span>
                </div>

                <!-- Join date -->
                <div class="mb-3 text-muted">
                    Member since: <?= date('d M Y', strtotime($user['created_at'])) ?>
                </div>

                <button class="btn btn-dark px-4">
                    Save Changes
                </button>

            </form>

        </div>
    </div>

</div>

<?php include "../include/footer.php"; ?>