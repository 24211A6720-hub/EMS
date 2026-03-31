<?php
session_start();
header("Content-Type: application/json");

function requireLogin() {
    if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
        echo json_encode([
            "success" => false,
            "message" => "Unauthorized access"
        ]);
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo json_encode([
            "success" => false,
            "message" => "Admin access only"
        ]);
        exit();
    }
}

function requireEmployee() {
    requireLogin();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'employee') {
        echo json_encode([
            "success" => false,
            "message" => "Employee access only"
        ]);
        exit();
    }
}
?>
