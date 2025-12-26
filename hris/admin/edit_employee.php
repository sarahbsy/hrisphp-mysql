<?php
include '../config/database.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(
  mysqli_query($conn, "SELECT * FROM employees WHERE employee_id=$id")
);
?>

<form method="POST">
  <input type="text" name="name" value="<?= $data['name'] ?>"><br>
  <input type="text" name="department" value="<?= $data['department'] ?>"><br>
  <input type="text" name="position" value="<?= $data['position'] ?>"><br>
  <input type="number" name="basic_salary" value="<?= $data['basic_salary'] ?>"><br>

  <button name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
  mysqli_query($conn,
    "UPDATE employees SET
     name='$_POST[name]',
     department='$_POST[department]',
     position='$_POST[position]',
     basic_salary='$_POST[basic_salary]'
     WHERE employee_id=$id"
  );
  header("Location: employee.php");
}
?>
