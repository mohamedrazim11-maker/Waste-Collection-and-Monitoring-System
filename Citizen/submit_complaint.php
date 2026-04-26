<?php
include '../conn.php'; 



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nic = mysqli_real_escape_string($con, $_POST['nic']);
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $contact = mysqli_real_escape_string($con, $_POST['contact']);
    $district = mysqli_real_escape_string($con, $_POST['district']);
    $area = mysqli_real_escape_string($con, $_POST['area']);
    $complaint = mysqli_real_escape_string($con, $_POST['complaint']);

    $sql = "INSERT INTO complaints (household_nic, household_name, contact, district, area, complaint_text) 
            VALUES ('$nic', '$name', '$contact', '$district', '$area', '$complaint')";
            

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Complaint submitted successfully!'); window.location.href='complaint.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }
}

mysqli_close($con);
?>