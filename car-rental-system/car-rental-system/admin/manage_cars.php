<?php
session_start();
include '../config/db.php';

/* Admin access protection */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

/* Retrieve car records */
$result = $conn->query("SELECT * FROM cars ORDER BY car_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Cars</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
</head>

<body>

<div class="d-flex">

    <!-- Sidebar navigation -->
    <?php include '../admin/sidebar.php'; ?>

    <!-- Main content area -->
    <div class="flex-grow-1 p-4">

        <?php if (isset($_GET['error']) && $_GET['error'] === 'has_booking'): ?>
            <div class="alert alert-danger">
                This car cannot be deleted because it has booking records.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success">
                Car deleted successfully.
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3>Manage Cars</h3>
                <p class="text-muted mb-0">Add, edit, and delete cars</p>
            </div>

            <a href="add_car.php" class="btn btn-dark">
                + Add New Car
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">

                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Car Name</th>
                            <th>Car Brand</th>
                            <th>Price / Day</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php $i = 1; ?>
                        <?php while ($car = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $i++ ?></td>

                                <td>
                                    <?php if ($car['car_image']): ?>
                                        <img src="../assets/images/<?= $car['car_image'] ?>" width="80">
                                    <?php else: ?>
                                        No image
                                    <?php endif; ?>
                                </td>

                                <td><?= htmlspecialchars($car['car_name']) ?></td>
                                <td><?= htmlspecialchars($car['car_brand']) ?></td>
                                <td>RM <?= number_format($car['price_per_day'], 2) ?></td>

                                <td>
                                    <?php if ($car['status'] === 'available'): ?>
                                        <span class="badge bg-success">Available</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Unavailable</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <a href="edit_car.php?id=<?= $car['car_id'] ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    <a href="delete_car.php?id=<?= $car['car_id'] ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Delete this car?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No cars found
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