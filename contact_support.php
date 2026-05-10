<?php

include 'db.php';

if(isset($_POST['submit'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    $rating = $_POST['rating'];

    if($name != "" && $email != "" && $subject != "" && $message != ""){

        $sql = "INSERT INTO support_messages(name,email,subject,message,rating)
        VALUES('$name','$email','$subject','$message','$rating')";

        $result = mysqli_query($conn, $sql);

        if($result){

            header("Location: contact_support.php");
            exit();

        }else{
            echo "Error : " . mysqli_error($conn);
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Support</title>
</head>

<body>

<h2>Contact Support</h2>

<form action="" method="POST">

    <label>Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Subject</label><br>
    <input type="text" name="subject" required><br><br>

    <label>Problem / Feedback</label><br>
    <textarea name="message" rows="5" cols="40" required></textarea><br><br>

    <label>Rating</label><br>

    <select name="rating" required>
        <option value="">Select Rating</option>
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
    </select>

    <br><br>

    <input type="submit" name="submit" value="Send Message">

</form>
<br>
<a href=admin_view_support.php>Support Messages</a>

</body>
</html>