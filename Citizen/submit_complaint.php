<?php
include '../db.php'; 



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nic = mysqli_real_escape_string($conn, $_POST['nic']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $area = mysqli_real_escape_string($conn, $_POST['area']);
    $complaint = mysqli_real_escape_string($conn, $_POST['complaint']);

    $sql = "INSERT INTO complaints (household_nic, household_name, contact, district, area, complaint_text) 
            VALUES ('$nic', '$name', '$contact', '$district', '$area', '$complaint')";
            

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Complaint submitted successfully!'); window.location.href='complaint.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }
}

mysqli_close($conn);
?>