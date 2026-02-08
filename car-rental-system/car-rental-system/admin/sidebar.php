<?php
// Get current file name to highlight active menu
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar p-3">

    <!-- Sidebar title -->
    <h5 class="text-center mb-4">Admin Panel</h5>

    <!-- Dashboard link -->
    <a href="dashboard.php"
       class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
        Dashboard
    </a>

    <!-- Manage cars page -->
    <a href="manage_cars.php"
       class="<?= $currentPage == 'manage_cars.php' ? 'active' : '' ?>">
        Manage Cars
    </a>

    <!-- Manage categories page -->
    <a href="manage_category.php"
       class="<?= $currentPage == 'manage_category.php' ? 'active' : '' ?>">
        Manage Categories
    </a>

    <!-- Manage bookings page -->
    <a href="manage_booking.php"
       class="<?= $currentPage == 'manage_booking.php' ? 'active' : '' ?>">
        Manage Bookings
    </a>

    <!-- Manage users page -->
    <a href="manage_users.php"
       class="<?= $currentPage == 'manage_users.php' ? 'active' : '' ?>">
        Manage Users
    </a>

    <!-- Admin profile page -->
    <a href="profile.php"
       class="<?= $currentPage == 'profile.php' ? 'active' : '' ?>">
        My Profile
    </a>

    <hr>

    <!-- Logout link -->
    <a href="logout.php"
       class="text-danger"
       onclick="confirmLogout(event)">
        Logout
    </a>

</div>

<script>
// Show confirmation before logging out
function confirmLogout(e) {
    e.preventDefault();

    if (confirm("Are you sure you want to logout?")) {
        window.location.href = e.target.href;
    }
}
</script>