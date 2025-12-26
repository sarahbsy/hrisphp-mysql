<?php
session_start();
include '../config/database.php';

$employee_id = $_SESSION['user_id']; // asumsi user_id = employee_id
?>

<!DOCTYPE html>
<html>
<head>
  <title>Leave Request</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3>Leave Request</h3>

  <form method="POST" class="card p-4 mt-3">
    <div class="mb-3">
      <label>Leave Type</label>
      <select name="leave_type" class="form-select">
        <option value="annual">Annual</option>
        <option value="sick">Sick</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Start Date</label>
      <input type="date" name="start" class="form-control">
    </div>

    <div class="mb-3">
      <label>End Date</label>
      <input type="date" name="end" class="form-control">
    </div>

    <div class="mb-3">
      <label>Reason</label>
      <textarea name="reason" class="form-control"></textarea>
    </div>

    <button name="submit" class="btn btn-primary">Submit</button>
  </form>
</div>

</body>
</html>

<?php
if (isset($_POST['submit'])) {
    mysqli_query($conn, "
      INSERT INTO leave_requests 
      (employee_id, leave_type, start_date, end_date, reason, status)
      VALUES 
      ('$employee_id','$_POST[leave_type]','$_POST[start]','$_POST[end]','$_POST[reason]','pending')
    ");
}
?>
