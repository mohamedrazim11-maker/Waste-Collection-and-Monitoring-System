<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../conn.php';

require_admin_auth();
start_admin_session();

function ensure_staff_schema(mysqli $con): void
{
    $createSql = "CREATE TABLE IF NOT EXISTS staff (
        staff_id INT PRIMARY KEY AUTO_INCREMENT,
        staff_name VARCHAR(100) NULL,
        role VARCHAR(50) NULL,
        phone VARCHAR(15) NULL,
        nic VARCHAR(20) NULL,
        password VARCHAR(255) NULL
    )";

    mysqli_query($con, $createSql);

    $requiredColumns = [
        'staff_name' => 'ALTER TABLE staff ADD COLUMN staff_name VARCHAR(100) NULL',
        'role' => 'ALTER TABLE staff ADD COLUMN role VARCHAR(50) NULL',
        'phone' => 'ALTER TABLE staff ADD COLUMN phone VARCHAR(15) NULL',
        'nic' => 'ALTER TABLE staff ADD COLUMN nic VARCHAR(20) NULL',
        'password' => 'ALTER TABLE staff ADD COLUMN password VARCHAR(255) NULL',
    ];

    foreach ($requiredColumns as $column => $alterSql) {
        $checkResult = mysqli_query($con, "SHOW COLUMNS FROM staff LIKE '" . mysqli_real_escape_string($con, $column) . "'");
        if ($checkResult && mysqli_num_rows($checkResult) === 0) {
            mysqli_query($con, $alterSql);
        }
    }

    mysqli_query($con, 'ALTER TABLE staff MODIFY COLUMN staff_name VARCHAR(100) NULL');
    mysqli_query($con, 'ALTER TABLE staff MODIFY COLUMN role VARCHAR(50) NULL');
    mysqli_query($con, 'ALTER TABLE staff MODIFY COLUMN phone VARCHAR(15) NULL');
    mysqli_query($con, 'ALTER TABLE staff MODIFY COLUMN nic VARCHAR(20) NULL');
    mysqli_query($con, 'ALTER TABLE staff MODIFY COLUMN password VARCHAR(255) NULL');
}

function redirect_with_message(string $key, string $message): void
{
    header('Location: workers.php?' . http_build_query([$key => $message]));
    exit();
}

function fetch_worker_by_id(mysqli $con, int $workerId): ?array
{
    $statement = mysqli_prepare($con, 'SELECT staff_id, staff_name, role, phone, nic FROM staff WHERE staff_id = ? LIMIT 1');
    if (!$statement) {
        return null;
    }

    mysqli_stmt_bind_param($statement, 'i', $workerId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);

    return $result ? mysqli_fetch_assoc($result) ?: null : null;
}

function nic_is_used(mysqli $con, string $nic, int $excludeId = 0): bool
{
    $statement = mysqli_prepare($con, 'SELECT staff_id FROM staff WHERE nic = ? AND staff_id <> ? LIMIT 1');
    if (!$statement) {
        return false;
    }

    mysqli_stmt_bind_param($statement, 'si', $nic, $excludeId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);

    return $result && mysqli_fetch_assoc($result) !== null;
}

ensure_staff_schema($con);

$message = (string)($_GET['message'] ?? '');
$error = (string)($_GET['error'] ?? '');
$editingWorker = null;

