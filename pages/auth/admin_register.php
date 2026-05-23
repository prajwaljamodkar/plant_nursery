<?php
include '../../includes/db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check_sql = "SELECT id FROM admin WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo "<script>alert('Email already registered! Try logging in.');</script>";
    } else {
        // Insert new admin
        $sql = "INSERT INTO admin (name, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $password);
        
        if ($stmt->execute()) {
            echo "<script>alert('Admin Registered Successfully! Redirecting to Login.'); window.location='admin_login.php';</script>";
        } else {
            echo "<script>alert('Error registering admin! Try again.');</script>";
        }
        $stmt->close();
    }
    $check_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="../../assets/css/auth.css">
</head>
<body>
    <div class="wrapper">
        <h2>Admin Registration</h2>
        <form method="post">
            <div class="input-field">
                <input type="text" name="name" required>
                <label>Full Name</label>
            </div>
            <div class="input-field">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>
            <div class="input-field">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>
            <button type="submit">Register</button>
            <p class="register">Already have an admin account? <a href="admin_login.php">Login</a></p>
            <p class="admin-login">Not an Admin? <a href="register.php">User Registration</a></p>
        </form>
    </div>
</body>
</html>
