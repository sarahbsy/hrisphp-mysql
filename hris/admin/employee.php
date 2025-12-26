<?php
session_start();
include '../config/database.php';

// proteksi login
if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit;
}

$role = $_SESSION['role'];
$employee_id = $_SESSION['employee_id'] ?? null;

// QUERY BERDASARKAN ROLE
if ($role == 'hr') {
    // HR lihat semua
    $query = mysqli_query($conn, "SELECT * FROM employees");
} else {
    // Employee hanya lihat dirinya sendiri
    $query = mysqli_query(
        $conn,
        "SELECT * FROM employees WHERE employee_id = '$employee_id'"
    );
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Employee Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3 class="mb-4">Employee Data</h3>

  <table class="table table-bordered bg-white">
    <thead class="table-dark">
      <tr>
        <th>Name</th>
        <th>Position</th>
        <th>Basic Salary</th>

        <?php if ($role == 'hr') { ?>
          <th>Action</th>
        <?php } ?>
      </tr>
    </thead>

    <tbody>
    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
      <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['position'] ?></td>
        <td>Rp <?= number_format($row['basic_salary']) ?></td>

        <?php if ($role == 'hr') { ?>
        <td>
          <a href="edit_employee.php?id=<?= $row['employee_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="delete_employee.php?id=<?= $row['employee_id'] ?>" class="btn btn-sm btn-danger">Delete</a>
        </td>
        <?php } ?>
      </tr>
    <?php } ?>
    </tbody>
  </table>

  <a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