if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    if ($editId > 0) {
        $editingWorker = fetch_worker_by_id($con, $editId);
        if ($editingWorker === null) {
            $error = 'Worker record not found.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'save') {
        $workerId = (int)($_POST['staff_id'] ?? 0);
        $staffName = trim((string)($_POST['staff_name'] ?? ''));
        $role = trim((string)($_POST['role'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $nic = trim((string)($_POST['nic'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($nic === '') {
            redirect_with_message('error', 'NIC is required.');
        }

        if ($workerId === 0 && $password === '') {
            redirect_with_message('error', 'Password is required for new workers.');
        }

        if (nic_is_used($con, $nic, $workerId)) {
            redirect_with_message('error', 'This NIC is already registered.');
        }

        if ($workerId > 0) {
            if ($password !== '') {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $statement = mysqli_prepare($con, 'UPDATE staff SET staff_name = ?, role = ?, phone = ?, nic = ?, password = ? WHERE staff_id = ?');
                if ($statement) {
                    mysqli_stmt_bind_param($statement, 'sssssi', $staffName, $role, $phone, $nic, $hashedPassword, $workerId);
                    mysqli_stmt_execute($statement);
                    redirect_with_message('message', 'Worker record updated successfully.');
                }
            } else {
                $statement = mysqli_prepare($con, 'UPDATE staff SET staff_name = ?, role = ?, phone = ?, nic = ? WHERE staff_id = ?');
                if ($statement) {
                    mysqli_stmt_bind_param($statement, 'ssssi', $staffName, $role, $phone, $nic, $workerId);
                    mysqli_stmt_execute($statement);
                    redirect_with_message('message', 'Worker record updated successfully.');
                }
            }

            redirect_with_message('error', 'Unable to update worker record.');
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $statement = mysqli_prepare($con, 'INSERT INTO staff (staff_name, role, phone, nic, password) VALUES (?, ?, ?, ?, ?)');
        if ($statement) {
            mysqli_stmt_bind_param($statement, 'sssss', $staffName, $role, $phone, $nic, $hashedPassword);
            mysqli_stmt_execute($statement);
            redirect_with_message('message', 'Worker registered successfully.');
        }

        redirect_with_message('error', 'Unable to register worker.');
    }

    if ($action === 'delete') {
        $workerId = (int)($_POST['staff_id'] ?? 0);
        if ($workerId > 0) {
            $statement = mysqli_prepare($con, 'DELETE FROM staff WHERE staff_id = ?');
            if ($statement) {
                mysqli_stmt_bind_param($statement, 'i', $workerId);
                mysqli_stmt_execute($statement);
                redirect_with_message('message', 'Worker record removed.');
            }
        }

        redirect_with_message('error', 'Unable to remove worker record.');
    }
}

$workers = [];
$result = mysqli_query($con, 'SELECT staff_id, staff_name, role, phone, nic FROM staff ORDER BY staff_id DESC');
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $workers[] = $row;
    }
}

$formTitle = $editingWorker ? 'Edit Worker' : 'Register Worker';
$submitLabel = $editingWorker ? 'Update Worker' : 'Register Worker';
$formStaffId = $editingWorker['staff_id'] ?? 0;
$formStaffName = (string)($editingWorker['staff_name'] ?? '');
$formRole = (string)($editingWorker['role'] ?? '');
$formPhone = (string)($editingWorker['phone'] ?? '');
$formNic = (string)($editingWorker['nic'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Management | Municipal Waste Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>

<body>
    <div class="dashboard-shell">
        <header class="topbar">
            <div class="brand-wrap">
                <img src="../assets/logo.png" alt="Municipal Waste logo" class="brand-logo">
                <div>
                    <p class="brand-title">Municipal Waste</p>
                    <p class="brand-subtitle">Worker Management</p>
                </div>
            </div>
            <div class="topbar-actions">
                <a href="dashboard.php" class="btn-workers">Back to Dashboard</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>

        <main class="dashboard-content">
            <section class="hero-panel">
                <div>
                    <h1>Admin Worker Register</h1>
                    <p>Add worker access, view the current worker list, and update or remove records from one simple page.</p>
                </div>
                <img src="../assets/worker2.png" alt="Worker illustration" class="hero-icon">
            </section>

            <?php if ($message !== ''): ?>
                <div class="message message-success"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="message message-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <section class="workers-layout">
                <article class="workers-panel">
                    <div class="panel-header">
                        <h2><?php echo htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
                        <span>NIC and password are required</span>
                    </div>
                    <form method="POST" class="worker-form">
                        <input type="hidden" name="action" value="save">
                        <input type="hidden" name="staff_id" value="<?php echo (int)$formStaffId; ?>">

                        <label for="staff_name">Worker Name</label>
                        <input id="staff_name" type="text" name="staff_name" value="<?php echo htmlspecialchars($formStaffName, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter worker name">

                        <label for="role">Role</label>
                        <input id="role" type="text" name="role" value="<?php echo htmlspecialchars($formRole, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter role">

                        <label for="phone">Phone</label>
                        <input id="phone" type="text" name="phone" value="<?php echo htmlspecialchars($formPhone, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter phone number">

                        <label for="nic">NIC</label>
                        <input id="nic" type="text" name="nic" value="<?php echo htmlspecialchars($formNic, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter NIC" required>

                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" placeholder="<?php echo $editingWorker ? 'Leave blank to keep current password' : 'Enter password'; ?>" <?php echo $editingWorker ? '' : 'required'; ?>>
                        <p class="form-note">The password is stored as a secure hash in the database.</p>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary"><?php echo htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8'); ?></button>
                            <?php if ($editingWorker): ?>
                                <a href="workers.php" class="btn-secondary">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </article>

                <article class="workers-panel">
                    <div class="panel-header">
                        <h2>Current Workers</h2>
                        <span><?php echo count($workers); ?> records</span>
                    </div>
                    <div class="table-wrap">
                        <table class="workers-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Phone</th>
                                    <th>NIC</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($workers) === 0): ?>
                                    <tr>
                                        <td colspan="6" class="empty-row">No workers registered yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($workers as $worker): ?>
                                        <tr>
                                            <td>#<?php echo (int)$worker['staff_id']; ?></td>
                                            <td><?php echo htmlspecialchars((string)($worker['staff_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars((string)($worker['role'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars((string)($worker['phone'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars((string)($worker['nic'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td>
                                                <div class="action-set">
                                                    <a href="workers.php?edit=<?php echo (int)$worker['staff_id']; ?>" class="btn-edit">Edit</a>
                                                    <form method="POST" onsubmit="return confirm('Remove this worker record?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="staff_id" value="<?php echo (int)$worker['staff_id']; ?>">
                                                        <button type="submit" class="btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </article>
            </section>
        </main>
    </div>
</body>

</html>