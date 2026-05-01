<!-- submit complaint page -->
 <?php
session_start();
include "../db.php";

$nic = $_POST['nic'];
$name = $_POST['name'];
$contact = $_POST['contact'];
$district = $_POST['district'];
$area = $_POST['area'];
$complaint = $_POST['complaint'];

$sql = "INSERT INTO complaints (nic, name, contact, district, area, complaint)
VALUES ('$nic', '$name', '$contact', '$district', '$area', '$complaint')";

if(mysqli_query($conn, $sql)) {
    echo "<script>alert('Complaint Submitted Successfully'); window.location='complain.php';</script>";
} else {
    echo "Error!";
}
?>