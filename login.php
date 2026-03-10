<?php
// Include configuration and functions
require_once 'includes/config.php';
require_once 'includes/functions.php';

// If user is already logged in, redirect to home
if(is_logged_in()) {
    redirect('index.php');
}

$error = '';

// Process login form
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];
    
    if(empty($username) || empty($password)) {
        $error = "Please enter username and password!";
    }
    else {
        // Hash password with MD5
        $hashed_password = md5($password);
        
        // Check credentials in database
        $query = "SELECT * FROM users WHERE username = '$username' AND password = '$hashed_password'";
        $result = mysqli_query($conn, $query);
        
        if(mysqli_num_rows($result) == 1) {
            // Login successful
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            
            redirect('index.php');
        }
        else {
            $error = "Invalid username or password!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - Blood Donor System</title>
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
                <li><a href="register.php">Register</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="card" style="max-width: 500px; margin: 2rem auto;">
            <h2>User Login</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Login</button>
                <a href="register.php" class="btn btn-success">Create Account</a>
            </form>
            
            <p style="margin-top: 1rem; text-align: center;">
                <a href="admin/admin_login.php">Login as Admin</a>
            </p>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>