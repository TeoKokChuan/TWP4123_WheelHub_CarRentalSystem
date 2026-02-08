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

$car_id = intval($_GET['id']);

/* Retrieve car data */
$car = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM cars WHERE car_id = $car_id")
);

if (!$car) {
    die("Car not found");
}

/* Retrieve all car categories */
$cat_result = mysqli_query($conn, "SELECT * FROM car_categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Car</title>

    <!-- Main stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
</head>

<body>

<div class="d-flex">

    <!-- Sidebar navigation -->
    <?php include 'sidebar.php'; ?>

    <!-- Main content area -->
    <div class="flex-grow-1 p-4">

        <!-- Page title -->
        <h3 class="mb-4">Edit Car</h3>

        <!-- Edit car form -->
        <form method="POST"
              action="edit_car_save.php"
              enctype="multipart/form-data">

            <!-- Hidden car ID -->
            <input type="hidden" name="car_id" value="<?= $car['car_id'] ?>">

            <!-- Category selection -->
            <div class="mb-3">
                <label>Category</label>
                <select name="category_id" class="form-select" required>
                    <?php while ($cat = $cat_result->fetch_assoc()): ?>
                        <option value="<?= $cat['category_id'] ?>"
                            <?= $cat['category_id'] == $car['category_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['category_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Car brand input -->
            <div class="mb-3">
                <label>Car Brand</label>
                <input type="text"
                       name="car_brand"
                       class="form-control"
                       value="<?= htmlspecialchars($car['car_brand']) ?>"
                       required>
            </div>

            <!-- Car name input -->
            <div class="mb-3">
                <label>Car Name</label>
                <input type="text"
                       name="car_name"
                       class="form-control"
                       value="<?= htmlspecialchars($car['car_name']) ?>"
                       required>
            </div>

            <!-- Price per day input -->
            <div class="mb-3">
                <label>Price Per Day (RM)</label>
                <input type="number"
                       step="0.01"
                       name="price_per_day"
                       class="form-control"
                       value="<?= $car['price_per_day'] ?>"
                       required>
            </div>

            <!-- Display current car image -->
            <div class="mb-3">
                <label>Current Image</label><br>

                <?php if ($car['car_image']): ?>
                    <img src="../assets/images/<?= $car['car_image'] ?>"
                         width="150"
                         class="mb-2">
                <?php else: ?>
                    <p class="text-muted">No image available</p>
                <?php endif; ?>
            </div>

            <!-- Upload new image -->
            <div class="mb-3">
                <label>Change Image (optional)</label>
                <input type="file"
                       name="car_image"
                       class="form-control"
                       accept="image/*">
            </div>

            <!-- Car availability status -->
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="available"
                        <?= $car['status'] == 'available' ? 'selected' : '' ?>>
                        Available
                    </option>
                    <option value="unavailable"
                        <?= $car['status'] == 'unavailable' ? 'selected' : '' ?>>
                        Unavailable
                    </option>
                </select>
            </div>

            <!-- Action buttons -->
            <button class="btn btn-dark">Update Car</button>
            <a href="manage_cars.php" class="btn btn-secondary ms-2">Back</a>

        </form>

    </div>
</div>

</body>
</html>