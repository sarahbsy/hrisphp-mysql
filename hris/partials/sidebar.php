<div class="sidebar">
  <h5 class="text-center py-3 border-bottom">HRIS</h5>

  <a href="dashboard.php">🏠 Dashboard</a>
  <a href="employee.php">👥 Employees</a>
  <a href="attendance.php">🕒 Attendance</a>
  <a href="leave_request.php">📄 Leave</a>

  <?php if ($_SESSION['role'] == 'hr') { ?>
    <a href="leave_approval.php">✅ Leave Approval</a>
    <a href="payroll.php">💰 Payroll</a>
  <?php } ?>

  <a href="../auth/logout.php" class="text-warning mt-3">🚪 Logout</a>
</div>
