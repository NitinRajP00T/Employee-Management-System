<?php
session_start();
include("config/db.php");

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
} else {
    // Otherwise, redirect to login page
    header("Location: auth/login.php");
    exit();
}
?>
