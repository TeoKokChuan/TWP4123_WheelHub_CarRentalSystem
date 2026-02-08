<?php

/* Start session */
session_start();

/* Include database connection */
include '../config/db.php';

/* Restrict access to admin users only */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

/* Retrieve car categories for dropdown list */
$cat_result = mysqli_query($conn, "SELECT * FROM car_categories");
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <!-- Page title -->
    <title>Add New Car</title>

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
    <?php include 'sidebar.php'; ?>

    <!-- Main page content -->
    <div class="flex-grow-1 p-4">

        <!-- Page heading -->
        <h3 class="mb-4">Add New Car</h3>

        <!-- Add car form -->
        <form
            method="POST"
            action="add_car_save.php"
            enctype="multipart/form-data"
        >

            <!-- Car category selection -->
            <div class="mb-3">
                <label>Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Select Category --</option>

                    <!-- Dynamically load categories -->
                    <?php while ($cat = $cat_result->fetch_assoc()): ?>
                        <option value="<?= $cat['category_id'] ?>">
                            <?= htmlspecialchars($cat['category_name']) ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <!-- Car brand input -->
            <div class="mb-3">
                <label>Car Brand</label>
                <input
                    type="text"
                    name="car_brand"
                    class="form-control"
                    required
                >
            </div>

            <!-- Car name input -->
            <div class="mb-3">
                <label>Car Name</label>
                <input
                    type="text"
                    name="car_name"
                    class="form-control"
                    required
                >
            </div>

            <!-- Price per day input -->
            <div class="mb-3">
                <label>Price Per Day (RM)</label>
                <input
                    type="number"
                    step="0.01"
                    name="price_per_day"
                    class="form-control"
                    required
                >
            </div>

            <!-- Car image upload -->
            <div class="mb-3">
                <label>Car Image</label>
                <input
                    type="file"
                    name="car_image"
                    class="form-control"
                    accept="image/*"
                    required
                >
            </div>

            <!-- Car availability status -->
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="available">Available</option>
                    <option value="unavailable">Unavailable</option>
                </select>
            </div>

            <!-- Form actions -->
            <button type="submit" class="btn btn-dark">
                Save Car
            </button>

            <a
                href="manage_cars.php"
                class="btn btn-secondary ms-2"
            >
                Back
            </a>

        </form>
    </div>
</div>

</body>
</html>