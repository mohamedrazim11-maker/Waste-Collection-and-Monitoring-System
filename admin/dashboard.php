<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/dashboard_data.php';

require_admin_auth();
start_admin_session();

$adminUser = (string)($_SESSION['admin_username'] ?? 'admin');
$errorMessage = '';
$successMessage = (string)($_GET['message'] ?? '');
$formError = (string)($_GET['error'] ?? '');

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
$assignableComplaints = [];
$availableWorkersByDistrict = [];
$availableVehiclesByDistrict = [];
$selectedComplaintId = 0;
$selectedWorkerId = 0;
$selectedVehicleId = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    $selectedComplaintId = (int)($_POST['complaint_id'] ?? 0);
    $selectedWorkerId = (int)($_POST['worker_id'] ?? 0);
    $selectedVehicleId = (int)($_POST['vehicle_id'] ?? 0);

    if ($action === 'assign_resources') {
        try {
            $db = admin_db_connection();
            ensure_assignment_schema($db);
            $assignment = assign_resources_for_complaint($db, $selectedComplaintId, $selectedWorkerId, $selectedVehicleId);

            if ($assignment['ok'] === true) {
                header('Location: dashboard.php?' . http_build_query(['message' => $assignment['message']]));
                exit();
            }

            $formError = (string)$assignment['message'];
        } catch (Throwable $exception) {
            $formError = 'Unable to complete assignment at the moment.';
        }
    }
}

