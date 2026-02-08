<?php

/* Start session */
session_start();

/* Include database connection */
include '../config/db.php';

/* Restrict access to admin users */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

/* Validate booking ID from URL */
if (!isset($_GET['id'])) {
    header("Location: manage_booking.php");
    exit();
}

/* Get booking ID */
$booking_id = intval($_GET['id']);

/* Retrieve booking details with user and car information */
$sql = "
    SELECT 
        b.*, 
        u.name AS username,
        u.email,
        u.phone,
        c.car_brand,
        c.car_name,
        c.price_per_day,
        c.status AS car_status
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN cars c ON b.car_id = c.car_id
    WHERE b.booking_id = $booking_id
";

$result = $conn->query($sql);

/* Handle invalid booking record */
if (!$result || $result->num_rows === 0) {
    die("Booking not found");
}

/* Fetch booking data */
$booking = $result->fetch_assoc();

/* Set system timezone */
date_default_timezone_set('Asia/Kuala_Lumpur');

/* Determine if booking can be completed */
$now         = new DateTime();
$endDateTime = new DateTime($booking['end_date']);
$can_complete = $now >= $endDateTime;

/* Handle booking status update */
if (isset($_POST['update_status'])) {

    /* Get new booking status */
    $new_status = $_POST['booking_status'];

    /* Update booking status */
    $conn->query("
        UPDATE bookings 
        SET booking_status = '$new_status' 
        WHERE booking_id = $booking_id
    ");

    /* Set car back to available if booking ends */
    if (in_array($new_status, ['completed', 'cancelled'])) {
        $conn->query("
            UPDATE cars 
            SET status = 'available' 
            WHERE car_id = {$booking['car_id']}
        ");
    }

    /* Redirect after successful update */
    header("Location: booking_detail.php?id=$booking_id&success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <!-- Page title -->
    <title>Booking Detail</title>

    <!-- Custom project styles -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Bootstrap CSS -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    >
</head>

<body>

<!-- Page layout container -->
<div class="d-flex">

    <!-- Admin sidebar -->
    <?php include '../admin/sidebar.php'; ?>

    <!-- Main page content -->
    <div class="flex-grow-1 p-4">

        <!-- Page header -->
        <div class="mb-3">
            <h3>Booking Detail</h3>
            <p class="text-muted mb-0">
                Booking ID: #<?= $booking_id ?>
            </p>
        </div>

        <!-- Success message -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                Booking status updated successfully
            </div>
        <?php endif; ?>

        <!-- Information cards -->
        <div class="row g-4">

            <!-- Booking information -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        Booking Information
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>Start Date:</strong>
                            <?= date('d M Y, h:i A', strtotime($booking['start_date'])) ?>
                        </p>
                        <p>
                            <strong>Return Date:</strong>
                            <?= date('d M Y, h:i A', strtotime($booking['end_date'])) ?>
                        </p>
                        <p>
                            <strong>Total Price:</strong>
                            RM <?= number_format($booking['total_price'], 2) ?>
                        </p>
                        <p>
                            <strong>Status:</strong>
                            <span class="badge bg-secondary">
                                <?= ucfirst($booking['booking_status']) ?>
                            </span>
                        </p>
                        <p>
                            <strong>Created At:</strong>
                            <?= date('d M Y H:i', strtotime($booking['created_at'])) ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- User information -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        User Information
                    </div>
                    <div class="card-body">
                        <p><strong>Name:</strong> <?= htmlspecialchars($booking['username']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($booking['email']) ?></p>
                        <p><strong>Phone:</strong> <?= htmlspecialchars($booking['phone']) ?></p>
                    </div>
                </div>
            </div>

            <!-- Driver information -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        Driver Information
                    </div>
                    <div class="card-body">

                        <?php if (!empty($booking['driver_name'])): ?>

                            <p><strong>Name:</strong> <?= htmlspecialchars($booking['driver_name']) ?></p>
                            <p><strong>IC / Passport:</strong> <?= htmlspecialchars($booking['driver_ic']) ?></p>
                            <p><strong>License No:</strong> <?= htmlspecialchars($booking['driver_license_no']) ?></p>
                            <p><strong>Contact:</strong> <?= htmlspecialchars($booking['driver_contact']) ?></p>
                            <p>
                                <strong>Address:</strong><br>
                                <?= nl2br(htmlspecialchars($booking['driver_address'])) ?>
                            </p>

                        <?php else: ?>

                            <p class="text-muted mb-0">
                                Driver information not provided.<br>
                                <span class="badge bg-secondary">
                                    Same as user
                                </span>
                            </p>

                        <?php endif; ?>

                    </div>
                </div>
            </div>

            <!-- Car information -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        Car Information
                    </div>
                    <div class="card-body">

                        <p>
                            <strong>Car:</strong>
                            <?= $booking['car_brand'] . ' ' . $booking['car_name'] ?>
                        </p>

                        <p>
                            <strong>Price / Day:</strong>
                            RM <?= number_format($booking['price_per_day'], 2) ?>
                        </p>

                        <p>
                            <strong>Car Status:</strong>

                            <?php
                            $now = new DateTime();
                            $endDateTime = new DateTime($booking['end_date']);

                            if (
                                in_array($booking['booking_status'], ['pending', 'approved']) &&
                                $now < $endDateTime
                            ) {
                                echo '<span class="badge bg-danger">Unavailable</span>';
                            } else {
                                echo '<span class="badge bg-success">Available</span>';
                            }
                            ?>
                        </p>

                        <p>
                            <strong>Pickup Type:</strong>
                            <span class="badge bg-primary">
                                <?= ucfirst(str_replace('_', ' ', $booking['pickup_type'])) ?>
                            </span>
                        </p>

                        <?php if ($booking['pickup_type'] === 'delivery'): ?>
                            <p>
                                <strong>Delivery Location:</strong><br>
                                <?= nl2br(htmlspecialchars($booking['delivery_location'])) ?>
                            </p>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

            <!-- Booking status update -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning">
                        Update Booking Status
                    </div>
                    <div class="card-body">

                        <form
                            method="POST"
                            onsubmit="return confirm('Are you sure to change booking status?');"
                        >

                            <select name="booking_status" class="form-select mb-3">
                                <option
                                    value="pending"
                                    <?= $booking['booking_status'] === 'pending' ? 'selected' : '' ?>
                                >
                                    Pending
                                </option>

                                <option
                                    value="completed"
                                    <?= !$can_complete ? 'disabled' : '' ?>
                                >
                                    Completed
                                </option>

                                <option
                                    value="cancelled"
                                    <?= $booking['booking_status'] === 'cancelled' ? 'selected' : '' ?>
                                >
                                    Cancelled
                                </option>
                            </select>

                            <button
                                type="submit"
                                name="update_status"
                                class="btn btn-dark"
                            >
                                Update Status
                            </button>

                            <a
                                href="manage_booking.php"
                                class="btn btn-outline-secondary ms-2"
                            >
                                Back
                            </a>

                        </form>

                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

</body>
</html>