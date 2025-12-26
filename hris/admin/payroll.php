<?php
session_start();
include '../config/database.php';

// hanya HR
if ($_SESSION['role'] != 'hr') {
    echo "Access denied. HR only.";
    exit;
}

// ambil data payroll
$query = mysqli_query($conn, "
    SELECT 
        e.employee_id,
        e.name,
        e.basic_salary,
        COUNT(a.attendance_id) AS total_attendance
    FROM employees e
    LEFT JOIN attendance a 
        ON e.employee_id = a.employee_id
    GROUP BY e.employee_id
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Payroll</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3 class="mb-4">Payroll</h3>

  <table class="table table-bordered table-hover bg-white">
    <thead class="table-dark">
      <tr>
        <th>Employee</th>
        <th>Base Salary</th>
        <th>Total Attendance</th>
        <th>Total Salary</th>
      </tr>
    </thead>

    <tbody>
    <?php while ($row = mysqli_fetch_assoc($query)) { 
        // SIMPLE payroll logic
        $totalSalary = $row['basic_salary'];
    ?>
      <tr>
        <td><?= $row['name'] ?></td>
        <td>Rp <?= number_format($row['basic_salary']) ?></td>
        <td><?= $row['total_attendance'] ?></td>
        <td><strong>Rp <?= number_format($totalSalary) ?></strong></td>
      </tr>
    <?php } ?>
    </tbody>
  </table>

  <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

</body>
</html>
