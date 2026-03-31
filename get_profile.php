<?php
require_once "auth.php";
requireLogin();

echo json_encode([
    "success" => true,
    "role" => $_SESSION['role'],
    "user" => $_SESSION['user']
]);
?>