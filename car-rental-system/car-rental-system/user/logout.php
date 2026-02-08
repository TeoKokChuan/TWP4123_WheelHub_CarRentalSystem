<?php
// Start session
session_start();

// Clear all session variables
$_SESSION = [];

// Destroy the session completely
session_destroy();

// Redirect user back to home page
header("Location: home.php");
exit();
?>