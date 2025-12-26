<?php
include '../auth/check_hr.php';
include '../config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "UPDATE leave_requests SET status='approved' WHERE leave_id='$id'");
}

header("Location: leave_approval.php");
exit;
?>
