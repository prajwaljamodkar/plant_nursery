<?php
session_start();
include "../../includes/db_connect.php";
include_once "../../includes/climate_helper.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch current user details
$query = mysqli_query($conn, "SELECT name, email, mobile, state, profile_image FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $state = mysqli_real_escape_string($conn, $_POST['state'] ?? '');
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($mobile) || empty($state)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Handle profile image upload
        $profile_image = $user['profile_image']; // Keep existing image by default
        
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == UPLOAD_ERR_OK) {
            $upload_dir = '../../uploads/profile_images/';
            
            // Create directory if it doesn't exist
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_name = basename($_FILES['profile_image']['name']);
            $file_tmp = $_FILES['profile_image']['tmp_name'];
            $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // Validate image file
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($file_type, $allowed_types)) {
                // Generate unique filename
                $new_filename = 'user_' . $user_id . '_' . time() . '.' . $file_type;
                $target_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($file_tmp, $target_path)) {
                    // Delete old profile image if it exists
                    if ($profile_image && file_exists($upload_dir . $profile_image)) {
                        unlink($upload_dir . $profile_image);
                    }
                    $profile_image = $new_filename;
                } else {
                    $error = "Failed to upload profile image.";
                }
            } else {
                $error = "Only JPG, JPEG, PNG & GIF files are allowed.";
            }
        }
        
        // Update user data in database if no errors
        if (empty($error)) {
            $update_query = "UPDATE users SET name='$name', email='$email', mobile='$mobile', state='$state'";
            
            // Only update profile_image if a new one was uploaded
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == UPLOAD_ERR_OK && !empty($profile_image)) {
                $update_query .= ", profile_image='$profile_image'";
            }
            
            $update_query .= " WHERE id='$user_id'";
            
            if (mysqli_query($conn, $update_query)) {
                $success = "Profile updated successfully!";
                // Refresh user data
                $query = mysqli_query($conn, "SELECT name, email, mobile, state, profile_image FROM users WHERE id='$user_id'");
                $user = mysqli_fetch_assoc($query);
            } else {
                $error = "Error updating profile: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link rel="stylesheet" href="../../assets/css/update_profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="update-container">
        <div class="update-header">
            <h2>
                <i class="fas fa-user-edit"></i> Update Profile
            </h2>
        </div>
        
        <a href="profile.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Profile
        </a>
        
        <?php if (!empty($error)): ?>
            <div class="notification error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="notification success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <div class="profile-image-container">
            <?php if (!empty($user['profile_image'])): ?>
                <img src="../../uploads/profile_images/<?php echo htmlspecialchars($user['profile_image']); ?>" 
                     alt="Profile Image" class="profile-image">
            <?php else: ?>
                <div class="default-profile">
                    <?php echo strtoupper(substr(htmlspecialchars($user['name']), 0, 1)); ?>
                </div>
            <?php endif; ?>
        </div>
        
        <form class="update-form" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo htmlspecialchars($user['name']); ?>" 
                       required placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($user['email']); ?>" 
                       required placeholder="Enter your email address">
            </div>
            
            <div class="form-group">
                <label for="mobile">Mobile Number</label>
                <input type="tel" id="mobile" name="mobile" 
                       value="<?php echo htmlspecialchars($user['mobile']); ?>" 
                       required placeholder="Enter your mobile number">
            </div>
            
            <div class="form-group">
                <label for="state">State / UT (for Climate Suggestions)</label>
                <select id="state" name="state" required>
                    <option value="" disabled>Select your state / region</option>
                    <?php
                    $states = ClimateHelper::getAllStates();
                    $currentState = $user['state'] ?? '';
                    foreach ($states as $s) {
                        $selected = (strcasecmp($s, $currentState) === 0) ? 'selected' : '';
                        echo '<option value="' . htmlspecialchars($s) . '" ' . $selected . '>' . htmlspecialchars($s) . '</option>';
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Profile Image</label>
                <div class="file-input">
                    <label class="file-input-label">
                        <i class="fas fa-camera"></i> Choose Image
                        <input type="file" id="profile_image" name="profile_image" accept="image/*">
                    </label>
                    <small>Max size: 2MB. Allowed types: JPG, PNG, GIF</small>
                </div>
            </div>
            
            <button type="submit" class="submit-btn">
                <i class="fas fa-save"></i> Update Profile
            </button>
        </form>
    </div>
</body>
</html>