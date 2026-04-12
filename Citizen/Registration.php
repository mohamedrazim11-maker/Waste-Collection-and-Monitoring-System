<?php
$nic = '';
$district = '';
$username = '';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../conn.php';

    $nic = trim($_POST['nicNUM'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $passwordInput = $_POST['password'] ?? '';

    if ($nic === '' || $district === '' || $username === '' || $passwordInput === '') {
        $msg = 'Please fill all fields.';
    } else {
        // Ensure citizens table exists and NIC remains unique.
        $createTableSql = "CREATE TABLE IF NOT EXISTS citizens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nic VARCHAR(20) NOT NULL UNIQUE,
            district VARCHAR(50) NOT NULL,
            username VARCHAR(100) NOT NULL,
            password VARCHAR(255) NOT NULL
        )";
        mysqli_query($con, $createTableSql);

        $checkStmt = mysqli_prepare($con, 'SELECT id FROM citizens WHERE nic = ? LIMIT 1');
        if ($checkStmt) {
            mysqli_stmt_bind_param($checkStmt, 's', $nic);
            mysqli_stmt_execute($checkStmt);
            mysqli_stmt_store_result($checkStmt);

            if (mysqli_stmt_num_rows($checkStmt) > 0) {
                $msg = 'Error: This NIC is already registered.';
            } else {
                $hashedPassword = password_hash($passwordInput, PASSWORD_DEFAULT);
                $insertStmt = mysqli_prepare($con, 'INSERT INTO citizens (nic, district, username, password) VALUES (?, ?, ?, ?)');

                if ($insertStmt) {
                    mysqli_stmt_bind_param($insertStmt, 'ssss', $nic, $district, $username, $hashedPassword);

                    if (mysqli_stmt_execute($insertStmt)) {
                        mysqli_stmt_close($insertStmt);
                        mysqli_stmt_close($checkStmt);
                        mysqli_close($con);
                        header('Location: login.php?registered=1');
                        exit();
                    }

                    if (mysqli_errno($con) == 1062) {
                        $msg = 'Error: This NIC is already registered.';
                    } else {
                        $msg = 'Registration failed: ' . mysqli_error($con);
                    }

                    mysqli_stmt_close($insertStmt);
                } else {
                    $msg = 'Registration failed: ' . mysqli_error($con);
                }
            }

            mysqli_stmt_close($checkStmt);
        } else {
            $msg = 'Validation failed: ' . mysqli_error($con);
        }
    }

    mysqli_close($con);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Registration</title>
    <link rel="stylesheet" href="Citizen.css">
</head>

<body>
    <div class="reg_box">
        <h2>Citizen Registration</h2>

        <?php if ($msg !== '') { ?>
            <p class="msg"><?php echo htmlspecialchars($msg); ?></p>
        <?php } ?>

        <form method="POST" action="Registration.php">
            <label>NIC Number:</label>
            <input type="text" name="nicNUM" placeholder="Enter NIC Number" value="<?php echo htmlspecialchars($nic); ?>" required>

            <label>District:</label>
            <select name="district" required>
                <option value="">Select District</option>
                <option value="Colombo" <?php if ($district === 'Colombo') echo 'selected'; ?>>Colombo</option>
                <option value="Kurunegala" <?php if ($district === 'Kurunegala') echo 'selected'; ?>>Kurunegala</option>
                <option value="Kalutara" <?php if ($district === 'Kalutara') echo 'selected'; ?>>Kalutara</option>
                <option value="Puttalam" <?php if ($district === 'Puttalam') echo 'selected'; ?>>Puttalam</option>
                <option value="Hambantota" <?php if ($district === 'Hambantota') echo 'selected'; ?>>Hambantota</option>
                <option value="Galle" <?php if ($district === 'Galle') echo 'selected'; ?>>Galle</option>
            </select>

            <label>Username:</label>
            <input type="text" name="username" placeholder="Enter Username" value="<?php echo htmlspecialchars($username); ?>" required>

            <label>Password:</label>
            <input type="password" name="password" placeholder="Enter Password" required>

            <button type="submit">Register</button>
        </form>

        <a href="login.php">Already have an account? Login</a>
    </div>

    <script src="Registration.js"></script>
</body>

</html>