<?php
session_start();
require_once "../config/db.php";

// Protect route
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Role Based Access: Only Admin can delete
if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    // If not admin, redirect back
    header("Location: ../dashboard.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Get employee details to delete image
    $query = "SELECT image FROM employees WHERE id = $id";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $employee = mysqli_fetch_assoc($result);
        
        // Delete image file if exists
        if (!empty($employee['image']) && file_exists("../uploads/" . $employee['image'])) {
            unlink("../uploads/" . $employee['image']);
        }
        
        // Delete record
        $delete_query = "DELETE FROM employees WHERE id = $id";
        mysqli_query($conn, $delete_query);
    }
}

header("Location: ../dashboard.php");
exit();
?>
