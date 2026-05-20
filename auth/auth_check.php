<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Protect route - Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: /employee-management-system/auth/login.php");
    exit();
}
?>
