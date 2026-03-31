<?php
require_once "auth.php";
requireAdmin();
require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON"]);
    exit();
}

$empId = strtoupper(trim($data['empId'] ?? ''));
$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');
$empName = trim($data['empName'] ?? '');
$empGender = trim($data['empGender'] ?? '');
$empDept = trim($data['empDept'] ?? '');
$empRole = trim($data['empRole'] ?? '');
$empSalary = trim($data['empSalary'] ?? '');
$empEmail = trim($data['empEmail'] ?? '');
$empPhone = trim($data['empPhone'] ?? '');
$empDate = trim($data['empDate'] ?? '');
$empAddress = trim($data['empAddress'] ?? '');

if (
    $empId === '' || $username === '' || $password === '' || $empName === '' ||
    $empGender === '' || $empDept === '' || $empRole === '' || $empSalary === '' ||
    $empEmail === '' || $empPhone === '' || $empDate === '' || $empAddress === ''
) {
    echo json_encode(["success" => false, "message" => "All fields are required"]);
    exit();
}

$check = $conn->prepare("SELECT id FROM employees WHERE emp_id = ? OR username = ? OR emp_email = ?");
$check->bind_param("sss", $empId, $username, $empEmail);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Employee ID / Username / Email already exists"]);
    exit();
}

$stmt = $conn->prepare("INSERT INTO employees (emp_id, username, password, emp_name, emp_gender, emp_dept, emp_role, emp_salary, emp_email, emp_phone, emp_date, emp_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssdssss", $empId, $username, $password, $empName, $empGender, $empDept, $empRole, $empSalary, $empEmail, $empPhone, $empDate, $empAddress);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Employee added successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to add employee"]);
}
?>