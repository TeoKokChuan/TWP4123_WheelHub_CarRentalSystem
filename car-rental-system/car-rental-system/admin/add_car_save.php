<?php

/* Start session */
session_start();

/* Include database connection */
include '../config/db.php';

/* Check admin authentication */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

/* Get form data */
$category_id = $_POST['category_id'];
$car_brand   = $_POST['car_brand'];
$car_name    = $_POST['car_name'];
$price       = $_POST['price_per_day'];
$status      = $_POST['status'];

/* Image upload handling */
$image_name = $_FILES['car_image']['name'];
$tmp_name   = $_FILES['car_image']['tmp_name'];

/* Generate unique image name */
$ext      = pathinfo($image_name, PATHINFO_EXTENSION);
$new_name = uniqid() . '.' . $ext;

/* Upload image to assets folder */
$upload_path = "../assets/images/" . $new_name;
move_uploaded_file($tmp_name, $upload_path);

/* Insert new car into database */
$sql = "
    INSERT INTO cars 
        (category_id, car_name, car_brand, price_per_day, car_image, status)
    VALUES
        ('$category_id', '$car_name', '$car_brand', '$price', '$new_name', '$status')
";

/* Execute query */
if (mysqli_query($conn, $sql)) {
    header("Location: manage_cars.php?added=1");
} else {
    echo "Error: " . mysqli_error($conn);
}

