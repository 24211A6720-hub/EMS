<?php
require_once "auth.php";
requireAdmin();
require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = trim($data['id'] ?? '');
$status = trim($data['status'] ?? '');

if ($id === '' || ($status !== 'Approved' && $status !== 'Rejected')) {
    echo json_encode(["success" => false, "message" => "Invalid data"]);
    exit();
}

$stmt = $conn->prepare("UPDATE leaves SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(["success" => true, "message" => "Leave status updated"]);
    } else {
        echo json_encode(["success" => false, "message" => "Leave not found"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Update failed"]);
}
?>