<?php
session_start();
include '../config/db.php';

/* Admin access protection */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

/* Handle booking filter */
$filter = $_GET['filter'] ?? '';
$where  = "";

if ($filter === 'today_rent') {
    $where = "WHERE DATE(b.start_date) = CURDATE()";
} elseif ($filter === 'today_return') {
    $where = "WHERE DATE(b.end_date) = CURDATE()";
}

/* Retrieve booking records */
$sql = "
    SELECT 
        b.booking_id,
        u.name AS username,
        c.car_brand,
        c.car_name,
        b.start_date,
        b.end_date,
        b.total_price,
        b.booking_status,
        b.created_at
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN cars c ON b.car_id = c.car_id
    $where
    ORDER BY b.created_at DESC
";

$result = $conn->query($sql);

/* Return Bootstrap badge class based on booking status */
function badge($status)
{
    return match ($status) {
        'pending'   => 'warning',
        'approved'  => 'info',
        'completed' => 'success',
        'cancelled' => 'danger',
        default     => 'secondary'
    };
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
</head>

<body>

<div class="d-flex">

    <!-- Sidebar navigation -->
    <?php include '../admin/sidebar.php'; ?>

    <!-- Main content area -->
    <div class="flex-grow-1 p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3>Manage Bookings</h3>
                <p class="text-muted mb-0">View and manage customer bookings</p>
            </div>
        </div>

        <!-- Booking filter form -->
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="filter" class="form-select">
                    <option value="">All Bookings</option>
                    <option value="today_rent" <?= $filter === 'today_rent' ? 'selected' : '' ?>>
                        Today Rented
                    </option>
                    <option value="today_return" <?= $filter === 'today_return' ? 'selected' : '' ?>>
                        Today Return
                    </option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark">Filter</button>
            </div>
        </form>

        <!-- Booking table -->
        <div class="card shadow-sm">
            <div class="card-body p-0">

                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Car</th>
                            <th>Start Date</th>
                            <th>Return Date</th>
                            <th>Total (RM)</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php $i = 1; ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr class="text-center">
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['username']) ?></td>
                                <td><?= htmlspecialchars($row['car_brand'] . ' ' . $row['car_name']) ?></td>
                                <td><?= date('d M Y', strtotime($row['start_date'])) ?></td>
                                <td><?= date('d M Y', strtotime($row['end_date'])) ?></td>
                                <td><?= number_format($row['total_price'], 2) ?></td>
                                <td>
                                    <span class="badge bg-<?= badge($row['booking_status']) ?>">
                                        <?= ucfirst($row['booking_status']) ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                <td>
                                    <a href="booking_detail.php?id=<?= $row['booking_id'] ?>"
                                       class="btn btn-primary btn-sm">
                                        Detail
                                    </a>

                                    <?php
                                    date_default_timezone_set('Asia/Kuala_Lumpur');
                                    $now         = new DateTime();
                                    $endDateTime = new DateTime($row['end_date']);
                                    ?>

                                    <?php if ($row['booking_status'] === 'approved' && $now >= $endDateTime): ?>
                                        <a href="booking_complete.php?id=<?= $row['booking_id'] ?>"
                                           class="btn btn-warning btn-sm"
                                           onclick="return confirm('Complete this booking?')">
                                            Complete
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No bookings found
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>

                </table>

            </div>
        </div>

    </div>
</div>

</body>
</html>