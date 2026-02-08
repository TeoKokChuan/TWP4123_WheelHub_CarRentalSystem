<?php
session_start();

include "../config/db.php";

/* Login guard: must be placed at the top */
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit;
}

include "../include/header.php";

/* Get parameters from URL */
$car_id          = $_GET['car_id'] ?? '';
$start_datetime  = $_GET['start_datetime'] ?? '';
$end_datetime    = $_GET['end_datetime'] ?? '';
$duration_days   = $_GET['duration_days'] ?? 1;

/* Validate car ID */
if (!$car_id) {
    echo "<div class='container mt-5 alert alert-danger'>Car not found.</div>";
    include "../include/footer.php";
    exit;
}

/* Fetch car details */
$sql = "
    SELECT c.*, cat.category_name
    FROM cars c
    LEFT JOIN car_categories cat ON c.category_id = cat.category_id
    WHERE c.car_id = '$car_id'
";
$result = mysqli_query($conn, $sql);
$car    = mysqli_fetch_assoc($result);

/* Handle invalid car record */
if (!$car) {
    echo "<div class='container mt-5 alert alert-danger'>Car not found.</div>";
    include "../include/footer.php";
    exit;
}

/* Pricing setup */
$price_per_day = (float) $car['price_per_day'];
$deposit       = 500;
?>

<div class="container py-5 mt-4">

<!-- Car Information -->
<div class="card shadow-sm mb-4">
    <div class="row g-0 align-items-center">

        <!-- Car Image -->
        <div class="col-md-6 text-center">
            <img
                src="../assets/images/<?= htmlspecialchars($car['car_image']) ?>"
                class="img-fluid p-4"
                alt="<?= htmlspecialchars($car['car_name']) ?>"
            >
        </div>

        <!-- Car Details -->
        <div class="col-md-6">
            <div class="card-body">

                <h3 class="fw-bold">
                    <?= htmlspecialchars($car['car_brand']) ?>
                    <?= htmlspecialchars($car['car_name']) ?>
                </h3>

                <p class="text-muted">
                    <?= htmlspecialchars($car['category_name']) ?>
                </p>

                <hr>

                <p>🚗 <strong>Seats:</strong> <?= $car['seat'] ?? '-' ?></p>
                <p>💰 <strong>Price / Day:</strong> RM <?= number_format($price_per_day, 2) ?></p>

                <p>
                    📌 <strong>Status:</strong>
                    <span class="badge bg-success">
                        <?= ucfirst($car['status']) ?>
                    </span>
                </p>

            </div>
        </div>

    </div>
</div>

<!-- Booking Options -->
<div class="row mb-4">

    <!-- Rental Time Selection -->
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">

                <h5>Rental Time</h5>
                <hr>

                <div class="mb-3">
                    <label>Rental Date</label>
                    <input
                        type="date"
                        id="rental_date"
                        class="form-control"
                        value="<?= $start_datetime ? date('Y-m-d', strtotime($start_datetime)) : '' ?>"
                    >
                </div>

                <div class="mb-3">
                    <label>Rental Time</label>
                    <input
                        type="time"
                        id="rental_time"
                        class="form-control"
                        value="<?= $start_datetime ? date('H:i', strtotime($start_datetime)) : '' ?>"
                    >
                </div>

                <div class="mb-3">
                    <label>Duration (Days)</label>
                    <input
                        type="number"
                        id="duration_days"
                        class="form-control"
                        min="1"
                        max="14"
                        value="<?= $duration_days ?>"
                    >
                </div>

                <strong>Total Days:</strong>
                <span id="total_days"><?= $duration_days ?></span>

                <div id="rental_result" class="alert alert-info mt-3">
                    Please select rental date and time
                </div>

            </div>
        </div>
    </div>

    <!-- Pickup Method Selection -->
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">

                <h5>Pickup Method</h5>
                <hr>

                <select id="pickup_type" class="form-select mb-3">
                    <option value="self">Self Pickup (Free)</option>
                    <option value="delivery">Delivery (+ RM50)</option>
                </select>

                <div id="delivery_location_box" class="d-none">
                    <label>Delivery Location</label>
                    <textarea
                        id="delivery_location"
                        class="form-control"
                        rows="3"
                        placeholder="Enter delivery address"
                    ></textarea>
                </div>

            </div>
        </div>
    </div>

</div>

<!-- Total Calculation -->
<div class="card shadow-lg">
    <div class="card-body">

        <h4 class="text-center mb-4">Total Amount</h4>

        <div class="row mb-2">
            <div class="col-6">
                Rental Fee (<span id="fee_days"><?= $duration_days ?></span> day)
            </div>
            <div class="col-6 text-end">
                RM <span id="rental_fee">0.00</span>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-6">Deposit</div>
            <div class="col-6 text-end">RM 500.00</div>
        </div>

        <div class="row mb-2">
            <div class="col-6">Delivery Fee</div>
            <div class="col-6 text-end">
                RM <span id="delivery_fee">0.00</span>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-6 fw-bold">Grand Total</div>
            <div class="col-6 text-end fw-bold fs-4 text-success">
                RM <span id="grand_total">0.00</span>
            </div>
        </div>

        <!-- Booking Submission Form -->
        <form action="booking.php" method="POST" class="text-center" id="confirmBookingForm">

            <input type="hidden" name="car_id" value="<?= $car_id ?>">
            <input type="hidden" name="start_datetime" id="start_datetime">
            <input type="hidden" name="end_datetime" id="end_datetime">
            <input type="hidden" name="total_price" id="total_input">
            <input type="hidden" name="pickup_type" id="pickup_hidden">
            <input type="hidden" name="delivery_location" id="delivery_location_hidden">

            <button class="btn btn-success btn-lg px-5">
                Confirm Booking
            </button>

        </form>

    </div>
</div>

</div>

<!-- JavaScript Variables -->
<script>
const PRICE_PER_DAY = <?= $price_per_day ?>;
const DEPOSIT = 500;
</script>

<!-- Booking Logic -->
<script src="../assets/js/booking.js"></script>

<script>
document.getElementById('confirmBookingForm').addEventListener('submit', function (e) {

    const startDatetime = document.getElementById('start_datetime').value;
    const endDatetime   = document.getElementById('end_datetime').value;

    if (!startDatetime || !endDatetime) {
        e.preventDefault(); 
        alert('Please select rental date and time before confirming booking.');
        return false;
    }
});
</script>

<?php include "../include/footer.php"; ?>
