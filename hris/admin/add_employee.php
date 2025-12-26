<!DOCTYPE html>
<html>
<head>
  <title>Add Employee</title>
</head>
<body>

<h2>Add Employee</h2>

<form method="POST" action="process_add_employee.php">
  <input type="text" name="employee_code" placeholder="Employee Code" required><br><br>
  <input type="text" name="name" placeholder="Employee Name" required><br><br>
  <input type="text" name="department" placeholder="Department" required><br><br>
  <input type="text" name="position" placeholder="Position" required><br><br>
  <input type="number" name="basic_salary" placeholder="Basic Salary" required><br><br>

  <select name="status">
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
  </select><br><br>

  <button type="submit" name="submit">Save</button>
</form>

</body>
</html>
