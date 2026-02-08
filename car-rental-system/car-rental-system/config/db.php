<?php
/* Database server configuration */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "car_rental_system";

/* Create database connection */
$conn = mysqli_connect($host, $user, $pass, $db);

/* Check database connection */
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
