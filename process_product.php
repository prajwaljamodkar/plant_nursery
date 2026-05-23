<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db_connect.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $name = $conn->real_escape_string(trim($_POST['name']));
    $category_id = (int)$_POST['category_id'];
    $price = (float)$_POST['price'];
    $description = $conn->real_escape_string(trim($_POST['description']));
    
    // Handle file upload
    $target_dir = "uploads/";
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $unique_name = uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $unique_name;
    
    // Validate image
    $valid_extensions = ['jpg', 'jpeg', 'png', 'webp'];
    $max_size = 2 * 1024 * 1024; // 2MB
    
    if (!in_array($imageFileType, $valid_extensions)) {
        $_SESSION['error'] = "Only JPG, JPEG, PNG & WEBP files are allowed.";
        header("Location: add_product.php");
        exit();
    }
    
    if ($_FILES["image"]["size"] > $max_size) {
        $_SESSION['error'] = "File is too large. Max size is 2MB.";
        header("Location: add_product.php");
        exit();
    }
    
    // Try to upload file
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Insert into database
        $sql = "INSERT INTO products (category_id, name, image, price, description)
                VALUES ($category_id, '$name', '$target_file', $price, '$description')";
        
        if ($conn->query($sql) === TRUE) {
            $_SESSION['success'] = "Product added successfully!";
            header("Location: add_product.php");
            exit();
        } else {
            // Delete uploaded file if DB insert fails
            unlink($target_file);
            $_SESSION['error'] = "Database error: " . $conn->error;
            header("Location: add_product.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Error uploading file.";
        header("Location: add_product.php");
        exit();
    }
} else {
    header("Location: add_product.php");
    exit();
}