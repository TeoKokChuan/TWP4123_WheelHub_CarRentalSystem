<?php
session_start();
include '../include/header.php';
?>

<div class="container my-5">

    <!-- Page Title -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">About Us</h2>
        <p class="text-muted">
            Meet the students behind the Wheel Rentals system.
        </p>
    </div>

    <!-- Project Introduction -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6 mb-3">
            <img src="../assets/images/home.jpg"
                 class="img-fluid rounded shadow"
                 alt="Car Rental">
        </div>

        <div class="col-md-6">
            <p class="fs-5">
                <strong>Wheel Rentals</strong> is a car rental management system
                developed as part of an academic project.
                The system allows users to browse cars, make bookings,
                and enables administrators to manage cars, categories,
                bookings, and users efficiently.
            </p>
        </div>
    </div>

    <!-- Team Section -->
    <h3 class="text-center fw-bold mb-4">Our Team</h3>

    <div class="row text-center">

        <!-- Team Member 1 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <img src="../assets/images/student1.jpeg"
                     class="card-img-top"
                     alt="Teo Kok Chuan">
                <div class="card-body">
                    <h3 class="fw-bold">TEO KOK CHUAN</h3>
                    <p class="mb-0">Student ID: 243DT245KP</p>
                </div>
            </div>
        </div>

        <!-- Team Member 2 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <img src="../assets/images/student2.jpeg"
                     class="card-img-top"
                     alt="Jason Goh">
                <div class="card-body">
                    <h3 class="fw-bold">JASON GOH ZONG SHENG</h3>
                    <p class="mb-0">Student ID: 243DT2463J</p>
                </div>
            </div>
        </div>

        <!-- Team Member 3 -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <img src="../assets/images/student3.jpeg"
                     class="card-img-top"
                     alt="Lim Ee Xuan">
                <div class="card-body">
                    <h3 class="fw-bold">LIM EE XUAN</h3>
                    <p class="mb-0">Student ID: 243DT243D4</p>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include '../include/footer.php'; ?>
