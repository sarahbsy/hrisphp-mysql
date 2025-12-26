<?php
$conn = mysqli_connect("localhost", "root", "", "hris_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
