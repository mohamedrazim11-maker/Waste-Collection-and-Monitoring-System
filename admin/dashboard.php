<?php
<<<<<<< HEAD
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h1>Welcome Admin! </h1>

<p>You are successfully logged in.</p>

<a href="logout_process.php">Logout</a>

</body>
=======

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/dashboard_data.php';

require_admin_auth();
start_admin_session();

$adminUser = (string)($_SESSION['admin_username'] ?? 'admin');
$errorMessage = '';

$kpis = [
    'households' => 0,
    'staff' => 0,
    'vehicles' => 0,
    'schedules' => 0,
    'total_complaints' => 0,
    'pending_complaints' => 0,
    'resolved_complaints' => 0,
    'completed_collections' => 0,
    'completion_rate' => 0,
];
$vehicleBreakdown = [];
$recentComplaints = [];
$areaSchedules = [];
$recentCollections = [];

try {
    $db = admin_db_connection();
    $kpis = get_dashboard_kpis($db);
    $vehicleBreakdown = get_vehicle_status_breakdown($db);
    $recentComplaints = get_recent_complaints($db);
    $areaSchedules = get_area_schedule_summary($db);
    $recentCollections = get_recent_collection_records($db);
} catch (Throwable $exception) {
    $errorMessage = 'Dashboard data is currently unavailable. Please verify database setup.';
}

function badge_class(string $status): string
{
    $normalized = strtolower(trim($status));
    if ($normalized === 'completed' || $normalized === 'resolved' || $normalized === 'available' || $normalized === 'on route') {
        return 'status status-ok';
    }

    if ($normalized === 'pending' || $normalized === 'in progress') {
        return 'status status-warn';
    }

    if ($normalized === 'missed' || $normalized === 'maintenance') {
        return 'status status-bad';
    }

    return 'status status-muted';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Municipal Waste Management</title>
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
                    <p class="brand-subtitle">Admin Command Center</p>
                </div>
            </div>
            <div class="topbar-actions">
                <div class="chip">Signed in as <?php echo htmlspecialchars($adminUser, ENT_QUOTES, 'UTF-8'); ?></div>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>

        <main class="dashboard-content">
            <section class="hero-panel">
                <div>
                    <h1>Waste Collection Operations Dashboard</h1>
                    <p>Live municipal overview with collection, complaint, and scheduling metrics.</p>
                </div>
                <img src="../assets/administrative.png" alt="Administrator illustration" class="hero-icon">
            </section>

            <?php if ($errorMessage !== ''): ?>
                <section class="alert"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></section>
            <?php endif; ?>

            <section class="kpi-grid">
                <article class="kpi-card">
                    <p class="kpi-label">Households</p>
                    <p class="kpi-value"><?php echo $kpis['households']; ?></p>
                </article>
                <article class="kpi-card">
                    <p class="kpi-label">Staff</p>
                    <p class="kpi-value"><?php echo $kpis['staff']; ?></p>
                </article>
                <article class="kpi-card">
                    <p class="kpi-label">Vehicles</p>
                    <p class="kpi-value"><?php echo $kpis['vehicles']; ?></p>
                </article>
                <article class="kpi-card">
                    <p class="kpi-label">Schedules</p>
                    <p class="kpi-value"><?php echo $kpis['schedules']; ?></p>
                </article>
                <article class="kpi-card accent">
                    <p class="kpi-label">Pending Complaints</p>
                    <p class="kpi-value"><?php echo $kpis['pending_complaints']; ?></p>
                </article>
                <article class="kpi-card accent">
                    <p class="kpi-label">Collection Completion</p>
                    <p class="kpi-value"><?php echo $kpis['completion_rate']; ?>%</p>
                </article>
            </section>

            <section class="panel-grid">
                <article class="panel">
                    <div class="panel-header">
                        <h2>Recent Complaints</h2>
                        <span><?php echo $kpis['total_complaints']; ?> total</span>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Household</th>
                                    <th>Area</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($recentComplaints) === 0): ?>
                                    <tr>
                                        <td colspan="5" class="empty-row">No complaints found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recentComplaints as $complaint): ?>
                                        <tr>
                                            <td>#<?php echo $complaint['complaint_id']; ?></td>
                                            <td><?php echo htmlspecialchars($complaint['household_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($complaint['area'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($complaint['complaint_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><span class="<?php echo badge_class($complaint['status']); ?>"><?php echo htmlspecialchars($complaint['status'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="panel">
                    <div class="panel-header">
                        <h2>Vehicle Status</h2>
                        <span>Fleet snapshot</span>
                    </div>
                    <ul class="stat-list">
                        <?php if (count($vehicleBreakdown) === 0): ?>
                            <li class="empty-row">No vehicle records found.</li>
                        <?php else: ?>
                            <?php foreach ($vehicleBreakdown as $vehicle): ?>
                                <li>
                                    <span><?php echo htmlspecialchars($vehicle['status'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <strong><?php echo $vehicle['total']; ?></strong>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </article>

                <article class="panel">
                    <div class="panel-header">
                        <h2>Area Schedule Summary</h2>
                        <span>Upcoming collection load</span>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Area</th>
                                    <th>Total</th>
                                    <th>Upcoming</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($areaSchedules) === 0): ?>
                                    <tr>
                                        <td colspan="3" class="empty-row">No schedule data found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($areaSchedules as $area): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($area['area'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo $area['total_schedules']; ?></td>
                                            <td><?php echo $area['upcoming_schedules']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="panel">
                    <div class="panel-header">
                        <h2>Recent Collection Records</h2>
                        <span><?php echo $kpis['completed_collections']; ?> completed</span>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Household</th>
                                    <th>Area</th>
                                    <th>Timestamp</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($recentCollections) === 0): ?>
                                    <tr>
                                        <td colspan="5" class="empty-row">No collection records found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recentCollections as $record): ?>
                                        <tr>
                                            <td>#<?php echo $record['collection_id']; ?></td>
                                            <td><?php echo htmlspecialchars($record['household_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($record['area'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($record['timestamp'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><span class="<?php echo badge_class($record['status']); ?>"><?php echo htmlspecialchars($record['status'], ENT_QUOTES, 'UTF-8'); ?></span></td>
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

>>>>>>> a0fbd10f2c5cb72e1f77a4920058434358217222
</html>