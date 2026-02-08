<?php
session_start();
include '../config/db.php';

/* Admin access protection */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

/* Handle add category form submission */
if (isset($_POST['add_category'])) {

    $category_name = trim($_POST['category_name']);

    if ($category_name !== "") {
        $stmt = $conn->prepare(
            "INSERT INTO car_categories (category_name) VALUES (?)"
        );
        $stmt->bind_param("s", $category_name);
        $stmt->execute();
    }

    header("Location: manage_category.php");
    exit();
}

/* Handle delete category request */
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare(
        "DELETE FROM car_categories WHERE category_id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_category.php");
    exit();
}

/* Fetch all categories from database */
$result = $conn->query(
    "SELECT * FROM car_categories ORDER BY category_id ASC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Category</title>

    <!-- Main stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
</head>

<body>

<div class="d-flex">

    <!-- Sidebar -->
    <?php include '../admin/sidebar.php'; ?>

    <!-- Main content area -->
    <div class="flex-grow-1 p-4">

        <!-- Page title -->
        <h3 class="mb-3">Manage Category</h3>
        <p class="text-muted">Add, edit or delete car categories</p>

        <!-- Add category form -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="POST" class="d-flex gap-2">

                    <input type="text"
                           name="category_name"
                           class="form-control"
                           placeholder="Enter category name"
                           required>

                    <button type="submit"
                            name="add_category"
                            class="btn btn-dark">
                        Add
                    </button>

                </form>
            </div>
        </div>

        <!-- Category list table -->
        <div class="card shadow-sm">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="10%">#</th>
                            <th>Category Name</th>
                            <th width="20%">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['category_id'] ?></td>

                                <td>
                                    <?= htmlspecialchars($row['category_name']) ?>
                                </td>

                                <td>
                                    <a href="manage_category.php?delete=<?= $row['category_id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Delete this category?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3"
                                class="text-center text-muted">
                                No category found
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