<?php
include "conn.php";
$sql = "create database IF NOT EXISTS waste_managment";
if (mysqli_query($con, $sql)) {
  //   echo "Database created successfully<br>";
} else {

  // echo "Error creating database" . mysqli_error($con)."<br>";
}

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
          <p class="card-desc">Access civic services</p><br>
          <a href="Citizen/login.php" class="card-btn btn-blue">LOG IN</a>
          <a href="Citizen/Registration.php" class="card-btn btn-grn">Register</a>
        </div>

        <div class="card">
          <div class="card-icon"><img src="assets/worker2.png" alt="Worker"></div>
          <h2 class="card-title">Worker Login</h2>
          <p class="card-desc">Manage daily tasks &amp; reports</p><br>
          <a href="worker/login.php" class="card-btn btn-orange">LOG IN</a>
          <a href="worker/register.php" class="card-btn btn-grn">Register</a>
        </div>

        <div class="card">
          <div class="card-icon"><img src="assets/administrative.png" alt="Admin"></div>
          <h2 class="card-title">Administrator Login</h2>
          <p class="card-desc">System configuration</p><br>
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
<?php
mysqli_select_db($con, "waste_managment");

$sql = "create table IF NOT EXISTS households(household_id int primary key auto_increment,nic varchar(100) unique, name varchar(100),district varchar(100), phone varchar(15),password varchar(50))";
if (mysqli_query($con, $sql)) {
  //  echo "households table created successfully <br>";
} else {
  //  echo "Error creating households table". mysqli_error($con). "<br>";
}

$sql = "create table IF NOT EXISTS vehicles(vehicle_id int primary key auto_increment, vehicle_number varchar(20), type varchar(50), capacity int , status varchar(20), district varchar(20))";
if (mysqli_query($con, $sql)) {
  // echo "vehicles table created successfully <br>";
} else {
  //   echo "Error creating vehicles table". mysqli_error($con) ."<br>";
}

$sql = "create table IF NOT EXISTS staff(staff_id int primary key auto_increment, staff_name varchar(100),district varchar(100),role varchar(50), phone varchar(15),email varchar(50),age int, nic varchar(20) unique, password varchar(255))";
if (mysqli_query($con, $sql)) {
  //   echo "staff table created successfully <br>";
} else {
  //   echo "Error creating staff table". mysqli_error($con) ."<br>";
}

$sql = "create table IF NOT EXISTS collection_schedule(schedule_id int primary key auto_increment, area varchar(50), collection_date date , collection_time time, vehicle_id int, foreign key(vehicle_id) references vehicles(vehicle_id))";
if (mysqli_query($con, $sql)) {
  //  echo "collection_schedule created successfully <br>";
} else {
  //  echo "Error creating collection_schedule table". mysqli_error($con)."<br>";
}

$sql = "create table IF NOT EXISTS collection_records(collection_id int primary key auto_increment, household_id int, schedule_id int, status varchar(20), timestamp datetime, foreign key(household_id) references households(household_id), foreign key(schedule_id) references collection_schedule(schedule_id))";
if (mysqli_query($con, $sql)) {
  // echo "collection_records table created successfully <br>";
} else {
  //   echo "Error creating collection_records table". mysqli_error($con)."<br>";
}

$sql = "create table IF NOT EXISTS complaints(complaint_id int primary key auto_increment, household_nic varchar(50),household_name varchar(50),contact varchar(20),district varchar(50),area varchar(100),complaint_text varchar(200), status varchar(20))";
if (mysqli_query($con, $sql)) {
  echo "complaints table created successfully <br>";
} else {
  echo "Error creating complaints table" . mysqli_error($con) . "<br>";
}
?>
<?php mysqli_close($con); ?>