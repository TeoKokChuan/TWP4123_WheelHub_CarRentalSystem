<?php
session_start();

include "../config/db.php";
include "../include/header.php";

/* Ensure user is logged in */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit;
}

/* Ensure payment has been completed */
if (!isset($_SESSION['payment_completed'])) {
    echo "<div class='container mt-5 alert alert-danger'>
            Please complete payment before confirming booking.
          </div>";
    include "../include/footer.php";
    exit;
}

$user_id = $_SESSION['user_id'];

/* Allow POST requests only */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<div class='container mt-5 alert alert-danger'>Invalid request.</div>";
    include "../include/footer.php";
    exit;
}

/* Retrieve and sanitize booking data */
$car_id = mysqli_real_escape_string($conn, $_POST['car_id'] ?? '');

$start_date = mysqli_real_escape_string(
    $conn,
    $_POST['start_date'] ?? $_POST['start_datetime'] ?? ''
);

$end_date = mysqli_real_escape_string(
    $conn,
    $_POST['end_date'] ?? $_POST['end_datetime'] ?? ''
);

$payment_method = mysqli_real_escape_string(
    $conn,
    $_POST['payment_method'] ?? 'online'
);

$total_price       = mysqli_real_escape_string($conn, $_POST['total_price'] ?? '');
$pickup_type       = mysqli_real_escape_string($conn, $_POST['pickup_type'] ?? '');
$delivery_location = mysqli_real_escape_string($conn, $_POST['delivery_location'] ?? '');

$driver_name    = mysqli_real_escape_string($conn, $_POST['driver_name'] ?? '');
$driver_ic      = mysqli_real_escape_string($conn, $_POST['driver_ic'] ?? '');
$license_no     = mysqli_real_escape_string($conn, $_POST['license_no'] ?? '');
$contact_no     = mysqli_real_escape_string($conn, $_POST['contact_no'] ?? '');
$driver_address = mysqli_real_escape_string($conn, $_POST['driver_address'] ?? '');

/* Validate required booking fields */
if (
    empty($car_id) ||
    empty($start_date) ||
    empty($end_date) ||
    empty($driver_name) ||
    empty($driver_ic) ||
    empty($license_no) ||
    empty($contact_no) ||
    empty($driver_address) ||
    empty($pickup_type)
) {
    echo "<div class='container mt-5 alert alert-danger'>
            Incomplete booking data.
          </div>";
    include "../include/footer.php";
    exit;
}

/* Require delivery location when pickup type is delivery */
if ($pickup_type === 'delivery' && empty($delivery_location)) {
    echo "<div class='container mt-5 alert alert-danger'>
            Delivery location is required.
          </div>";
    include "../include/footer.php";
    exit;
}

/* Check if car exists */
$car_check = mysqli_query(
    $conn,
    "SELECT car_id FROM cars WHERE car_id = '$car_id'"
);

if (mysqli_num_rows($car_check) === 0) {
    echo "<div class='container mt-5 alert alert-danger'>Car not found.</div>";
    include "../include/footer.php";
    exit;
}

/* Check for overlapping bookings */
$check_overlap = "
    SELECT 1
    FROM bookings
    WHERE car_id = '$car_id'
      AND booking_status IN ('pending', 'approved')
      AND ('$start_date' <= end_date AND '$end_date' >= start_date)
    LIMIT 1
";

$overlap_result = mysqli_query($conn, $check_overlap);

if (mysqli_num_rows($overlap_result) > 0) {
    echo "<div class='container mt-5 alert alert-danger'>
            This car is not available for the selected dates.
          </div>";
    include "../include/footer.php";
    exit;
}

/* Insert booking record */
$sql = "
    INSERT INTO bookings (
        user_id,
        car_id,
        start_date,
        end_date,
        total_price,
        pickup_type,
        delivery_location,
        driver_name,
        driver_ic,
        driver_license_no,
        driver_contact,
        driver_address,
        booking_status,
        payment_status,
        payment_method,
        created_at
    ) VALUES (
        '$user_id',
        '$car_id',
        '$start_date',
        '$end_date',
        '$total_price',
        '$pickup_type',
        '$delivery_location',
        '$driver_name',
        '$driver_ic',
        '$license_no',
        '$contact_no',
        '$driver_address',
        'pending',
        'paid',
        '$payment_method',
        NOW()
    )
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo "<div class='container mt-5 alert alert-danger'>
            Booking failed.<br>" . mysqli_error($conn) . "
          </div>";
    include "../include/footer.php";
    exit;
}

/* Booking success */
$booking_id = mysqli_insert_id($conn);
?>

<!-- Success message -->
<div class="container py-5" style="min-height: 80vh;">
    <div class="alert alert-success text-center">
        <h4 class="mb-3">✅ Booking Successful</h4>
        <p>Your booking has been confirmed.</p>
        <p><strong>Booking ID:</strong> #<?= $booking_id ?></p>

        <a href="Mybooking.php" class="btn btn-primary mt-3">
            View My Booking
        </a>
    </div>
</div>

<?php include "../include/footer.php"; ?>