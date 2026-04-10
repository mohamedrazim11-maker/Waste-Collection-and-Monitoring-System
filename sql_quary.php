<?php

include "conn.php";

$sql = "create database if not exists waste_managment";
if (mysqli_query($con, $sql)) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database" . mysqli_error($con) . "<br>";
}

mysqli_select_db($con, "waste_managment");

$sql = "CREATE TABLE IF NOT EXISTS households(household_id int primary key auto_increment, name varchar(100), address text, phone varchar(15), area varchar(50))";
if (mysqli_query($con, $sql)) {
    echo "households table created successfully <br>";
} else {
    echo "Error creating households table" . mysqli_error($con) . "<br>";
}

$sql = "CREATE TABLE IF NOT EXISTS vehicles(vehicle_id int primary key auto_increment, vehicle_number varchar(20), type varchar(50), capacity int , status varchar(20))";
if (mysqli_query($con, $sql)) {
    echo "vehicles table created successfully <br>";
} else {
    echo "Error creating vehicles table" . mysqli_error($con) . "<br>";
}

$sql = "CREATE TABLE IF NOT EXISTS staff(staff_id int primary key auto_increment, staff_name varchar(100), role varchar(50), phone varchar(15))";
if (mysqli_query($con, $sql)) {
    echo "staff table created successfully <br>";
} else {
    echo "Error creating staff table" . mysqli_error($con) . "<br>";
}

$sql = "CREATE TABLE IF NOT EXISTS collection_schedule(schedule_id int primary key auto_increment, area varchar(50), collection_date date , collection_time time, vehicle_id int, foreign key(vehicle_id) references vehicles(vehicle_id))";
if (mysqli_query($con, $sql)) {
    echo "collection_schedule created successfully <br>";
} else {
    echo "Error creating collection_schedule table" . mysqli_error($con) . "<br>";
}

$sql = "CREATE TABLE IF NOT EXISTS collection_records(collection_id int primary key auto_increment, household_id int, schedule_id int, status varchar(20), timestamp datetime, foreign key(household_id) references households(household_id), foreign key(schedule_id) references collection_schedule(schedule_id))";
if (mysqli_query($con, $sql)) {
    echo "collection_records table created successfully <br>";
} else {
    echo "Error creating collection_records table" . mysqli_error($con) . "<br>";
}

$sql = "CREATE TABLE IF NOT EXISTS complaints(complaint_id int primary key auto_increment, household_id int, description text, complaint_date date, status varchar(20), foreign key(household_id) references households(household_id))";
if (mysqli_query($con, $sql)) {
    echo "complaints table created successfully <br>";
} else {
    echo "Error creating complaints table" . mysqli_error($con) . "<br>";
}

$sql = "CREATE TABLE IF NOT EXISTS citizens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nic VARCHAR(12) NOT NULL UNIQUE,
    district VARCHAR(50) NOT NULL,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
)";

if (mysqli_query($con, $sql)) {
    echo "citizens table created successfully <br>";
} else {
    echo "Error creating citizens table: " . mysqli_error($con) . "<br>";
}

mysqli_close($con);
