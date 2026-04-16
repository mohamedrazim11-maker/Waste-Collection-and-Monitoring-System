<?php
/*
include "conn.php";

$sql = "create database waste_managment";
if (mysqli_query($con, $sql)) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database" . mysqli_error($con) . "<br>";
}

mysqli_select_db($con, "waste_managment");

$sql = "create table citizens(citizen_id int primary key auto_increment, name varchar(100), address text, phone varchar(15), area varchar(50))";
if (mysqli_query($con, $sql)) {
    echo "citizens table created successfully <br>";
} else {
    echo "Error creating citizens table" . mysqli_error($con) . "<br>";
}

$sql = "create table vehicles(vehicle_id int primary key auto_increment, vehicle_number varchar(20), type varchar(50), capacity int , status varchar(20))";
if (mysqli_query($con, $sql)) {
    echo "vehicles table created successfully <br>";
} else {
    echo "Error creating vehicles table" . mysqli_error($con) . "<br>";
}

$sql = "create table worker(worker_id int primary key auto_increment,nic varchar(20) unique ,district varchar(20), staff_name varchar(100), email varchar(100), age int, password varchar(255))";
if (mysqli_query($con, $sql)) {
    echo "worker table created successfully <br>";
} else {
    echo "Error creating worker table" . mysqli_error($con) . "<br>";
}

$sql = "create table collection_schedule(schedule_id int primary key auto_increment, area varchar(50), collection_date date , collection_time time, vehicle_id int, foreign key(vehicle_id) references vehicles(vehicle_id))";
if (mysqli_query($con, $sql)) {
    echo "collection_schedule created successfully <br>";
} else {
    echo "Error creating collection_schedule table" . mysqli_error($con) . "<br>";
}

$sql = "create table collection_records(collection_id int primary key auto_increment, schedule_id int, status varchar(20), timestamp datetime,  foreign key(schedule_id) references collection_schedule(schedule_id))";
if (mysqli_query($con, $sql)) {
    echo "collection_records table created successfully <br>";
} else {
    echo "Error creating collection_records table" . mysqli_error($con) . "<br>";
}

$sql = "create table complaints(complaint_id int primary key auto_increment, NIC_Number varchar(20), Full_Name varchar(20), Contact_Number int, District varchar(20), Area varchar(20),Complaint varchar(100))";
if (mysqli_query($con, $sql)) {
    echo "complaints table created successfully <br>";
} else {
    echo "Error creating complaints table" . mysqli_error($con) . "<br>";
}

