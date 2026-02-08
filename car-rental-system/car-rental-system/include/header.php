<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WheelHub Car Rental</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="<?= $bodyClass ?? '' ?>">

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="home.php">
            <img src="../assets/images/logo.png" height="30" class="me-2">
            <strong>WheelHub</strong>
        </a>

        <!-- Toggle Button -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar -->
        <div class="collapse navbar-collapse" id="mainNavbar">

            <!--Mobile Menu -->
            <ul class="navbar-nav d-lg-none">

                <!-- Not Logged In → Login -->
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="login.php">
                            <i class="fas fa-user me-1"></i> Login
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Logged In → User Info -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">
                            <i class="fas fa-user-circle me-1"></i>
                            <?= htmlspecialchars($_SESSION['name']) ?>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="home.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="car_list.php">Car List</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="mybooking.php">My Booking</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about_us.php">About Us</a>
                </li>

                <!-- Logged In → Logout -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a
                            class="nav-link text-danger"
                            href="#"
                            onclick="confirmLogout(event)"
                        >
                            Logout
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <!--Desktop Menu-->
            <ul class="navbar-nav mx-auto d-none d-lg-flex">
                <li class="nav-item">
                    <a class="nav-link" href="home.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="car_list.php">Car List</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="mybooking.php">My Booking</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about_us.php">About Us</a>
                </li>
            </ul>

            <!--Desktop Right Section-->
            <ul class="navbar-nav ms-auto d-none d-lg-flex">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a
                            class="nav-link dropdown-toggle text-white"
                            href="#"
                            id="navbarDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                        >
                            <i class="fas fa-user-circle me-1"></i>
                            <?= htmlspecialchars($_SESSION['name']) ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="profile.php">
                                    My Profile
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a
                                    class="dropdown-item text-danger"
                                    href="#"
                                    onclick="confirmLogout(event)"
                                >
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="login.php">
                            <i class="fas fa-user fs-5"></i>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

        </div>
    </div>
</nav>

<!-- Logout Confirmation -->
<script>
function confirmLogout(e) {
    e.preventDefault();

    if (confirm("Are you sure you want to logout?")) {
        window.location.href = "logout.php";
    }
}
</script>

</body>
</html>
