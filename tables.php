<?php

include 'db.php';

mysqli_select_db($conn, "waste_managment");

$sql = "create table IF NOT EXISTS households(household_id int primary key auto_increment,nic varchar(100) unique, name varchar(100),district varchar(100), phone varchar(15),password varchar(255))";
if (mysqli_query($conn, $sql)) {
  //  echo "households table created successfully <br>";
} else {
    echo "Error creating households table". mysqli_error($con). "<br>";
}

$sql = "create table IF NOT EXISTS vehicles(vehicle_id int primary key auto_increment, vehicle_number varchar(20), type varchar(50), capacity int , status varchar(20), district varchar(20))";
if (mysqli_query($conn, $sql)) {
  // echo "vehicles table created successfully <br>";
} else {
    echo "Error creating vehicles table". mysqli_error($con) ."<br>";
}

$sql = "create table IF NOT EXISTS staff(staff_id int primary key auto_increment, staff_name varchar(100),district varchar(100),role varchar(50), phone varchar(15),email varchar(50),age int, nic varchar(20) unique, password varchar(255),Registered BOOLEAN DEFAULT FALSE)";
if (mysqli_query($conn, $sql)) {
  //   echo "staff table created successfully <br>";
} else {
     echo "Error creating staff table". mysqli_error($con) ."<br>";
}

$sql = "create table IF NOT EXISTS collection_schedule(schedule_id int primary key auto_increment, area varchar(50), collection_date date , collection_time time, vehicle_id int, foreign key(vehicle_id) references vehicles(vehicle_id))";
if (mysqli_query($conn, $sql)) {
  //  echo "collection_schedule created successfully <br>";
} else {
    echo "Error creating collection_schedule table". mysqli_error($con)."<br>";
}

$sql = "create table IF NOT EXISTS collection_records(collection_id int primary key auto_increment, household_id int, schedule_id int, status varchar(20), timestamp datetime, foreign key(household_id) references households(household_id), foreign key(schedule_id) references collection_schedule(schedule_id))";
if (mysqli_query($conn, $sql)) {
  // echo "collection_records table created successfully <br>";
} else {
     echo "Error creating collection_records table". mysqli_error($con)."<br>";
}

$sql = "create table IF NOT EXISTS complaints(complaint_id int primary key auto_increment, household_nic varchar(50),household_name varchar(50),contact varchar(20),district varchar(50),area varchar(100),complaint_text varchar(200), status varchar(20) DEFAULT 'Pending',worker_nic varchar(20))";
if (mysqli_query($conn, $sql)) {
 // echo "complaints table created successfully <br>";
} else {
  echo "Error creating complaints table" . mysqli_error($conn) . "<br>";
}
$sql = "create table  IF NOT EXISTS support_messages (id int primary key auto_increment,name varchar(100),email varchar(100),subject varchar(200),message text,rating int,created_at timestamp default current_timestamp)";
if (mysqli_query($conn, $sql)) {
 // echo "support_messages table created successfully <br>";
} else {
  echo "Error creating support_messages table" . mysqli_error($conn) . "<br>";
}

?>
<?php mysqli_close($conn); ?>


?>
