<?php


include '../db.php';

$sql="select c.household_name, c.district, c.Area , c.contact , c.status from complaints c 
inner join staff s where c.district=s.district";

$result=mysqli_query($conn,$sql);

if(!$result){
    die("SQL Error: " . mysqli_error($conn));
}

    echo  "<h2>Complaint Details Table</h2>";
    echo  "<table border='1' cellpadding='10'>";
    

    while($row=mysqli_fetch_assoc($result)){

        $remove_btn;
        
        if(isset($_GET['submit'])){

             $sql="UPDATE complaints SET status='Picked' ";
             $update=mysqli_query($conn,$sql);
             $remove_btn="avail";

        };
        if(isset($_GET['submit_r'])){

             $sql="UPDATE complaints SET status='Pending' ";
             $update=mysqli_query($conn,$sql);
             

        };
        echo  "<tr>
         <th>Complaint Name</th>
          <th>District</th>
          <th>Area</th>
          <th>Contact Number</th>
          <th>Status</th>
          <th>do\t</th>";

          if($remove_btn="avail"){
            
          echo "<th>Remove</th>";
          }          
         
        echo "</tr>";
        echo "<tr>";
        echo "<td>".$row['household_name']."</td>";
        echo "<td>".$row['district']."</td>";
        echo "<td>".$row['Area']."</td>";
        echo "<td>".$row['contact']."</td>";
        echo "<td>".$row['status'];"</td>";
        echo "<form method='GET' action='worker.php'>";
        echo "<td> <button name='submit'>DO</button></td>";
         if($remove_btn="avail"){
            
          echo "<td> <button name='submit_r'>Remove</button></td>";;
          } 
        
        echo "</form>";
        echo "</tr>";
    }
   echo "</table>";       
     
?>