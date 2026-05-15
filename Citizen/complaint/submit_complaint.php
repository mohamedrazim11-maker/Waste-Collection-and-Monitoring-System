<?php
session_start();
include '../../db/db.php'; 

// login check
if(!isset($_SESSION['nic'])) {
    header("Location: ../login//login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // SESSION values (safe)
    $nic = $_SESSION['nic'];
    $name = $_SESSION['name'];

    // USER inputs
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $area = mysqli_real_escape_string($conn, $_POST['area']);
    $complaint = mysqli_real_escape_string($conn, $_POST['complaint']);

    // INSERT query
    $sql = "INSERT INTO complaints 
    (household_nic, household_name, contact, district, area, complaint_text) 
    VALUES 
    ('$nic', '$name', '$contact', '$district', '$area', '$complaint')";

    if (mysqli_query($conn, $sql)) {

        echo "<script>
            alert('Complaint submitted successfully!');
            window.location.href='complaint.php';
        </script>";

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>