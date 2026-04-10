<?php

$servername="localhost";
$username="root";
$password="";

$con=mysqli_connect($servername,$username,$password);

if(!$con){
    die("Connection failed:" . mysqli_error($con));
}

$sql="create database waste_managment";
if(mysqli_query($con,$sql)){
    echo "Database created successfully<br>";
}//else{
   // echo "Error creating database" . mysqli_error($con)."<br>";
//}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Municipal Waste Collection System - Testing</title>
    <style>
        
    </style>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Municipal Waste Management System</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="main.css">
</head>



<body>
  <div class="banner">
    <nav class="navbar">
      <div class="nav-brand">
        <img src="assets/logo.png" class="logo" alt="CityConnect Logo">
        <div class="nav-brand-text">
          <div class="brand-name">MUNCIPAL WASTE</div>
          <div class="brand-sub">MANAGEMENT SYSTEM</div>
        </div>
      </div>

<!--navbar-->

      <div class="nav-right">
        <ul>
          <li><a href="#">About</a></li>
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Contact Support</a></li>
        </ul>
        <div class="lang-btn">🌐 Global ▾</div>
      </div>
    </nav>


<!--cards-->

    <div class="hero">
      <h1 class="hero-title">Municipal Waste Management System</h1>
      <div class="cards">

        <div class="card">
          <div class="card-icon"><img src="assets/citizen.png" alt="Citizen"></div>
          <h2 class="card-title">Citizen Login</h2>
          <p class="card-desc">Access your personal civic services</p>
          <a href="Citizen/complaint.html" class="card-btn btn-blue">LOG IN</a>
          <a href="Citizen/Registration.php" class="card-btn btn-grn">Register</a>
        </div>

        <div class="card">
          <div class="card-icon"><img src="assets/worker2.png" alt="Worker"></div>
          <h2 class="card-title">Worker Login</h2>
          <p class="card-desc">Manage daily tasks &amp; reports</p><br><br>
          <a href="worker/login.php" class="card-btn btn-orange">LOG IN</a>
        </div>

        <div class="card">
          <div class="card-icon"><img src="assets/administrative.png" alt="Admin"></div>
          <h2 class="card-title">Administrator Login</h2>
          <p class="card-desc">System oversight &amp; configuration</p><br>
          <a href="admin/login.php" class="card-btn btn-navy">LOG IN</a>
        </div>

      </div>
    </div>
  </div>


 <!--footer-->

  <footer>
    <div class="footer-left">
      <a href="#">Contact us</a>
      <a href="#">Terms of Service</a>
      <a href="#">Privacy Policy</a>
    </div>
    

    
    
  </footer>
</body>
</html>