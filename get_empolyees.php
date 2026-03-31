<?php
require_once "auth.php";
requireAdmin();
require_once "db.php";

$result = $conn->query("SELECT emp_id, emp_name, emp_dept, emp_role, emp_email FROM employees ORDER BY id DESC");

$employees = [];

while ($row = $result->fetch_assoc()) {
    $employees[] = [
        "empId" => $row['emp_id'],
        "empName" => $row['emp_name'],
        "empDept" => $row['emp_dept'],
        "empRole" => $row['emp_role'],
        "empEmail" => $row['emp_email']
    ];
}

echo json_encode([
    "success" => true,
    "employees" => $employees
]);
?>