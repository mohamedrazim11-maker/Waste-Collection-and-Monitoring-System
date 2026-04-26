<?php

include '../db.php';

$sql="select c.household_name, c.district, c.Area , c.contact from complaints c 
inner join staff s where c.district=s.district";

$result=mysqli_query($conn,$sql);

if(!$result){
    die("SQL Error: " . mysqli_error($conn));
}

    echo  "<h2>Complaint Details Table</h2>";
    echo  "<table border='1' cellpadding='10'>";
    echo  "<tr>
         <th>Complaint Name</th>
          <th>District</th>
          <th>Area</th>
         <th>Contact Number</th>
         
        </tr>";

    while($row=mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['household_name']."</td>";
        echo "<td>".$row['district']."</td>";
        echo "<td>".$row['Area']."</td>";
        echo "<td>".$row['contact']."</td>";
        echo "</tr>";
    }
   echo "</table>";       
     
?>