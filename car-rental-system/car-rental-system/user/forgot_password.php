<?php
session_start();
include '../config/db.php';

/* Variables for feedback messages */
$success = "";
$error   = "";

/* Handle form submission */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* Retrieve and trim email input */
    $email = trim($_POST["email"]);

    /* Validate email input */
    if ($email === "") {
        $error = "Please enter your email address.";
    } else {

        /* Check if email exists in the database */
        $stmt = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $success = "If this email exists, a reset link has been sent.";
        } else {
            $error = "Email address not found.";
        }
    }
}

/* Apply background style for authentication pages */
$bodyClass = "login-bg";
include '../include/header.php';
?>

<div class="container d-flex justify-content-center align-items-center"
     style="min-height: calc(100vh - 60px);">

    <div class="login-card">

        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">Forgot Password</h3>
            <small class="text-muted">
                Enter your email to reset your password
            </small>
        </div>

        <!-- Display error message -->
        <?php if ($error): ?>
            <div class="alert alert-danger text-center py-2">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Display success message -->
        <?php if ($success): ?>
            <div class="alert alert-success text-center py-2">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <!-- Forgot password form -->
        <form method="POST">

            <div class="mb-4">
                <label class="form-label">Email Address</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    required
                >
            </div>

            <button
                type="submit"
                class="btn w-100 py-2 fw-bold"
                style="background-color:#0b132b;color:#fff;"
            >
                SEND RESET LINK
            </button>

        </form>

        <div class="text-center mt-3">
            <a href="login.php">← Back to Login</a>
        </div>

    </div>
</div>

<?php include '../include/footer.php'; ?>