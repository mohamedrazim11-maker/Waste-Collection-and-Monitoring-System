<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Municipal Waste Collection System | Citizen Registration</title>
    <link rel="stylesheet"href="Citizen.css">
    <script src="Registration.js" defer></script>
    <style>
        body{
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="reg_box">
    <h2>Citizen Registration</h2>


    <form method="POST" action="login_process.php">
        <input type="text" name="nicNUM" placeholder="Enter NIC Number" ><br><br>
        <select name="district" required>
            <option value="">Select District</option>
            <option value="Colombo">Colombo</option>
            <option value="Kurunagala">Kurunegala</option>
            <option value="Kalutara">Kalutara</option>
            <option value="Puttalam">Puttalam</option>
            <option value="Hambantota">Hambantota</option>
            <option value="Galle">Galle</option>
        </select>
        <br><br>
        <input type="text" name="username" placeholder="Enter Username" ><br><br>
        <input type="password" name="password" placeholder="Enter Password" ><br><br>
        <button type="submit">Register</button>
    </form>
</div>
    
</body>
</html>