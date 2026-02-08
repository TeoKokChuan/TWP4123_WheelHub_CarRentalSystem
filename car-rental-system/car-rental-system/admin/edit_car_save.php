<?php
session_start();
include '../config/db.php';

/* Admin access protection */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

/* Retrieve and sanitize form data */
$car_id        = intval($_POST['car_id']);
$category_id   = $_POST['category_id'];
$car_brand     = $_POST['car_brand'];
$car_name      = $_POST['car_name'];
$price_per_day = $_POST['price_per_day'];
$status        = $_POST['status'];

/* Retrieve existing car image */
$old = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT car_image FROM cars WHERE car_id = $car_id")
);

$car_image = $old['car_image'];

/* Handle new image upload if provided */
if (!empty($_FILES['car_image']['name'])) {

    /* Generate unique image filename */
    $ext = pathinfo($_FILES['car_image']['name'], PATHINFO_EXTENSION);
    $new_name = uniqid() . '.' . $ext;

    /* Upload new image */
    move_uploaded_file(
        $_FILES['car_image']['tmp_name'],
        "../assets/images/" . $new_name
    );

    /* Delete old image file */
    if ($car_image && file_exists("../assets/images/$car_image")) {
        unlink("../assets/images/$car_image");
    }

    /* Update image filename */
    $car_image = $new_name;
}

/* Update car record in database */
mysqli_query($conn, "
    UPDATE cars SET
        category_id   = '$category_id',
        car_brand     = '$car_brand',
        car_name      = '$car_name',
        price_per_day = '$price_per_day',
        car_image     = '$car_image',
        status        = '$status'
    WHERE car_id = $car_id
");

/* Redirect after successful update */
header("Location: manage_cars.php?updated=1");
exit();
?>