try {
    $db = admin_db_connection();
    ensure_assignment_schema($db);
    $kpis = get_dashboard_kpis($db);
    $vehicleBreakdown = get_vehicle_status_breakdown($db);
    $recentComplaints = get_recent_complaints($db);
    $areaSchedules = get_area_schedule_summary($db);
    $recentCollections = get_recent_collection_records($db);
    $assignableComplaints = get_assignable_pending_complaints($db);
    $availableWorkersByDistrict = get_available_workers_by_district($db);
    $availableVehiclesByDistrict = get_available_vehicles_by_district($db);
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
                <a href="workers.php" class="btn-workers">Manage Workers</a>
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

            <?php if ($successMessage !== ''): ?>
                <section class="message message-success"><?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></section>
            <?php endif; ?>

            <?php if ($formError !== ''): ?>
                <section class="message message-error"><?php echo htmlspecialchars($formError, ENT_QUOTES, 'UTF-8'); ?></section>
            <?php endif; ?>

            <section class="panel assign-panel">
                <div class="panel-header assign-panel-header">
                    <div class="panel-title">
                        <!-- small assignment SVG icon -->
                        <svg class="assign-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path fill="currentColor" d="M9 11H7v2h2v-2zm4 0h-2v2h2v-2zM3 6v14h18V6H3zm16 12H5V8h14v10zM7 4h10v2H7z" />
                        </svg>
                        <h2>Assign Complaint to Worker and Vehicle</h2>
                    </div>
                    <span>Only currently available resources are shown</span>
                </div>

                <form method="POST" class="assign-form">
                    <input type="hidden" name="action" value="assign_resources">

                    <div class="assign-form-grid">
                        <div class="assign-field assign-field-wide">
                            <label for="complaint_id" class="assign-field-label">
                                <svg class="field-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path fill="currentColor" d="M19 3h-4.18C14.4 1.84 13.3 1 12 1s-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM12 3c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM7 9h10v2H7V9zm0 4h10v2H7v-2z" />
                                </svg>
                                <span>Pending Complaint</span>
                            </label>
                            <select id="complaint_id" name="complaint_id" required>
                                <option value="">Select complaint</option>
                                <?php foreach ($assignableComplaints as $complaint): ?>
                                    <?php
                                    $complaintDistrict = trim((string)($complaint['district'] !== '' ? $complaint['district'] : $complaint['area']));
                                    ?>
                                    <option value="<?php echo (int)$complaint['complaint_id']; ?>" data-district="<?php echo htmlspecialchars($complaintDistrict, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selectedComplaintId === (int)$complaint['complaint_id'] ? 'selected' : ''; ?>>
                                        #<?php echo (int)$complaint['complaint_id']; ?> |
                                        <?php echo htmlspecialchars((string)($complaint['district'] !== '' ? $complaint['district'] : 'Unknown district'), ENT_QUOTES, 'UTF-8'); ?> |
                                        <?php echo htmlspecialchars((string)($complaint['household_name'] !== '' ? $complaint['household_name'] : 'Unknown household'), ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="assign-field">
                            <label for="worker_id" class="assign-field-label">
                                <svg class="field-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path fill="currentColor" d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.4c-3 0-9 1.5-9 4.5V21h18v-2.1c0-3-6-4.5-9-4.5z" />
                                </svg>
                                <span>Available Worker</span>
                            </label>
                            <select id="worker_id" name="worker_id" required>
                                <option value="">Select worker</option>
                                <?php foreach ($availableWorkersByDistrict as $district => $workers): ?>
                                    <optgroup label="<?php echo htmlspecialchars((string)$district, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php foreach ($workers as $worker): ?>
                                            <option value="<?php echo (int)$worker['staff_id']; ?>" data-district="<?php echo htmlspecialchars((string)$worker['district'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selectedWorkerId === (int)$worker['staff_id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars((string)($worker['staff_name'] !== '' ? $worker['staff_name'] : 'Worker #' . $worker['staff_id']), ENT_QUOTES, 'UTF-8'); ?>
                                                <?php if ((string)$worker['role'] !== ''): ?>
                                                    (<?php echo htmlspecialchars((string)$worker['role'], ENT_QUOTES, 'UTF-8'); ?>)
                                                <?php endif; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="assign-field">
                            <label for="vehicle_id" class="assign-field-label">
                                <svg class="field-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path fill="currentColor" d="M5 11h11l3 4v3h-2a2 2 0 0 1-4 0H8a2 2 0 0 1-4 0H2v-3l3-4zm13 2h-9l-2.5 3.5H18V13zM7 6h8v2H7V6z" />
                                </svg>
                                <span>Available Vehicle</span>
                            </label>
                            <select id="vehicle_id" name="vehicle_id" required>
                                <option value="">Select vehicle</option>
                                <?php foreach ($availableVehiclesByDistrict as $district => $vehicles): ?>
                                    <optgroup label="<?php echo htmlspecialchars((string)$district, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php foreach ($vehicles as $vehicle): ?>
                                            <option value="<?php echo (int)$vehicle['vehicle_id']; ?>" data-district="<?php echo htmlspecialchars((string)$vehicle['district'], ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selectedVehicleId === (int)$vehicle['vehicle_id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars((string)$vehicle['vehicle_number'], ENT_QUOTES, 'UTF-8'); ?>
                                                <?php if ((string)$vehicle['type'] !== ''): ?>
                                                    (<?php echo htmlspecialchars((string)$vehicle['type'], ENT_QUOTES, 'UTF-8'); ?>)
                                                <?php endif; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="assign-form-footer">
                        <p class="form-note">Worker and vehicle must be in the same district as the selected complaint.</p>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Assign and Create Record</button>
                        </div>
                    </div>
                </form>
            </section>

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
                                    <th>Phone Number</th>
                                    <th>Area</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($recentComplaints) === 0): ?>
                                    <tr>
                                        <td colspan="6" class="empty-row">No complaints found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recentComplaints as $complaint): ?>
                                        <tr>
                                            <td>#<?php echo $complaint['complaint_id']; ?></td>
                                            <td><?php echo htmlspecialchars($complaint['household_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($complaint['contact'], ENT_QUOTES, 'UTF-8'); ?></td>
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
                                    <th>Worker</th>
                                    <th>Vehicle</th>
                                    <th>Timestamp</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($recentCollections) === 0): ?>
                                    <tr>
                                        <td colspan="7" class="empty-row">No collection records found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recentCollections as $record): ?>
                                        <tr>
                                            <td>#<?php echo $record['collection_id']; ?></td>
                                            <td><?php echo htmlspecialchars($record['household_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($record['area'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars((string)($record['worker_name'] !== '' ? $record['worker_name'] : '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars((string)($record['vehicle_number'] !== '' ? $record['vehicle_number'] : '-'), ENT_QUOTES, 'UTF-8'); ?></td>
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

    <script>
        (function() {
            const complaintSelect = document.getElementById('complaint_id');
            const workerSelect = document.getElementById('worker_id');
            const vehicleSelect = document.getElementById('vehicle_id');

            if (!complaintSelect || !workerSelect || !vehicleSelect) {
                return;
            }

            function normalizeDistrict(value) {
                return String(value || '').trim().toLowerCase();
            }

            function filterByDistrict(selectElement, districtValue) {
                const target = normalizeDistrict(districtValue);
                const options = Array.from(selectElement.querySelectorAll('option'));

                options.forEach((option, index) => {
                    if (index === 0) {
                        option.hidden = false;
                        return;
                    }

                    const optionDistrict = normalizeDistrict(option.getAttribute('data-district'));
                    const shouldShow = target === '' || optionDistrict === target;
                    option.hidden = !shouldShow;

                    if (!shouldShow && option.selected) {
                        selectElement.selectedIndex = 0;
                    }
                });

                const groups = Array.from(selectElement.querySelectorAll('optgroup'));
                groups.forEach((group) => {
                    const visibleChildren = Array.from(group.querySelectorAll('option')).some((option) => !option.hidden);
                    group.hidden = !visibleChildren;
                });
            }

            function onComplaintChange() {
                const selectedOption = complaintSelect.options[complaintSelect.selectedIndex];
                const selectedDistrict = selectedOption ? selectedOption.getAttribute('data-district') : '';

                filterByDistrict(workerSelect, selectedDistrict);
                filterByDistrict(vehicleSelect, selectedDistrict);
            }

            complaintSelect.addEventListener('change', onComplaintChange);
            onComplaintChange();
        })();
    </script>
</body>

</html>