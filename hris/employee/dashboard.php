<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'employee') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<h1>Employee Dashboard</h1>
<p>Welcome, <?php echo $_SESSION['username']; ?></p>
<a href="../auth/logout.php">Logout</a>
