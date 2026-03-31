<?php
require_once "auth.php";
requireLogin();
require_once "db.php";

if ($_SESSION['role'] === 'employee') {
    $empId = $_SESSION['user']['empId'];
    $stmt = $conn->prepare("SELECT * FROM leaves WHERE emp_id = ? ORDER BY id DESC");
    $stmt->bind_param("s", $empId);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM leaves ORDER BY id DESC");
}

$leaves = [];

while ($row = $result->fetch_assoc()) {
    $leaves[] = [
        "id" => $row['id'],
        "empId" => $row['emp_id'],
        "empName" => $row['emp_name'],
        "fromDate" => $row['from_date'],
        "toDate" => $row['to_date'],
        "reason" => $row['reason'],
        "status" => $row['status']
    ];
}

echo json_encode([
    "success" => true,
    "leaves" => $leaves
]);
?>