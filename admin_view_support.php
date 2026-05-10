<?php

include 'db.php';

$sql = "SELECT * FROM support_messages ORDER BY  id ASC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Support Messages</title>
</head>

<body>

<h2>Support Messages</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Subject</th>
    <th>Message</th>
    <th>Rating</th>
    <th>Date</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['subject']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo $row['rating']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>

<?php
}

?>

</table>

</body>
</html>