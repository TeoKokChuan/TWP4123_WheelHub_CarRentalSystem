<?php
// Start session
session_start();

// Page header
include "../include/header.php";

// Prevent direct access (must come from POST request)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<div class='container mt-5 alert alert-danger'>Invalid access.</div>";
    include "../include/footer.php";
    exit;
}
$_SESSION['payment_completed'] = true;

$data = $_POST;
?>
<div class="container py-5" style="min-height: 80vh;">

    <h3 class="fw-bold text-success mb-4">
        Payment Successful
    </h3>

    <p>
        Thank you! Your payment was successful.
    </p>

    <!-- Confirm booking and pass data to booking_save.php -->
    <form action="booking_save.php" method="POST">

        <?php foreach ($data as $key => $value): ?>
            <input type="hidden"
                   name="<?= $key ?>"
                   value="<?= htmlspecialchars($value) ?>">
        <?php endforeach; ?>

        <button class="btn btn-success btn-lg">
            Confirm Booking
        </button>

    </form>

</div>

<?php include "../include/footer.php"; ?>
