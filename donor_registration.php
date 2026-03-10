<?php
// Include configuration and functions
require_once 'includes/config.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

// Process donor registration form
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize form data
    $full_name = clean_input($_POST['full_name']);
    $age = clean_input($_POST['age']);
    $gender = clean_input($_POST['gender']);
    $blood_group = clean_input($_POST['blood_group']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $address = clean_input($_POST['address']);
    $city = clean_input($_POST['city']);
    $state = clean_input($_POST['state']);
    $availability = clean_input($_POST['availability']);
    
    // Server-side validation
    if(empty($full_name) || empty($age) || empty($gender) || empty($blood_group) || empty($phone) || empty($city)) {
        $error = "Please fill all required fields!";
    }
    elseif($age < 18 || $age > 60) {
        $error = "Age must be between 18 and 60 years!";
    }
    elseif(!is_valid_phone($phone)) {
        $error = "Please enter a valid 10-digit phone number!";
    }
    else {
        // Insert donor into database
        $insert_query = "INSERT INTO donors (full_name, age, gender, blood_group, email, phone, address, city, state, availability) 
                       VALUES ('$full_name', '$age', '$gender', '$blood_group', '$email', '$phone', '$address', '$city', '$state', '$availability')";
        
        if(mysqli_query($conn, $insert_query)) {
            $success = "Donor registered successfully! Thank you for registering.";
            // Clear form by redirecting after 2 seconds
            header("refresh:2;url=donor_registration.php");
        }
        else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Registration - Blood Donor System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
<div class="nav-inner">

<div class="logo">
<img src="image/logo1.png">
</div>

<ul class="nav-links">

<li><a href="../index.php">Home</a></li>
<li><a href="search_donors.php">Search Donors</a></li>
<li><a href="blood_request.php">Request Blood</a></li>

<?php if(is_logged_in()): ?>
<li><a href="logout.php">Logout</a></li>
<?php else: ?>
<li><a href="login.php">Login</a></li>
<?php endif; ?>
</ul>
</div>
</nav>
    

    <div class="container">
        <div class="card" style="max-width: 800px; margin: 2rem auto;">
            <h2>Register as Blood Donor</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" onsubmit="return validateDonorForm()">
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" required>
                </div>
                
                <div class="donor-info">
                    <div class="form-group">
                        <label for="age">Age *</label>
                        <input type="number" id="age" name="age" class="form-control" min="18" max="60" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" class="form-control" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="donor-info">
                    <div class="form-group">
                        <label for="blood_group">Blood Group *</label>
                        <select id="blood_group" name="blood_group" class="form-control" required>
                            <option value="">Select Blood Group</option>
                            <?php foreach(get_blood_groups() as $group): ?>
                                <option value="<?php echo $group; ?>"><?php echo $group; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="text" id="phone" name="phone" class="form-control" maxlength="10" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-group">
<label>City *</label>
<select id="city" name="city" class="form-control searchable" required>
<option value="">Select City</option>

<!-- A -->
<option>Agra</option>
<option>Ahmedabad</option>
<option>Ajmer</option>
<option>Aligarh</option>
<option>Allahabad</option>
<option>Amravati</option>
<option>Amritsar</option>
<option>Asansol</option>
<option>Aurangabad</option>

<!-- B -->
<option>Bangalore</option>
<option>Bareilly</option>
<option>Belgaum</option>
<option>Bhavnagar</option>
<option>Bhilai</option>
<option>Bhopal</option>
<option>Bhubaneswar</option>
<option>Bikaner</option>

<!-- C -->
<option>Chandigarh</option>
<option>Chennai</option>
<option>Coimbatore</option>
<option>Cuttack</option>

<!-- D -->
<option>Dehradun</option>
<option>Delhi</option>
<option>Dhanbad</option>
<option>Durgapur</option>

<!-- E -->
<option>Erode</option>

<!-- F -->
<option>Faridabad</option>

<!-- G -->
<option>Gaya</option>
<option>Ghaziabad</option>
<option>Gorakhpur</option>
<option>Guntur</option>
<option>Gurgaon</option>
<option>Guwahati</option>
<option>Gwalior</option>

<!-- H -->
<option>Hassan</option>
<option>Hubli</option>
<option>Hyderabad</option>

<!-- I -->
<option>Indore</option>

<!-- J -->
<option>Jaipur</option>
<option>Jalandhar</option>
<option>Jammu</option>
<option>Jamshedpur</option>
<option>Jodhpur</option>

<!-- K -->
<option>Kakinada</option>
<option>Kanpur</option>
<option>Kochi</option>
<option>Kolhapur</option>
<option>Kolkata</option>
<option>Kota</option>
<option>Kozhikode</option>

<!-- L -->
<option>Lucknow</option>
<option>Ludhiana</option>

<!-- M -->
<option>Madurai</option>
<option>Mangalore</option>
<option>Meerut</option>
<option>Mumbai</option>
<option>Mysore</option>

<!-- N -->
<option>Nagpur</option>
<option>Nanded</option>
<option>Nashik</option>
<option>Noida</option>

<!-- O -->
<option>Ongole</option>

<!-- P -->
<option>Panaji</option>
<option>Panipat</option>
<option>Patna</option>
<option>Pune</option>

<!-- R -->
<option>Raipur</option>
<option>Rajkot</option>
<option>Ranchi</option>

<!-- S -->
<option>Salem</option>
<option>Shimla</option>
<option>Shivamogga</option>
<option>Siliguri</option>
<option>Surat</option>

<!-- T -->
<option>Thane</option>
<option>Thiruvananthapuram</option>
<option>Tiruchirappalli</option>
<option>Tirupati</option>
<option>Tumkur</option>

<!-- U -->
<option>Udaipur</option>
<option>Udupi</option>

<!-- V -->
<option>Vadodara</option>
<option>Varanasi</option>
<option>Vijayawada</option>
<option>Visakhapatnam</option>

</select>
                    <div class="form-group">
                        <label for="state">State</label>
                        <input type="text" id="state" name="state" class="form-control" value="Karnataka">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="availability">Availability *</label>
                    <select id="availability" name="availability" class="form-control" required>
                        <option value="Available">Available</option>
                        <option value="Not Available">Not Available</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Register as Donor</button>
                <a href="index.php" class="btn btn-success">Cancel</a>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>