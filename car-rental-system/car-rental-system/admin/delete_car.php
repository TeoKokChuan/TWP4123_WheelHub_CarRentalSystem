<?php
session_start();
include '../config/db.php';

/* Admin access protection */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

/* Validate car ID from URL */
if (!isset($_GET['id'])) {
    header("Location: manage_cars.php");
    exit();
}

/* Convert car ID to integer for safety */
$car_id = intval($_GET['id']);

/* Check if the car has existing bookings */
$check = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM bookings WHERE car_id = $car_id"
);

$row = mysqli_fetch_assoc($check);

/* Prevent deletion if bookings exist */
if ($row['total'] > 0) {
    header("Location: manage_cars.php?error=has_booking");
    exit();
}

/* Retrieve car image filename */
$car = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT car_image FROM cars WHERE car_id = $car_id")
);

/* Delete car image file from server */
if ($car && $car['car_image']) {
    $path = "../assets/images/" . $car['car_image'];

    if (file_exists($path)) {
        unlink($path);
    }
}

/* Delete car record from database */
mysqli_query($conn, "DELETE FROM cars WHERE car_id = $car_id");

/* Redirect back after successful deletion */
header("Location: manage_cars.php?deleted=1");
exit();
?>