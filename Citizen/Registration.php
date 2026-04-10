<?php
include "../db.php";

$msg = "";

if (isset($_POST['register'])) {

    $nic = $_POST['nicNUM'];
    $district = $_POST['district'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if NIC already exists
    $check = $conn->prepare("SELECT * FROM citizens WHERE nic=?");
    $check->bind_param("s", $nic);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $msg = "NIC already exists!";
    } else {

        // Insert new user
        $stmt = $conn->prepare("INSERT INTO citizens (nic, district, username, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nic, $district, $username, $password);

        if ($stmt->execute()) {
            $msg = "Registered Successfully!";
        } else {
            $msg = "Registration Failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Registration</title>

    <style>
        body {
            text-align: center;
            font-family: Arial;
            background: #f0f2f5;
        }

        .reg_box {
            width: 350px;
            margin: 80px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        input, select {
            width: 95%;
            padding: 10px;
            margin: 8px 0;
        }

        button {
            padding: 10px;
            width: 100%;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: darkgreen;
        }

        .msg {
            color: green;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="reg_box">

    <h2>Citizen Registration</h2>

    <?php if ($msg != "") { ?>
        <p class="msg"><?php echo $msg; ?></p>
    <?php } ?>

    <form method="POST">

        <input type="text" name="nicNUM" placeholder="Enter NIC Number" required>

        <select name="district" required>
            <option value="">Select District</option>
            <option value="Colombo">Colombo</option>
            <option value="Kurunegala">Kurunegala</option>
            <option value="Kalutara">Kalutara</option>
            <option value="Puttalam">Puttalam</option>
            <option value="Galle">Galle</option>
        </select>

        <input type="text" name="username" placeholder="Enter Username" required>

        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="register">Register</button>

    </form>

    <a href="login.php">Already have an account? Login</a>

</div>

</body>
</html>