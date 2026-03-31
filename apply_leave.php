<?php
require_once "auth.php";
requireEmployee();
require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$empId = trim($data['empId'] ?? '');
$empName = trim($data['empName'] ?? '');
$fromDate = trim($data['fromDate'] ?? '');
$toDate = trim($data['toDate'] ?? '');
$reason = trim($data['reason'] ?? '');

if ($empId === '' || $empName === '' || $fromDate === '' || $toDate === '' || $reason === '') {
    echo json_encode(["success" => false, "message" => "All fields are required"]);
    exit();
}

$stmt = $conn->prepare("INSERT INTO leaves (emp_id, emp_name, from_date, to_date, reason, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
$stmt->bind_param("sssss", $empId, $empName, $fromDate, $toDate, $reason);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Leave applied successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $stmt->error
    ]);
}
?>