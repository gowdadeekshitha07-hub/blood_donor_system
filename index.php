
<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

/* ================= FETCH DONORS FOR MAP ================= */

$donor_query = "SELECT name, blood_group, city FROM donors WHERE availability='Available'";
$result = mysqli_query($conn,$donor_query);

$donors = [];

if($result){
    while($row = mysqli_fetch_assoc($result)){
        $donors[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>RakthaSetu - Blood Donor Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="css/style.css">

<!-- Leaflet Map Library -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar">
<div class="nav-inner">

<div class="logo">
<img src="image/logo1.png">
</div>

<ul class="nav-links">

<li><a href="../index.php" class="active">Home</a></li>
<li><a href="search_donors.php">Search Donors</a></li>
<li><a href="blood_request.php">Request Blood</a></li>

<?php if(is_logged_in()): ?>
<li><a href="donor_registration.php">Register as Donor</a></li>
<li><a href="logout.php">Logout</a></li>
<?php else: ?>
<li><a href="login.php">Login</a></li>
<li><a href="register.php">Register</a></li>
<?php endif; ?>
<li><a href="admin/admin_login.php">Admin</a></li>
<li><a href="feedback.php">Feedback</a></li>
</ul>
</div>
</nav>

<!-- ================= SLIDER ================= -->

<div class="slideshow-container" id="mainSlider">

<div class="slide active">
<img src="image/slide1.jpg">

<div class="slide-content">
<h2>Donate Blood, Save Lives</h2>
<p>Every donation can save up to three lives.</p>
<a href="donor_registration.php" class="slide-btn">Become a Donor</a>
</div>

</div>


<div class="slide">
<img src="image/slide2.jpg">

<div class="slide-content">
<h2>Find Donors Instantly</h2>
<p>Search donors by blood group and location.</p>
<a href="search_donors.php" class="slide-btn">Search Donors</a>
</div>

</div>


<div class="slide">
<img src="image/slide3.jpg">

<div class="slide-content">
<h2>Request Blood</h2>
<p>Submit emergency blood request quickly.</p>
<a href="blood_request.php" class="slide-btn">Request Blood</a>
</div>

</div>

</div>


<!-- ================= MAIN CONTENT ================= -->

<div class="container">

<div class="hero">
<h1>Save Lives Through Blood Donation</h1>
<p>Connect donors with patients in need.</p>
</div>


<!-- ================= FEATURES ================= -->

<div class="features">

<div class="feature-card">
<h3>Find Donors</h3>
<p>Search donors easily.</p>
<a href="search_donors.php" class="btn btn-primary">Search</a>
</div>

<div class="feature-card">
<h3>Donate Blood</h3>
<p>Register as a blood donor.</p>
<a href="donor_registration.php" class="btn btn-primary">Register</a>
</div>

<div class="feature-card">
<h3>Request Blood</h3>
<p>Request blood during emergencies.</p>
<a href="blood_request.php" class="btn btn-primary">Request</a>
</div>

</div>


<!-- ================= STATISTICS ================= -->

<div class="card">

<h2>Current Statistics</h2>

<?php

$total_donors   = get_count($conn,'donors');
$total_requests = get_count($conn,'blood_requests');

$available_query = "SELECT COUNT(*) as total FROM donors WHERE availability='Available'";
$available_result = mysqli_query($conn,$available_query);
$available_row = mysqli_fetch_assoc($available_result);
$available_donors = $available_row['total'];

?>

<div class="stats">

<div>
<h3><?php echo $total_donors; ?></h3>
<p>Total Donors</p>
</div>

<div>
<h3><?php echo $available_donors; ?></h3>
<p>Available Donors</p>
</div>

<div>
<h3><?php echo $total_requests; ?></h3>
<p>Blood Requests</p>
</div>

<div>
<h3>24/7</h3>
<p>Service</p>
</div>

</div>
</div>


<!-- ================= DONOR MAP ================= -->

<div class="card">

<h2>📍 Donor Location Map</h2>
<p>View available blood donors across cities</p>

<div class="stats">
<div class="stat-box">Total Donors: <span id="donorCount">0</span></div>
</div>

<div id="donorMap" style="height:400px;"></div>

</div>

<!-- ================= FOOTER ================= -->

<footer class="footer">
<p>© 2026 RakthaSetu - Blood Donor Management System</p>
</footer>

<!-- ================= MAP SCRIPT ================= -->
<script>

var donors = <?php echo json_encode($donors); ?>;

document.getElementById("donorCount").innerText = donors.length;

// City Coordinates
var cityCoords = {
"Bangalore":[12.9716,77.5946],
"Mangalore":[12.9141,74.8560],
"Mysore":[12.2958,76.6394],
"Delhi":[28.7041,77.1025],
"Mumbai":[19.0760,72.8777],
"Chennai":[13.0827,80.2707],
"Hyderabad":[17.3850,78.4867],
"Pune":[18.5204,73.8567],
"Kolkata":[22.5726,88.3639]
};

// Initialize map
var map = L.map('donorMap').setView([20.5937,78.9629],5);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
maxZoom:19
}).addTo(map);


// Marker colors for blood groups
function getMarkerColor(group){

if(group=="A+" || group=="A-") return "red";
if(group=="B+" || group=="B-") return "blue";
if(group=="O+" || group=="O-") return "green";
if(group=="AB+" || group=="AB-") return "purple";

return "gray";

}


// Add donor markers
donors.forEach(function(donor){

var city = donor.city.trim();
city = city.charAt(0).toUpperCase() + city.slice(1).toLowerCase();

if(cityCoords[city]){
var coords = cityCoords[city];

var marker = L.circleMarker(coords,{
radius:8,
color:getMarkerColor(donor.blood_group),
fillOpacity:0.8
}).addTo(map);

marker.bindPopup(
"<b>"+donor.name+"</b><br>"+
"Blood Group: "+donor.blood_group+"<br>"+
"City: "+donor.city
);

}

});


// 📍 GPS Location (Nearest Donor Feature)

if(navigator.geolocation){

navigator.geolocation.getCurrentPosition(function(position){

var userLat = position.coords.latitude;
var userLng = position.coords.longitude;

var userMarker = L.marker([userLat,userLng]).addTo(map)
.bindPopup("📍 You are here")
.openPopup();

map.setView([userLat,userLng],8);

});

}
// ================= SLIDER SCRIPT =================

let slides = document.querySelectorAll(".slide");
let currentSlide = 0;

function showSlide(index){

slides.forEach((slide,i)=>{
slide.classList.remove("active");

if(i === index){
slide.classList.add("active");
}

});

}

function nextSlide(){

currentSlide++;

if(currentSlide >= slides.length){
currentSlide = 0;
}
showSlide(currentSlide);
}
// Auto slide every 4 seconds
setInterval(nextSlide,4000);
</script>
</body>
</html>

