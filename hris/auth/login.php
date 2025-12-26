<?php
session_start();
require_once "../config/database.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($query) == 1) {
        $user = mysqli_fetch_assoc($query);
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: ../{$user['role']}/dashboard.php");
            exit;
        }
    }
    $error = "Email atau password salah";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login HRIS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center" style="height:100vh">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h4 class="text-center mb-3">HRIS Login</h4>

                    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

                    <form method="POST">
                        <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
                        <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
                        <button class="btn btn-primary w-100" name="login">Login</button>
                    </form>
                </div>
            </div>
            <p class="text-center mt-3 text-muted">HRIS System © 2025</p>
        </div>
    </div>
</div>

</body>
</html>
