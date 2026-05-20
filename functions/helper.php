<?php
// Function to sanitize user inputs
function sanitizeInput($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    if(isset($conn)) {
        $data = mysqli_real_escape_string($conn, $data);
    }
    return $data;
}

// Function to format currency
function formatCurrency($amount) {
    return "$" . number_format($amount, 2);
}

// Function to get initials from name
function getInitials($name) {
    $words = explode(" ", $name);
    $initials = "";
    foreach ($words as $w) {
        $initials .= strtoupper($w[0]);
    }
    return substr($initials, 0, 2);
}
?>
