<?php
session_start();

/* Clear all session variables */
$_SESSION = [];

/* Destroy the session */
session_destroy();

/* Redirect user to home page */
header("Location: ../user/home.php");
exit();
?>