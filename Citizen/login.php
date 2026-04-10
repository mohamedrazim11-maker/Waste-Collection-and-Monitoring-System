<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Login</title>
    <!-- <style>
        body {
            font-family: Arial;
            text-align: center;
        }
        

        
    </style> -->
    <link rel="stylesheet" href="Citizen.css">
</head>

<body>

    <div class="login_box">
        <h2>Citizen Login</h2>


        <form method="POST" action="login_process.php">
            <input type="text" name="nicNUM" placeholder="Enter NIC Number" required><br><br>
            <input type="password" name="password" placeholder="Enter Password" required><br><br>
            <button type="submit" name="login_submit">Login</button>
        </form>
    </div>

</body>

</html>