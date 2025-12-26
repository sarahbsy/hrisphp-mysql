<?php
include '../config/database.php';
$employee_id = 1; // nanti dari session
?>

<h2>Attendance</h2>

<form method="POST">
  <button name="checkin">Check In</button>
  <button name="checkout">Check Out</button>
</form>

<?php
$date = date('Y-m-d');
$time = date('H:i:s');

if (isset($_POST['checkin'])) {
  mysqli_query($conn,
    "INSERT INTO attendance (employee_id, date, check_in, status)
     VALUES ($employee_id, '$date', '$time', 'present')"
  );
}

if (isset($_POST['checkout'])) {
  mysqli_query($conn,
    "UPDATE attendance SET check_out='$time'
     WHERE employee_id=$employee_id AND date='$date'"
  );
}
?>

<hr>

<h3>Attendance History</h3>
<table border="1">
<tr><th>Date</th><th>In</th><th>Out</th><th>Status</th></tr>
<?php
$q = mysqli_query($conn,
  "SELECT * FROM attendance WHERE employee_id=$employee_id"
);
while ($a = mysqli_fetch_assoc($q)) {
  echo "<tr>
    <td>$a[date]</td>
    <td>$a[check_in]</td>
    <td>$a[check_out]</td>
    <td>$a[status]</td>
  </tr>";
}
?>
</table>
