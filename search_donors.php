<?php
// Include configuration and functions
require_once 'includes/config.php';
require_once 'includes/functions.php';

$donors = array();
$searched = false;

// Process search form
if($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_GET['blood_group'])) {
    $searched = true;
    
    // Get search parameters
    $blood_group = isset($_POST['blood_group']) ? clean_input($_POST['blood_group']) : clean_input($_GET['blood_group']);
    $city = isset($_POST['city']) ? clean_input($_POST['city']) : '';
    
    // Build query based on search criteria
    $query = "SELECT * FROM donors WHERE availability = 'Available'";
    
    if(!empty($blood_group)) {
        $query .= " AND blood_group = '$blood_group'";
    }
    
    if(!empty($city)) {
        $query .= " AND city LIKE '%$city%'";
    }
    
    $query .= " AND city = '$city'";
    
    $result = mysqli_query($conn, $query);
    
    if($result) {
        while($row = mysqli_fetch_assoc($result)) {
            $donors[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Donors - Blood Donor System</title>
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
            <li><a href="blood_request.php">Request Blood</a></li>

            <?php if(is_logged_in()): ?>
                <li><a href="donor_registration.php">Register as Donor</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
            <?php endif; ?>

        </ul>

    </div>
</nav>

    <div class="container">
        <div class="card">
            <h2>Search Blood Donors</h2>
            
            <!-- Search Form -->
            <form method="POST">
                <div class="donor-info">
                    <div class="form-group">
                        <label for="blood_group">Blood Group</label>
                        <select id="blood_group" name="blood_group" class="form-control">
                            <option value="">All Blood Groups</option>
                            <?php foreach(get_blood_groups() as $group): ?>
                                <option value="<?php echo $group; ?>" 
                                    <?php echo (isset($_POST['blood_group']) && $_POST['blood_group'] == $group) ? 'selected' : ''; ?>>
                                    <?php echo $group; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <select id="city" name="city" class="form-control">
<option value="">All Cities</option>

<option>Agra</option>
<option>Ahmedabad</option>
<option>Ajmer</option>
<option>Aligarh</option>
<option>Allahabad</option>
<option>Amravati</option>
<option>Amritsar</option>
<option>Asansol</option>
<option>Aurangabad</option>

<option>Bangalore</option>
<option>Bareilly</option>
<option>Belgaum</option>
<option>Bhavnagar</option>
<option>Bhilai</option>
<option>Bhopal</option>
<option>Bhubaneswar</option>
<option>Bikaner</option>

<option>Chandigarh</option>
<option>Chennai</option>
<option>Coimbatore</option>
<option>Cuttack</option>

<option>Dehradun</option>
<option>Delhi</option>
<option>Dhanbad</option>
<option>Durgapur</option>

<option>Erode</option>

<option>Faridabad</option>

<option>Gaya</option>
<option>Ghaziabad</option>
<option>Gorakhpur</option>
<option>Guntur</option>
<option>Gurgaon</option>
<option>Guwahati</option>
<option>Gwalior</option>

<option>Hassan</option>
<option>Hubli</option>
<option>Hyderabad</option>

<option>Indore</option>

<option>Jaipur</option>
<option>Jalandhar</option>
<option>Jammu</option>
<option>Jamshedpur</option>
<option>Jodhpur</option>

<option>Kakinada</option>
<option>Kanpur</option>
<option>Kochi</option>
<option>Kolhapur</option>
<option>Kolkata</option>
<option>Kota</option>
<option>Kozhikode</option>

<option>Lucknow</option>
<option>Ludhiana</option>

<option>Madurai</option>
<option>Mangalore</option>
<option>Meerut</option>
<option>Mumbai</option>
<option>Mysore</option>

<option>Nagpur</option>
<option>Nanded</option>
<option>Nashik</option>
<option>Noida</option>

<option>Ongole</option>

<option>Panaji</option>
<option>Panipat</option>
<option>Patna</option>
<option>Pune</option>

<option>Raipur</option>
<option>Rajkot</option>
<option>Ranchi</option>

<option>Salem</option>
<option>Shimla</option>
<option>Shivamogga</option>
<option>Siliguri</option>
<option>Surat</option>

<option>Thane</option>
<option>Thiruvananthapuram</option>
<option>Tiruchirappalli</option>
<option>Tirupati</option>
<option>Tumkur</option>

<option>Udaipur</option>
<option>Udupi</option>

<option>Vadodara</option>
<option>Varanasi</option>
<option>Vijayawada</option>
<option>Visakhapatnam</option>

</select>
                </div>
                
                <button type="submit" class="btn btn-primary">Search Donors</button>
            </form>
        </div>

        <!-- Search Results -->
        <?php if($searched): ?>
            <div class="card">
                <h2>Search Results (<?php echo count($donors); ?> donors found)</h2>
                
                <?php if(count($donors) > 0): ?>
                    <?php foreach($donors as $donor): ?>
                        <div class="donor-card">
                            <h3><?php echo $donor['full_name']; ?></h3>
                            <div class="donor-info">
                                <p><strong>Blood Group:</strong> <?php echo $donor['blood_group']; ?></p>
                                <p><strong>Age:</strong> <?php echo $donor['age']; ?> years</p>
                                <p><strong>Gender:</strong> <?php echo $donor['gender']; ?></p>
                                <p><strong>Phone:</strong> <?php echo $donor['phone']; ?></p>
                                <p><strong>Email:</strong> <?php echo $donor['email'] ? $donor['email'] : 'N/A'; ?></p>
                                <p><strong>City:</strong> <?php echo $donor['city']; ?></p>
                                <p><strong>Address:</strong> <?php echo $donor['address'] ? $donor['address'] : 'N/A'; ?></p>
                                <p><strong>Status:</strong> <span style="color: green; font-weight: bold;">Available</span></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        No donors found matching your search criteria. Please try different filters.
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    
    </div>

    <script src="js/script.js"></script>
</body>
</html>