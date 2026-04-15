<?php
include '../conn.php'; 

$tableQuery = "CREATE TABLE IF NOT EXISTS complaints (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nic VARCHAR(20) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    contact VARCHAR(20) NOT NULL,
    district VARCHAR(100) NOT NULL,
    area VARCHAR(255) NOT NULL,
    complaint_text TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!mysqli_query($con, $tableQuery)) {
    die("Table creation failed: " . mysqli_error($con));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nic = mysqli_real_escape_string($con, $_POST['nic']);
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $contact = mysqli_real_escape_string($con, $_POST['contact']);
    $district = mysqli_real_escape_string($con, $_POST['district']);
    $area = mysqli_real_escape_string($con, $_POST['area']);
    $complaint = mysqli_real_escape_string($con, $_POST['complaint']);

    $sql = "INSERT INTO complaints (nic, full_name, contact, district, area, complaint_text) 
            VALUES ('$nic', '$name', '$contact', '$district', '$area', '$complaint')";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Complaint submitted successfully!'); window.location.href='index.html';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }
}

mysqli_close($con);
?>