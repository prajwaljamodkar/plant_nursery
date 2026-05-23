<?php
include '../../includes/db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, password FROM admin WHERE email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {

        $stmt->bind_result($id, $db_password);
        $stmt->fetch();

        // Plain text password check
        if ($password == $db_password) {

            $_SESSION['admin'] = $id;

            echo "<script>
                    alert('Login Successful!');
                    window.location='../admin/admin_dashboard.php';
                  </script>";

        } else {

            echo "<script>alert('Incorrect password!');</script>";

        }

    } else {

        echo "<script>alert('No admin account found with this email!');</script>";

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../../assets/css/auth.css">
</head>
<body>
    <div class="wrapper">
        <h2>Admin Login</h2>
        <form method="post">
            <div class="input-field">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>
            <div class="input-field">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>
            <button type="submit">Login</button>
            <p class="register">Don't have an account? <a href="admin_register.php">Register</a></p>
            <p class="admin-login">Not an Admin? <a href="login.php">User Login</a></p>
        </form>
    </div>
</body>
</html>
