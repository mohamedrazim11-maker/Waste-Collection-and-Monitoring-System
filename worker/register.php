<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Registration</title>

    <style>
        body {
            font-family: Arial;
            text-align: center;
        }

        .reg_box {
            width: 300px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        input, select {
            width: 90%;
            padding: 8px;
            margin: 5px;
        }

        button {
            padding: 10px;
            width: 100%;
        }
    </style>
</head>

<body>

<div class="reg_box">
    <h2>Worker Registration</h2>

    <form method="POST" action="registration_process.php">

        <input type="text" name="nicNUM" placeholder="Enter NIC Number" required>

        <select name="district" required>
            <option value="">Select District</option>
            <option value="Colombo">Colombo</option>
            <option value="Kurunegala">Kurunegala</option>
            <option value="Kalutara">Kalutara</option>
            <option value="Puttalam">Puttalam</option>
            <option value="Hambantota">Hambantota</option>
            <option value="Galle">Galle</option>
        </select>

        <input type="text" name="username" placeholder="Enter Username" required>

        <input type="email" name="email" placeholder="Enter Email" required>

        <input type="number" name="age" placeholder="Enter Age" required>

        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="register">Register</button>

    </form>

    <br>
    <a href="login.php">Already have an account? Login</a>

</div>

</body>
</html>