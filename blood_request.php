<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

   $requester_name = isset($_POST['requester_name']) ? clean_input($_POST['requester_name']) : '';
$patient_name   = isset($_POST['patient_name']) ? clean_input($_POST['patient_name']) : '';
$blood_group    = isset($_POST['blood_group']) ? clean_input($_POST['blood_group']) : '';
$units_needed   = isset($_POST['units_needed']) ? clean_input($_POST['units_needed']) : '';
$phone          = isset($_POST['phone']) ? clean_input($_POST['phone']) : '';
$email          = isset($_POST['email']) ? clean_input($_POST['email']) : '';
$hospital_name  = isset($_POST['hospital_name']) ? clean_input($_POST['hospital_name']) : '';
$city           = isset($_POST['city']) ? clean_input($_POST['city']) : '';
$urgency        = isset($_POST['urgency']) ? clean_input($_POST['urgency']) : '';
    if(empty($requester_name) || empty($patient_name) || empty($blood_group) || 
       empty($units_needed) || empty($phone) || empty($hospital_name) || empty($city)) {

        $error = "Please fill all required fields!";
    }
    elseif(!is_valid_phone($phone)) {
        $error = "Please enter a valid 10-digit phone number!";
    }
    elseif($units_needed < 1 || $units_needed > 10) {
        $error = "Units needed must be between 1 and 10!";
    }
    else {

        $insert_query = "INSERT INTO blood_requests 
        (requester_name, patient_name, blood_group, units_needed, phone, email, hospital_name, city, urgency) 
        VALUES 
        ('$requester_name', '$patient_name', '$blood_group', '$units_needed', '$phone', '$email', '$hospital_name', '$city', '$urgency')";

        if(mysqli_query($conn, $insert_query)) {
            $success = "Blood request submitted successfully!";
            header("refresh:3;url=blood_request.php");
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Blood Request - Blood Donor System</title>
<link rel="stylesheet" href="css/style.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

</head>
<body>
 <nav class="navbar">
    <div class="nav-inner">

        <div class="logo">
            <img src="image/logo1.png" alt="RakthaSetu Logo">
        </div>
<ul class="nav-links">
            <li><a href="index.php">Home</a></li>
</ul>
</nav>
<div class="container">
<div class="card" style="max-width:800px;margin:2rem auto;">
<h2>Submit Blood Request</h2>

<?php if($error): ?>
<div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<?php if($success): ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<form method="POST">

<div class="form-group">
<label>Your Name *</label>
<input type="text" name="requester_name" class="form-control" required>
</div>

<div class="form-group">
<label>Patient Name *</label>
<input type="text" name="patient_name" class="form-control" required>
</div>
<div class="form-group">
<label>Blood Group *</label>
<select name="blood_group" class="form-control" required>
<option value="">Select Blood Group</option>
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>AB+</option>
<option>AB-</option>
<option>O+</option>
<option>O-</option>
</select>
</div>

<div class="form-group">
<label>Units Needed *</label>
<input type="number" name="units_needed" class="form-control" min="1" max="10" required>
</div>

<div class="form-group">
<label>Phone *</label>
<input type="text" name="phone" class="form-control" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control">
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

</div>

<div class="form-group">
<label>Hospital Name *</label>
<select id="hospital_name" name="hospital_name" class="form-control" required>
<option value="">Select Hospital</option>
</select>
</div>

<div class="form-group">
<label>Urgency *</label>
<select name="urgency" class="form-control" required>
<option value="Normal">Normal</option>
<option value="Urgent">Urgent</option>
<option value="Critical">Critical</option>
</select>
</div>

<button type="submit" class="btn btn-primary">Submit Request</button>

</form>
</div>
</div>

<script>
$(document).ready(function() {

    // Make city searchable
    $('.searchable').select2({
        placeholder: "Search city",
        allowClear: true,
        width: '100%'
    });

    // Load hospitals automatically
    $('#city').on('change', function() {

        var city = $(this).val();
        $('#hospital_name').html("<option>Loading...</option>");

        $.post("get_hospitals.php", {city: city}, function(data) {
            $('#hospital_name').html('<option value="">Select Hospital</option>' + data);
        });

    });

});
</script>

</body>
</html>