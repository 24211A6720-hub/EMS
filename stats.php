<?php
require_once "auth.php";
requireLogin();
require_once "db.php";

$empCount = $conn->query("SELECT COUNT(*) AS total FROM employees")->fetch_assoc()['total'];
$attCount = $conn->query("SELECT COUNT(*) AS total FROM attendance")->fetch_assoc()['total'];
$leaveCount = $conn->query("SELECT COUNT(*) AS total FROM leaves")->fetch_assoc()['total'];

echo json_encode([
    "success" => true,
    "totalEmployees" => (int)$empCount,
    "totalAttendance" => (int)$attCount,
    "totalLeaves" => (int)$leaveCount
]);
?>  