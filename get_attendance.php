<?php
session_start();
header('Content-Type: application/json');

include 'db.php';

if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
    echo json_encode([
        "success" => false,
        "message" => "Not logged in"
    ]);
    exit();
}

$role = $_SESSION['role'];
$empId = $_SESSION['emp_id'] ?? '';

if ($role === 'employee') {
    $sql = "SELECT * FROM attendance WHERE emp_id = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "message" => "Prepare failed: " . $conn->error
        ]);
        exit();
    }

    $stmt->bind_param("s", $empId);
    $stmt->execute();
    $result = $stmt->get_result();

} else {
    $sql = "SELECT * FROM attendance ORDER BY id DESC";
    $result = $conn->query($sql);

    if (!$result) {
        echo json_encode([
            "success" => false,
            "message" => "Query failed: " . $conn->error
        ]);
        exit();
    }
}

$records = [];

while ($row = $result->fetch_assoc()) {
    $records[] = [
        "type" => $row['type'],
        "time" => $row['time']
    ];
}

echo json_encode([
    "success" => true,
    "attendance" => $records
]);

$conn->close();
?>