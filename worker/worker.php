<?php
session_start();
$nic = $_SESSION['nic'];
$name = $_SESSION['name'];
$district = $_SESSION['district'];



include '../db.php';

$sql="select c.complaint_id,c.household_name, c.district, c.Area , c.contact , c.status ,c.submited_at from complaints c 
 where c.district='$district'";

$result=mysqli_query($conn,$sql);

if(!$result){
    die("SQL Error: " . mysqli_error($conn));
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Dashboard - Municipal Waste Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../main.css">

    <style>
       /*razim*/
        .content-container {
            padding: 40px;
            background: white;
            margin: 20px auto;
            width: 90%;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #2eb032;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .btn-action {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: white;
            font-weight: 600;
        }
        .btn-do { background-color: #2eb032; }
        .btn-rem { background-color: #e74c3c; }
        .btn-comp { background-color: #585ae1; }
        
    </style>
</head>
<body>
    <div class="banner">
        
        <nav class="navbar">
            <div class="nav-brand">
                <img src="../assets/logo.png" class="logo" alt="Logo">
                <div class="nav-brand-text">
                    <div class="brand-name">MUNCIPAL WASTE</div>
                    <div class="brand-sub">MANAGEMENT SYSTEM</div>
                </div>
            </div>
            <div class="nav-right">
                <ul>
                    <li><a href="worker_profile.php">Profile</a></li>
                    <li><a href="worker_tasks.php">My Tasks</a></li>
                    <li><a href="../index.php">Logout</a></li>
</ul>
            </div>
        </nav>
    <?php    


    echo  "<div class='content-container'><h2>Complaint Details Table</h2>";
    echo  "<table border='1' cellpadding='10'>";
    

    
         echo  "<tr>
         <th>Complaint Name</th>
          <th>District</th>
          <th>Area</th>
          <th>Contact Number</th>
          <th>Status</th>
          <th>Submitted_on</th>
          <th>do\t</th>            
          <th>Remove</th>
          <th>Completed</th>";
          echo "</tr>";
        while($row=mysqli_fetch_assoc($result)){
     
       if($row['status']!="completed"){       
        
        
        
        echo "<tr>";
        echo "<td>".$row['household_name']."</td>";
        echo "<td>".$row['district']."</td>";
        echo "<td>".$row['Area']."</td>";
        echo "<td>".$row['contact']."</td>";
        echo "<td>".$row['status'];"</td>";
        echo "<td>".$row['submited_at'];"</td>";

        echo "<form method='GET' action='worker_back.php' onsubmit='return confirm(\"Are You Want To Proceed\")'>"
        ;
        echo "<input type='hidden' name='complaint_id' value='" . $row['complaint_id'] . "'>";

        echo "<td> <button   name='submit_process' id='process' class='btn-action btn-do' >Process</button></td>"; 

        echo "<td> <button   name='submit_r' class='btn-action btn-rem'>Remove</button></td>";

        echo "<td> <button   name='completed' class='btn-action btn-comp'>Completed</button></td>";

        echo "</form>";
        echo "</tr>";

       
    }};
   echo "</table>";       
     
?>