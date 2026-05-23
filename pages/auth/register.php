<?php
include '../../includes/db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check_sql = "SELECT id FROM users WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo "<script>alert('Email already registered! Try logging in.');</script>";
    } else {
        // Insert new user
        $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $password);
        
        if ($stmt->execute()) {
            echo "<script>alert('Registration Successful! Redirecting to Login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Error registering user! Try again.');</script>";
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
    <title>Register</title>
    <link rel="stylesheet" href="../../assets/css/auth.css">
</head>
<body>
    <div class="wrapper">
        <h2>Register</h2>
        <form method="post">
            <div class="input-field">
                <input type="text" name="name" required>
                <label>Full Name</label>
            </div>
            <div class="input-field">
                <input type="Mobile" name="Mobile" required>
                <label>Mobile Number</label>
            </div>
            <div class="input-field">
                <input type="Age" name="Age" required>
                <label>Age</label>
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
            <p class="register">Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
</body>
</html>
