<?php
session_start();
include "../include/header.php";

/* Ensure access only via POST from booking.php */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<div class='container mt-5 alert alert-danger'>Invalid access.</div>";
    include "../include/footer.php";
    exit;
}

/* Receive booking data from hidden inputs */
$car_id             = $_POST['car_id'] ?? '';
$start_datetime     = $_POST['start_date'] ?? $_POST['start_datetime'] ?? '';
$end_datetime       = $_POST['end_date'] ?? $_POST['end_datetime'] ?? '';
$total_price        = $_POST['total_price'] ?? 0;
$pickup_type        = $_POST['pickup_type'] ?? '';
$delivery_location  = $_POST['delivery_location'] ?? '';

/* Basic validation */
if (!$car_id || !$start_datetime || !$end_datetime) {
    echo "<div class='container mt-5 alert alert-danger'>Booking data missing.</div>";
    include "../include/footer.php";
    exit;
}

/* Calculate rental duration (minimum 1 day) */
$days = max(
    1,
    ceil((strtotime($end_datetime) - strtotime($start_datetime)) / 86400)
);
?>

<!-- Main content -->
<div class="container py-5" style="min-height: 75vh;">
    <div class="row g-4">

        <!-- Left: Payment method -->
        <div class="col-md-7">

            <h4 class="fw-bold mb-3">Payment Method</h4>

            <!-- Visa / MasterCard -->
            <div class="form-check mb-2">
                <input class="form-check-input"
                       type="radio"
                       name="payment_method"
                       id="visa"
                       checked
                       onclick="showVisa()">
                <label class="form-check-label fw-bold" for="visa">
                    Visa / MasterCard
                </label>
            </div>

            <div id="visaForm" class="border rounded p-3 mb-4">
                <div class="mb-3">
                    <label class="form-label">Card Number</label>
                    <input type="text"
                           class="form-control"
                           placeholder="4111 1111 1111 1111">
                </div>

                <div class="row">
                    <div class="col">
                        <label class="form-label">Expiry</label>
                        <input type="text"
                               class="form-control"
                               placeholder="MM / YY">
                    </div>
                    <div class="col">
                        <label class="form-label">CVV</label>
                        <input type="text"
                               class="form-control"
                               placeholder="123">
                    </div>
                </div>
            </div>

            <!-- Touch 'n Go -->
            <div class="form-check mb-2">
                <input class="form-check-input"
                       type="radio"
                       name="payment_method"
                       id="tng"
                       onclick="showTNG()">
                <label class="form-check-label fw-bold" for="tng">
                    Touch ’n Go
                </label>
            </div>

            <div id="tngBox" class="border rounded p-3 mb-4 d-none">
                <p class="fw-bold mb-2">Scan QR (Simulation)</p>
                <img src="../assets/images/tng-qr.png"
                     alt="TNG QR"
                     style="max-width:200px">
            </div>

            <!-- Payment submit -->
            <form action="payment_success.php" method="POST">

                <!-- Booking info -->
                <input type="hidden" name="car_id" value="<?= $car_id ?>">
                <input type="hidden" name="start_datetime" value="<?= $start_datetime ?>">
                <input type="hidden" name="end_datetime" value="<?= $end_datetime ?>">
                <input type="hidden" name="total_price" value="<?= $total_price ?>">
                <input type="hidden" name="pickup_type" value="<?= $pickup_type ?>">
                <input type="hidden" name="delivery_location"
                       value="<?= htmlspecialchars($delivery_location) ?>">

                <!-- Driver info -->
                <input type="hidden" name="driver_name" value="<?= $_POST['driver_name'] ?? '' ?>">
                <input type="hidden" name="driver_ic" value="<?= $_POST['driver_ic'] ?? '' ?>">
                <input type="hidden" name="license_no" value="<?= $_POST['license_no'] ?? '' ?>">
                <input type="hidden" name="contact_no" value="<?= $_POST['contact_no'] ?? '' ?>">
                <input type="hidden" name="driver_address" value="<?= $_POST['driver_address'] ?? '' ?>">

                <!-- Selected payment method -->
                <input type="hidden" name="payment_method" id="payment_method" value="visa">

                <button class="btn btn-success btn-lg w-100 mt-3">
                    Pay Now
                </button>
            </form>

        </div>

        <!-- Right: Order summary -->
        <div class="col-md-5">
            <div class="border rounded p-4">

                <h5 class="fw-bold mb-3">Your Order</h5>

                <div class="d-flex justify-content-between mb-2">
                    <span>Start</span>
                    <span><?= date('d M Y, h:i A', strtotime($start_datetime)) ?></span>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>End</span>
                    <span><?= date('d M Y, h:i A', strtotime($end_datetime)) ?></span>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Duration</span>
                    <span><?= $days ?> day(s)</span>
                </div>

                <hr>

                <div class="fw-bold d-flex justify-content-between fs-5 text-success">
                    <span>Total Amount</span>
                    <span>RM <?= number_format($total_price, 2) ?></span>
                </div>

                <small class="text-muted">
                    Secure simulated payment
                </small>

            </div>
        </div>

    </div>
</div>

<!-- Payment method toggle -->
<script>
function showVisa() {
    document.getElementById('visaForm').classList.remove('d-none');
    document.getElementById('tngBox').classList.add('d-none');
    document.getElementById('payment_method').value = 'visa';
}

function showTNG() {
    document.getElementById('visaForm').classList.add('d-none');
    document.getElementById('tngBox').classList.remove('d-none');
    document.getElementById('payment_method').value = 'tng';
}
</script>

<?php include "../include/footer.php"; ?>
