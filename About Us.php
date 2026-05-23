<?php
// Start PHP session
session_start();

// Define the database connection variables
$servername = "localhost"; // Database host
$username = "root"; // Database username
$password = ""; // Database password (leave empty if no password is set)
$dbname = "nursery_db"; // Database name

// Create the database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Define variables and initialize with empty values
$name = $number = $email = $address = $message = "";
$success_message = "";

// Process form data when the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $number = $_POST['number'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $message = $_POST['message'];

    // Insert data into the database
    $sql = "INSERT INTO feedbacks (name, number, email, address, message) 
            VALUES ('$name', '$number', '$email', '$address', '$message')";

    if ($conn->query($sql) === TRUE) {
        $success_message = "Your message has been sent successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    
    $conn->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Plant Nursery</title>
    <link rel="stylesheet" href="About Us.css">

    <!-- Link to FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <script>
        // JavaScript function to display a success message
        function showSuccessMessage() {
            alert("Your message has been sent successfully!");
        }
    </script>
</head>

<!-- Navbar -->
<header class="navbar">
    <div class="top-navbar">
        <div class="follow-us">
            <a href="https://facebook.com" target="_blank" class="social-icon"><i class="fab fa-facebook-f"></i></a>
            <a href="https://instagram.com" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
            <a href="https://twitter.com" target="_blank" class="social-icon"><i class="fab fa-twitter"></i></a>
            <a href="https://linkedin.com" target="_blank" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
        </div>
        <div class="call-us">
            <i class="fas fa-phone-alt"></i> <span>+1 234 567 890</span>
        </div>
    </div>

    <div class="logo-search">
        <img src="logo.jpg" alt="Flora Heaven Nursery" class="logo">
        <span class="nursery-name">Flora Heaven Nursery</span>
        <div class="search-container">
            <input type="text" class="search-bar" placeholder="Search for plants...">
            <button class="search-icon">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>

    <nav class="main-nav">
        <ul class="left-nav">
            <li><a href="main.php">Home</a></li>
            <li><a href="category.php?category_id=1">Category</a></li>
            <li><a href="deal.html">Deal</a></li>
            <li><a href="About Us.php">About Us</a></li>
        </ul>
        <ul class="right-nav">
            <li><a href="like.php"><i class="fas fa-heart"></i></a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i></a></li>
            <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>
</header>

<body>

    <!-- Hero Section -->
    <section class="hero">
        <h1>🌿 Let's Grow Together!</h1>
        <p>We’re here to help you with all your plant needs. Reach out to us anytime!</p>
    </section>

    <div class="container">
        <!-- Left Side: Google Map with an Image -->
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3726.624321765776!2d77.74634777525385!3d20.92742888069658!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd6a4ac607f1ae9%3A0x8cb97d868f17ab26!2sAmbadevi%20Rd%2C%20Amravati%2C%20Maharashtra%20444601!5e0!3m2!1sen!2sin!4v1743262606186!5m2!1sen!2sin" width="600" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>

        <!-- Right Side: Contact Form -->
        <div class="form-container">
            <h2>Feedback</h2>
            <form method="POST" id="feedbackForm" onsubmit="showSuccessMessage()">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="tel" name="number" placeholder="Your Number" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <input type="text" name="address" placeholder="Your Address" required>
                <textarea name="message" placeholder="message" required></textarea>
                <button type="submit">Submit</button>
            </form>

            <?php
            // Show success message if the form was submitted successfully
            if ($success_message != "") {
                // This will be executed after form submission
                echo "<script>showSuccessMessage();</script>";
            }
            ?>
        </div>
    </div>

    <!-- Nursery Information Section -->
    <section class="nursery-info">
        <div class="nursery-details">
            <h2>Flora Heaven Nursery</h2> <!-- Name of the nursery -->
            <p><strong>Address:</strong> Flora Heaven Nursery ,Near Amba devi temple ,Amaravti</p> <!-- Nursery Address -->
            <p><strong>Phone:</strong> +1 234 567 890</p> <!-- Nursery Phone Number -->
        </div>
    </section>

     <!-- Meet Our Team Section -->
     <section class="meet-our-team">
        <h2>Meet Our Team</h2>
        <div class="team-container">
            <!-- Team Member 1 -->
            <div class="team-box">
                <h3>Pratiksha Agham</h3>
                <p><strong>Contact No:</strong>7558427950</p>
                <p><strong>Email:</strong>pratikshaagham@gmail.com</p>
            </div>
            <!-- Team Member 2 -->
            <div class="team-box">
                <h3>Piyush Yadav</h3>
                <p><strong>Contact No:</strong>8010489830</p>
                <p><strong>Email:</strong>piyushyadav@gmail.com</p>
            </div>
        </div>
    </section>
   

</body>
</html>
