<?php
// Include configuration and functions
require_once 'includes/config.php';
require_once 'includes/functions.php';

// If user is already logged in, redirect to home
if(is_logged_in()) {
    redirect('index.php');
}

$error = '';
$success = '';

// Process form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize form data
    $username = clean_input($_POST['username']);
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = clean_input($_POST['full_name']);
    $phone = clean_input($_POST['phone']);
    
    // Server-side validation
    if(empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = "All fields are required!";
    }
    elseif($password != $confirm_password) {
        $error = "Passwords do not match!";
    }
    elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    }
    elseif(!is_valid_email($email)) {
        $error = "Invalid email format!";
    }
    else {
        // Check if username already exists
        $check_query = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
        $check_result = mysqli_query($conn, $check_query);
        
        if(mysqli_num_rows($check_result) > 0) {
            $error = "Username or email already exists!";
        }
        else {
            // Hash the password using MD5 (for simplicity, use password_hash in production)
            $hashed_password = md5($password);
            
            // Insert new user into database
            $insert_query = "INSERT INTO users (username, email, password, full_name, phone) 
                           VALUES ('$username', '$email', '$hashed_password', '$full_name', '$phone')";
            
            if(mysqli_query($conn, $insert_query)) {
                $success = "Registration successful! You can now login.";
                // Redirect to login page after 2 seconds
                header("refresh:2;url=login.php");
            }
            else {
                $error = "Error: " . mysqli_error($conn);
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
    <title>User Registration - Blood Donor System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
     <nav class="navbar">
    <div class="nav-inner">

        <div class="logo">
            <img src="image/logo1.png" alt="RakthaSetu Logo">
        </div>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="card" style="max-width: 600px; margin: 2rem auto;">
            <h2>User Registration</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" onsubmit="return validateRegistration()">
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" class="form-control" maxlength="10">
                </div>
                
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Register</button>
                <a href="login.php" class="btn btn-success">Already have an account? Login</a>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>