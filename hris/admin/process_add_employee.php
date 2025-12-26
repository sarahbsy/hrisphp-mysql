<?php
include '../config/database.php';

if (isset($_POST['submit'])) {
  $employee_code = $_POST['employee_code'];
  $name = $_POST['name'];
  $department = $_POST['department'];
  $position = $_POST['position'];
  $basic_salary = $_POST['basic_salary'];
  $status = $_POST['status'];

  $query = "INSERT INTO employees 
    (employee_code, name, department, position, basic_salary, status)
    VALUES 
    ('$employee_code', '$name', '$department', '$position', '$basic_salary', '$status')";

  mysqli_query($conn, $query);

  header("Location: employee.php");
}
?>
