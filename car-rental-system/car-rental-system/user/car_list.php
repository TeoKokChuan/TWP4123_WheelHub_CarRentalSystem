<?php
include "../config/db.php";
include "../include/header.php";

/* Retrieve booking parameters from URL (single source of truth) */
$start_datetime = $_GET['start_datetime'] ?? '';
$end_datetime   = $_GET['end_datetime'] ?? '';
$category_id    = $_GET['car_category'] ?? '';
$duration_days  = $_GET['duration_days'] ?? 1;

/* Variables for UI date & time display */
$rental_date = '';
$rental_time = '';

/* Convert datetime into date and time for form inputs */
if ($start_datetime) {
    $dt = new DateTime($start_datetime);
    $rental_date = $dt->format('Y-m-d');
    $rental_time = $dt->format('H:i');
}

/* Retrieve all car categories for filter tabs */
$cat_sql = "SELECT * FROM car_categories ORDER BY category_name";
$cat_result = mysqli_query($conn, $cat_sql);

/* Base query to fetch available cars */
$car_sql = "
    SELECT c.*, cat.category_name
    FROM cars c
    LEFT JOIN car_categories cat ON c.category_id = cat.category_id
    WHERE c.status = 'available'
";

/* Apply category filter if selected */
if ($category_id) {
    $category_id = mysqli_real_escape_string($conn, $category_id);
    $car_sql .= " AND c.category_id = '$category_id'";
}

/* Exclude cars that have overlapping bookings */
if ($start_datetime && $end_datetime) {
    $car_sql .= "
        AND c.car_id NOT IN (
            SELECT b.car_id
            FROM bookings b
            WHERE (
                ('$start_datetime' BETWEEN b.start_date AND b.end_date)
                OR
                ('$end_datetime' BETWEEN b.start_date AND b.end_date)
                OR
                (b.start_date BETWEEN '$start_datetime' AND '$end_datetime')
            )
        )
    ";
}

/* Execute car query */
$car_result = mysqli_query($conn, $car_sql);
?>

<div class="page-content">
<div class="container py-4">

<!-- Quick booking form -->
<form action="car_list.php" method="GET" class="booking-bar">

    <div>
        <label>Rental Date</label>
        <input
            type="date"
            id="rental_date"
            name="rental_date"
            class="form-control"
            value="<?= $rental_date ?>"
            required
        >
    </div>

    <div>
        <label>Rental Time</label>
        <input
            type="time"
            id="rental_time"
            name="rental_time"
            class="form-control"
            value="<?= $rental_time ?>"
            required
        >
    </div>

    <div>
        <label>Duration (Days)</label>
        <input
            type="number"
            id="duration_days"
            name="duration_days"
            class="form-control"
            min="1"
            max="14"
            value="<?= $duration_days ?>"
            required
        >
    </div>

    <!-- Hidden fields populated by JavaScript -->
    <input type="hidden" name="start_datetime" id="start_datetime" value="<?= $start_datetime ?>">
    <input type="hidden" name="end_datetime"   id="end_datetime"   value="<?= $end_datetime ?>">

    <div>
        <button type="submit" class="btn-search w-100">
            Choose Car
        </button>
    </div>

</form>

<!-- Rental summary (updated dynamically by JavaScript) -->
<div class="rental-summary mt-3">
    <strong>Total Days:</strong>
    <span id="total_days"><?= $duration_days ?></span>

    <div class="summary-box mt-2" id="rental_result">
        <?php if ($start_datetime && $end_datetime): ?>
            <?= date('d M, h:i A', strtotime($start_datetime)) ?>
            – <?= date('d M, h:i A', strtotime($end_datetime)) ?>
        <?php else: ?>
            Please select rental date and time
        <?php endif; ?>
    </div>
</div>

<!-- Shared booking logic -->
<script src="../assets/js/booking.js"></script>

<!-- Page title -->
<h3 class="mb-3 fw-bold mt-5">Car List</h3>

<!-- Category filter tabs -->
<div class="fleet-tabs mb-4">

    <a
        href="car_list.php?start_datetime=<?= urlencode($start_datetime) ?>&end_datetime=<?= urlencode($end_datetime) ?>&duration_days=<?= $duration_days ?>"
        class="<?= empty($category_id) ? 'active' : '' ?>"
    >
        All
    </a>

    <?php while ($cat = mysqli_fetch_assoc($cat_result)) : ?>
        <a
            class="<?= ($category_id == $cat['category_id']) ? 'active' : '' ?>"
            href="car_list.php?car_category=<?= $cat['category_id'] ?>&start_datetime=<?= urlencode($start_datetime) ?>&end_datetime=<?= urlencode($end_datetime) ?>&duration_days=<?= $duration_days ?>"
        >
            <?= htmlspecialchars($cat['category_name']) ?>
        </a>
    <?php endwhile; ?>

</div>

<!-- Car listing grid -->
<div class="car-grid">

<?php if (mysqli_num_rows($car_result) > 0): ?>
<?php while ($car = mysqli_fetch_assoc($car_result)): ?>

<div class="car-card-v2">
    <img src="../assets/images/<?= htmlspecialchars($car['car_image']) ?>" alt="">

    <h5><?= htmlspecialchars($car['car_name']) ?></h5>
    <p class="text-muted"><?= htmlspecialchars($car['car_brand']) ?></p>

    <div class="car-icons">
        <span><?= htmlspecialchars($car['category_name']) ?></span>
    </div>

    <div class="car-footer">
        <span class="price">
            RM <?= number_format($car['price_per_day'], 2) ?>/day
        </span>

        <!-- Pass booking data to car details page -->
        <form action="car_details.php" method="GET">
            <input type="hidden" name="car_id" value="<?= $car['car_id'] ?>">
            <input type="hidden" name="start_datetime" value="<?= $start_datetime ?>">
            <input type="hidden" name="end_datetime" value="<?= $end_datetime ?>">
            <input type="hidden" name="duration_days" value="<?= $duration_days ?>">

            <button class="btn btn-success">View</button>
        </form>
    </div>
</div>

<?php endwhile; ?>
<?php else: ?>
    <div class="alert alert-warning">
        No cars available for selected date and time.
    </div>
<?php endif; ?>

</div>
</div>
</div>

<?php include "../include/footer.php"; ?>
