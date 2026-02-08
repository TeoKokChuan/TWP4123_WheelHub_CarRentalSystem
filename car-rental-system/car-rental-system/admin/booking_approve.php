<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

$id = intval($_GET['id']);

/* get car_id */
$res = $conn->query("SELECT car_id FROM bookings WHERE booking_id = $id");
$booking = $res->fetch_assoc();

/* update booking */
$conn->query("UPDATE bookings SET booking_status='approved' WHERE booking_id=$id");

/* update car */
$conn->query("UPDATE cars SET status='unavailable' WHERE car_id={$booking['car_id']}");

header("Location: manage_booking.php");
exit();
?>