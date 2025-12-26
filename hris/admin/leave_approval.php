<?php
include '../auth/check_hr.php';
include '../config/database.php';

$query = mysqli_query($conn, "
    SELECT l.*, e.name 
    FROM leave_requests l
    JOIN employees e ON l.employee_id = e.employee_id
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Leave Approval</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h3 class="mb-4">Leave Approval</h3>

  <table class="table table-bordered table-hover bg-white">
    <thead class="table-dark">
      <tr>
        <th>Employee</th>
        <th>Type</th>
        <th>Period</th>
        <th>Reason</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>

    <tbody>
    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
      <tr>
        <td><?= $row['name'] ?></td>
        <td><?= ucfirst($row['leave_type']) ?></td>
        <td><?= $row['start_date'] ?> - <?= $row['end_date'] ?></td>
        <td><?= $row['reason'] ?></td>
        <td>
          <span class="badge 
            <?= $row['status']=='pending' ? 'bg-warning' : 
                ($row['status']=='approved' ? 'bg-success' : 'bg-danger') ?>">
            <?= ucfirst($row['status']) ?>
          </span>
        </td>
        <td>
          <?php if ($row['status'] == 'pending') { ?>
            <a href="approve.php?id=<?= $row['leave_id'] ?>" class="btn btn-success btn-sm">Approve</a>
            <a href="reject.php?id=<?= $row['leave_id'] ?>" class="btn btn-danger btn-sm">Reject</a>
          <?php } else { ?>
            <span class="text-muted">Done</span>
          <?php } ?>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>

</body>
</html>
