<?php
require_once 'includes/config.php';

if(isset($_POST['city'])){

$city = $_POST['city'];

$query = "SELECT hospital_name FROM hospital WHERE city='$city'";

$result = mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result)){
echo "<option value='".$row['hospital_name']."'>".$row['hospital_name']."</option>";
}

}
?>