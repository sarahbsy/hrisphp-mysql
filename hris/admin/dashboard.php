<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'hr') {
    header("Location: ../auth/login.php");
    exit;
}
$username = $_SESSION['username'] ?? 'HR Admin';
?>

<!DOCTYPE html>
<html>
<head>
<title>HR Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">HRIS</span>
    <span class="text-white">Welcome, <?= $username ?></span>
</nav>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 bg-light vh-100 p-3">
    <h6 class="text-muted">MENU</h6>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="employee.php">Employees</a></li>
        <li class="nav-item"><a class="nav-link" href="attendance.php">Attendance</a></li>
        <li class="nav-item"><a class="nav-link" href="leave_approval.php">Leave Approval</a></li>
        <li class="nav-item"><a class="nav-link" href="payroll.php">Payroll</a></li>
        <li class="nav-item mt-3"><a class="nav-link text-danger" href="../auth/logout.php">Logout</a></li>
    </ul>
</div>

<!-- CONTENT -->
<div class="col-md-10 p-4">
    <h3>Dashboard</h3>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Employees</h6>
                    <h3>24</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Today Attendance</h6>
                    <h3>18</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Leave Requests</h6>
                    <h3>3</h3>
                </div>
            </div>
        </div>
    </div>

</div>
</div>
</div>

</body>
</html>
