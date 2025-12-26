<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['role'] !== 'hr') {
    echo "Access denied. HR only.";
    exit;
}
?>
