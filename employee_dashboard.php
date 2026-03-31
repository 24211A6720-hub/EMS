<?php
session_start();
if (!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true || $_SESSION['role'] !== 'employee') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #0f172a, #1e3a8a);
      color: white;
      padding: 20px;
    }
    .container {
      max-width: 1100px;
      margin: auto;
    }
    .card {
      background: white;
      color: #222;
      border-radius: 18px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 20px;
    }
    .stat-card {
      background: white;
      color: #222;
      border-radius: 18px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    button {
      padding: 10px 18px;
      border: none;
      border-radius: 10px;
      color: white;
      font-weight: bold;
      cursor: pointer;
      margin-right: 10px;
    }
    .checkin { background: #16a34a; }
    .checkout { background: #f59e0b; }
    .logout { background: #dc2626; float: right; }
    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      margin-bottom: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      color: black;
    }
    .message {
      font-weight: bold;
      margin-top: 10px;
    }
    table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  background: white;
  color: black;
}

table, th, td {
  border: 1px solid #ccc;
}

th, td {
  padding: 10px;
  text-align: center;
}

th {
  background: #2563eb;
  color: white;
}

tbody tr {
  background: white;
  color: black;
}

tbody tr:nth-child(even) {
  background: #f3f4f6;
}
  </style>
</head>
<body>
  <div class="container">
    <button class="logout" onclick="logout()">Logout</button>
    <h1>Employee Dashboard</h1>
    <p>Welcome, <span id="empName">Employee</span> (employee)</p>

    <div class="stats">
      <div class="stat-card">
        <h2>Total Employees</h2>
        <p id="totalEmployees" style="font-size:36px; font-weight:bold; color:#2563eb;">0</p>
      </div>
    </div>

    <div class="card">
      <h2>My Profile</h2>
      <p><strong>Employee ID:</strong> <span id="empId"></span></p>
      <p><strong>Name:</strong> <span id="profileName"></span></p>
      <p><strong>Department:</strong> <span id="department"></span></p>
      <p><strong>Role:</strong> <span id="designation"></span></p>
      <p><strong>Email:</strong> <span id="email"></span></p>
      <p><strong>Phone:</strong> <span id="phone"></span></p>
      <p><strong>Join Date:</strong> <span id="joinDate"></span></p>
      <p><strong>Address:</strong> <span id="address"></span></p>
    </div>

    <div class="card">
      <h2>Attendance</h2>
      <button class="checkin" onclick="markAttendance('In')">Check In</button>
      <button class="checkout" onclick="markAttendance('Out')">Check Out</button>
      <p id="attendanceMsg" class="message"></p>
    </div>

    <div class="card">
      <h2>Apply Leave</h2>
      <textarea id="leaveReason" placeholder="Enter leave reason"></textarea>
      <button class="checkin" onclick="applyLeave()">Apply Leave</button>
      <p id="leaveMsg" class="message"></p>
    </div>

    <div class="card">
      <h2>My Attendance Records</h2>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Employee ID</th>
            <th>Type</th>
          </tr>
        </thead>
        <tbody id="attendanceTable"></tbody>
      </table>
    </div>

    <div class="card">
      <h2>My Leave Requests</h2>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Reason</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="leaveTable"></tbody>
      </table>
    </div>
  </div>

  <script>
    let currentEmpId = "";

    async function loadProfile() {
      const res = await fetch('api/get_profile.php');
      const data = await res.json();

      if (data.success) {
        const emp = data.employee;
        currentEmpId = emp.emp_id;

        document.getElementById('empName').innerText = emp.name;
        document.getElementById('empId').innerText = emp.emp_id;
        document.getElementById('profileName').innerText = emp.name;
        document.getElementById('department').innerText = emp.department;
        document.getElementById('designation').innerText = emp.designation;
        document.getElementById('email').innerText = emp.email;
        document.getElementById('phone').innerText = emp.phone;
        document.getElementById('joinDate').innerText = emp.join_date;
        document.getElementById('address').innerText = emp.address;
      }
    }

    async function loadStats() {
      const res = await fetch('api/stats.php');
      const data = await res.json();
      if (data.success) {
        document.getElementById('totalEmployees').innerText = data.totalEmployees;
      }
    }

    async function markAttendance(type) {
      const res = await fetch('api/mark_attendance.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          empId: currentEmpId,
          type: type
        })
      });

      const data = await res.json();
      document.getElementById('attendanceMsg').innerText = data.message;
      loadAttendance();
    }

    async function applyLeave() {
      const reason = document.getElementById('leaveReason').value.trim();

      const res = await fetch('api/apply_leave.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          empId: currentEmpId,
          reason: reason
        })
      });

      const data = await res.json();
      document.getElementById('leaveMsg').innerText = data.message;
      document.getElementById('leaveReason').value = '';
      loadLeaves();
    }

    async function loadAttendance() {
      const res = await fetch('api/get_attendance.php');
      const data = await res.json();

      let rows = '';
      if (data.success) {
        data.records.forEach(row => {
          rows += `
            <tr>
              <td>${row.id}</td>
              <td>${row.emp_id}</td>
              <td>${row.type}</td>
            </tr>
          `;
        });
      }
      document.getElementById('attendanceTable').innerHTML = rows;
    }

    async function loadLeaves() {
      const res = await fetch('api/get_leaves.php');
      const data = await res.json();

      let rows = '';
      if (data.success) {
        data.records.forEach(row => {
          rows += `
            <tr>
              <td>${row.id}</td>
              <td>${row.reason}</td>
              <td>${row.status}</td>
            </tr>
          `;
        });
      }
      document.getElementById('leaveTable').innerHTML = rows;
    }

    async function logout() {
      await fetch('api/logout.php');
      window.location.href = 'index.php';
    }

    loadProfile();
    loadStats();
    loadAttendance();
    loadLeaves();
  </script>
</body>
</html>