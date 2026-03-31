<?php
require_once "auth.php";
requireAdmin();
require_once "db.php";

$empId = trim($_GET['empId'] ?? '');

if ($empId === '') {
    echo json_encode(["success" => false, "message" => "Employee ID missing"]);
    exit();
}

$stmt = $conn->prepare("DELETE FROM employees WHERE emp_id = ?");
$stmt->bind_param("s", $empId);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(["success" => true, "message" => "Employee deleted successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Employee not found"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Delete failed"]);
}
?>