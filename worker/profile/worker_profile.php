<?php
session_start();

if (!isset($_SESSION['nic'])) {
    header("Location: login.php");
    exit();
}

include '../../db.php';
$nic = $_SESSION['nic'];

$sql = "SELECT * FROM staff WHERE nic = '$nic'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $name = $row['staff_name'];
    $district = $row['district'];
    $contact = $row['phone'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Profile - Municipal Waste Management</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="../../main/main.css">
    <link rel="stylesheet" href="workerprofile.css">
    
</head>

<body>
    <div class="banner">
        <nav class="navbar">
            <div class="nav-brand">
                <img src="../../assets/logo.png" class="logo" alt="Logo">
                <div class="nav-brand-text">
                    <div class="brand-name">MUNICIPAL WASTE</div>
                    <div class="brand-sub">MANAGEMENT SYSTEM</div>
                </div>
            </div>
            <div class="nav-right">
                <ul>
                    <li><a href="../functions/worker.php">Dashboard</a></li>
                    <li><a href="../functions/worker_tasks.php">My Tasks</a></li>
                    <li><a href="../../index.php">Logout</a></li>
                </ul>
            </div>
        </nav>

        <div class="content-container">
            <img src="../../assets/logo.png" alt="Logo" class="top-logo">

            <!-- Green circular icon -->
            <div class="icon">
                <img src="../../assets/profile.png" alt="Municipal Waste logo" class="icon">
            </div>

            <h2>My Profile</h2>

            
                <label>NIC Number</label>
                <input value="<?php echo htmlspecialchars($nic); ?>" > 
           

            
                <label>Full Name</label>
                <input value="<?php echo htmlspecialchars($name); ?>" >
            

            
                <label>District</label>
                <input value="<?php echo htmlspecialchars($district); ?>" >
            
          
                <label>Contact Number</label>
                <input value="<?php echo htmlspecialchars($contact); ?>" >

                <a href="edit_profile.php"> <button type="button">Edit Profile</button></a>
                <a href="../functions/worker.php"> <button type="button" class="return">Cancel</button></a>

            </div>
        </div>
</body>

</html>