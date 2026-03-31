<?php
session_start();
header('Content-Type: application/json');

include 'db.php';

// ✅ CHECK LOGIN
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
    echo json_encode([
        "success" => false,
        "message" => "Not logged in"
    ]);
    exit();
}

// ✅ GET DATA FROM FRONTEND
$data = json_decode(file_get_contents("php://input"), true);

$empId = $data['empId'] ?? '';
$type  = $data['type'] ?? '';
$lat   = $data['lat'] ?? '';
$lng   = $data['lng'] ?? '';

// ✅ VALIDATION
if (empty($empId) || empty($type) || empty($lat) || empty($lng)) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required data"
    ]);
    exit();
}

// ✅ OFFICE LOCATION (YOUR LOCATION)
$office_lat = 17.725566;
$office_lng = 78.254272;

// ✅ HAVERSINE FORMULA (ACCURATE DISTANCE)
function getDistance($lat1, $lon1, $lat2, $lon2) {
    $earth_radius = 6371000; // meters

    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);

    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $earth_radius * $c;
}

// ✅ CALCULATE DISTANCE
$distance = getDistance($office_lat, $office_lng, $lat, $lng);

// ✅ ALLOW ONLY WITHIN 100 METERS
if ($distance > 100) {
    echo json_encode([
        "success" => false,
        "message" => "You are not in office location"
    ]);
    exit();
}

// ✅ PREVENT MULTIPLE CHECK-IN SAME DAY
$check = $conn->prepare("SELECT * FROM attendance WHERE emp_id=? AND DATE(marked_at)=CURDATE() AND type=?");
$check->bind_param("ss", $empId, $type);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Already marked today"
    ]);
    exit();
}

// ✅ INSERT ATTENDANCE
$sql = "INSERT INTO attendance (emp_id, type) VALUES (?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => "Prepare failed: " . $conn->error
    ]);
    exit();
}

$stmt->bind_param("ss", $empId, $type);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Attendance marked successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Attendance failed: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>