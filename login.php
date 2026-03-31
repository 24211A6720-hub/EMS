<?php
error_reporting(E_ALL);
ini_set('display_error', 1);
session_start();
header("Content-Type: application/json");

require_once "db.php";

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate JSON
if (!$data) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request data"
    ]);
    exit();
}

// Get values safely
$role = trim($data['role'] ?? '');
$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

// Validate inputs
if ($role === '' || $username === '' || $password === '') {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);
    exit();
}

// ================= ADMIN LOGIN =================
if ($role === 'admin') {

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {

        $admin = $result->fetch_assoc();

        // Set session
        $_SESSION['loggedIn'] = true;
        $_SESSION['role'] = 'admin';
        $_SESSION['emp_id'] = $admin['id']; // ✅ FIXED
        $_SESSION['user'] = [
            "id" => $admin['id'],
            "username" => $admin['username'],
            "empName" => $admin['full_name']
        ];

        echo json_encode([
            "success" => true,
            "role" => "admin",
            "user" => $_SESSION['user']
        ]);

    } else {
        echo json_encode([
            "success" => false,
            "message" => "Invalid admin credentials"
        ]);
    }

    $stmt->close();
}


// ================= EMPLOYEE LOGIN =================
elseif ($role === 'employee') {

    $stmt = $conn->prepare("SELECT * FROM employees WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {

        $emp = $result->fetch_assoc();

        // Set session
        $_SESSION['loggedIn'] = true;
        $_SESSION['role'] = 'employee';
        $_SESSION['emp_id'] = $emp['emp_id']; // ✅ IMPORTANT
        $_SESSION['user'] = [
            "id" => $emp['id'],
            "empId" => $emp['emp_id'],
            "username" => $emp['username'],
            "empName" => $emp['emp_name'],
            "empGender" => $emp['emp_gender'],
            "empDept" => $emp['emp_dept'],
            "empRole" => $emp['emp_role'],
            "empSalary" => $emp['emp_salary'],
            "empEmail" => $emp['emp_email'],
            "empPhone" => $emp['emp_phone'],
            "empDate" => $emp['emp_date'],
            "empAddress" => $emp['emp_address']
        ];

        echo json_encode([
            "success" => true,
            "role" => "employee",
            "user" => $_SESSION['user']
        ]);

    } else {
        echo json_encode([
            "success" => false,
            "message" => "Invalid employee credentials"
        ]);
    }

    $stmt->close();
}


// ================= INVALID ROLE =================
else {
    echo json_encode([
        "success" => false,
        "message" => "Invalid role selected"
    ]);
}

$conn->close();
?>