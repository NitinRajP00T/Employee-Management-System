<?php
// Search Endpoint for AJAX requests (returns JSON)
// Useful for implementing live search in the frontend without reloading the page
require_once "../config/db.php";

header('Content-Type: application/json');

if (isset($_GET['q'])) {
    $q = mysqli_real_escape_string($conn, $_GET['q']);
    $query = "SELECT id, name, department, email FROM employees WHERE name LIKE '%$q%' OR department LIKE '%$q%' LIMIT 10";
    $result = mysqli_query($conn, $query);
    
    $employees = [];
    if ($result) {
        while($row = mysqli_fetch_assoc($result)) {
            $employees[] = $row;
        }
    }
    echo json_encode(["status" => "success", "data" => $employees]);
} else {
    echo json_encode(["status" => "error", "message" => "No search query provided"]);
}
?>
