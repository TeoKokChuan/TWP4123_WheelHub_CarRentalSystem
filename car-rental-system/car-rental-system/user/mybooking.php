<?php
// Start session
session_start();

// Database connection
include "../config/db.php";

// Page header
include "../include/header.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get current user ID
$user_id = $_SESSION['user_id'];

// Fetch booking records for the logged-in user
$sql = "
    SELECT 
        b.booking_id,
        b.start_date,
        b.end_date,
        b.total_price,
        b.booking_status,
        b.payment_status,
        b.created_at,
        c.car_brand,
        c.car_name,
        c.car_image
    FROM bookings b
    LEFT JOIN cars c ON b.car_id = c.car_id
    WHERE b.user_id = '$user_id'
    ORDER BY b.created_at DESC
";

$result = mysqli_query($conn, $sql);
?>

<div class="main-content">
<div class="container py-5 mt-5">

    <h3 class="fw-bold mb-4">My Bookings</h3>

    <?php if (mysqli_num_rows($result) === 0): ?>
        <!-- No booking record -->
        <div class="alert alert-info">
            You have no bookings yet.
        </div>
    <?php else: ?>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>

            <div class="card shadow-sm mb-4">
                <div class="row g-0">

                    <!-- Car image -->
                    <div class="col-md-4 text-center">
                        <img src="../assets/images/<?= htmlspecialchars($row['car_image'] ?? 'no-image.png') ?>"
                             class="img-fluid p-3 booking-car-img"
                             alt="Car">
                    </div>

                    <!-- Booking information -->
                    <div class="col-md-8">
                        <div class="card-body">

                            <!-- Car name -->
                            <h5 class="fw-bold">
                                <?= htmlspecialchars($row['car_brand']) ?>
                                <?= htmlspecialchars($row['car_name']) ?>
                            </h5>

                            <!-- Rental period -->
                            <p class="mb-1">
                                <strong>Rental Period:</strong><br>
                                <?= date('d M Y, h:i A', strtotime($row['start_date'])) ?>
                                –
                                <?= date('d M Y, h:i A', strtotime($row['end_date'])) ?>
                            </p>

                            <!-- Total price -->
                            <p class="mb-1">
                                <strong>Total:</strong>
                                RM <?= number_format($row['total_price'], 2) ?>
                            </p>

                            <!-- Booking status -->
                            <p class="mb-1">
                                <strong>Booking Status:</strong>
                            </p>

                            <p class="mb-1">
                                <?php if ($row['booking_status'] === 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php elseif ($row['booking_status'] === 'cancelled'): ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">
                                        <?= ucfirst($row['booking_status']) ?>
                                    </span>
                                <?php endif; ?>
                            </p>

                            <!-- Payment status -->
                            <p class="mb-1">
                                <strong>Payment Status:</strong>
                                <span class="badge 
                                    <?= $row['payment_status'] === 'paid' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= ucfirst($row['payment_status']) ?>
                                </span>
                            </p>

                            <!-- Booking ID -->
                            <small class="text-muted">
                                Booking ID: #<?= $row['booking_id'] ?>
                            </small>

                        </div>
                    </div>

                </div>
            </div>

        <?php endwhile; ?>

    <?php endif; ?>

</div>
</div>

<?php include "../include/footer.php"; ?>

