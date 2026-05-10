<?php

declare(strict_types=1);

require_once __DIR__ . '/../db.php';

function admin_db_connection(): mysqli
{
    global $con;
    mysqli_select_db($con, 'waste_managment');
    return $con;
}

function fetch_scalar_int(mysqli $con, string $sql): int
{
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_row($result);
    return isset($row[0]) ? (int)$row[0] : 0;
}

function get_dashboard_kpis(mysqli $con): array
{
    $totalCollections = fetch_scalar_int($con, 'SELECT COUNT(*) FROM collection_records');
    $completedCollections = fetch_scalar_int($con, "SELECT COUNT(*) FROM collection_records WHERE LOWER(status) = 'completed'");
    $pendingComplaints = fetch_scalar_int($con, "SELECT COUNT(*) FROM complaints WHERE LOWER(status) = 'pending'");

    $completionRate = 0;
    if ($totalCollections > 0) {
        $completionRate = (int)round(($completedCollections / $totalCollections) * 100);
    }

    return [
        'households' => fetch_scalar_int($con, 'SELECT COUNT(*) FROM households'),
        'staff' => fetch_scalar_int($con, 'SELECT COUNT(*) FROM staff'),
        'vehicles' => fetch_scalar_int($con, 'SELECT COUNT(*) FROM vehicles'),
        'schedules' => fetch_scalar_int($con, 'SELECT COUNT(*) FROM collection_schedule'),
        'total_complaints' => fetch_scalar_int($con, 'SELECT COUNT(*) FROM complaints'),
        'pending_complaints' => $pendingComplaints,
        'resolved_complaints' => fetch_scalar_int($con, "SELECT COUNT(*) FROM complaints WHERE LOWER(status) = 'resolved'"),
        'completed_collections' => $completedCollections,
        'completion_rate' => $completionRate,
    ];
}

function get_vehicle_status_breakdown(mysqli $con): array
{
    $query = "SELECT COALESCE(status, 'Unknown') AS status_label, COUNT(*) AS total
              FROM vehicles
              GROUP BY status_label
              ORDER BY total DESC, status_label ASC";
    $result = mysqli_query($con, $query);

    if (!$result instanceof mysqli_result) {
        return [];
    }

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = [
            'status' => (string)$row['status_label'],
            'total' => (int)$row['total'],
        ];
    }

    return $rows;
}

function table_column_exists(mysqli $con, string $table, string $column): bool
{
    $table = mysqli_real_escape_string($con, $table);
    $column = mysqli_real_escape_string($con, $column);
    $result = mysqli_query($con, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $result instanceof mysqli_result && mysqli_num_rows($result) > 0;
}

function ensure_assignment_schema(mysqli $con): void
{
    $staffColumns = [
        'district' => "ALTER TABLE staff ADD COLUMN district VARCHAR(100) NULL",
        'availability_status' => "ALTER TABLE staff ADD COLUMN availability_status VARCHAR(20) NOT NULL DEFAULT 'Available'",
    ];

    foreach ($staffColumns as $column => $sql) {
        if (!table_column_exists($con, 'staff', $column)) {
            mysqli_query($con, $sql);
        }
    }

    if (!table_column_exists($con, 'vehicles', 'district')) {
        mysqli_query($con, "ALTER TABLE vehicles ADD COLUMN district VARCHAR(20) NULL");
    }

    $recordColumns = [
        'assigned_worker_id' => 'ALTER TABLE collection_records ADD COLUMN assigned_worker_id INT NULL',
        'vehicle_id' => 'ALTER TABLE collection_records ADD COLUMN vehicle_id INT NULL',
        'complaint_id' => 'ALTER TABLE collection_records ADD COLUMN complaint_id INT NULL',
        'district' => 'ALTER TABLE collection_records ADD COLUMN district VARCHAR(20) NULL',
    ];

    foreach ($recordColumns as $column => $sql) {
        if (!table_column_exists($con, 'collection_records', $column)) {
            mysqli_query($con, $sql);
        }
    }
}

function get_recent_complaints(mysqli $con, int $limit = 6): array
{
    $limit = max(1, $limit);

    $hasComplaintHouseholdId = table_column_exists($con, 'complaints', 'household_id');
    $hasComplaintHouseholdNic = table_column_exists($con, 'complaints', 'household_nic');
    $hasComplaintDescription = table_column_exists($con, 'complaints', 'description');
    $hasComplaintText = table_column_exists($con, 'complaints', 'complaint_text');
    $hasComplaintDate = table_column_exists($con, 'complaints', 'complaint_date');
    $hasComplaintContact = table_column_exists($con, 'complaints', 'contact');
    $hasComplaintArea = table_column_exists($con, 'complaints', 'area');
    $hasComplaintHouseholdName = table_column_exists($con, 'complaints', 'household_name');

    $hasHouseholdNic = table_column_exists($con, 'households', 'nic');
    $hasHouseholdName = table_column_exists($con, 'households', 'name');
    $hasHouseholdPhone = table_column_exists($con, 'households', 'phone');
    $hasHouseholdArea = table_column_exists($con, 'households', 'area');
    $hasHouseholdDistrict = table_column_exists($con, 'households', 'district');

    $joinClause = 'LEFT JOIN households h ON 1 = 0';
    if ($hasComplaintHouseholdId) {
        $joinClause = 'LEFT JOIN households h ON h.household_id = c.household_id';
    } elseif ($hasComplaintHouseholdNic && $hasHouseholdNic) {
        $joinClause = 'LEFT JOIN households h ON h.nic = c.household_nic';
    }

    $descriptionSelect = "'' AS description";
    if ($hasComplaintDescription) {
        $descriptionSelect = 'c.description';
    } elseif ($hasComplaintText) {
        $descriptionSelect = 'c.complaint_text AS description';
    }

    $dateSelect = "'' AS complaint_date";
    $orderBy = 'c.complaint_id DESC';
    if ($hasComplaintDate) {
        $dateSelect = 'c.complaint_date';
        $orderBy = 'c.complaint_date DESC, c.complaint_id DESC';
    }

    $statusSelect = table_column_exists($con, 'complaints', 'status') ? 'c.status' : "'Unknown' AS status";

    $contactSelect = "'' AS contact";
    if ($hasComplaintContact) {
        $contactSelect = 'c.contact';
    } elseif ($hasHouseholdPhone) {
        $contactSelect = 'h.phone AS contact';
    }

    $householdSelect = "'Unknown household' AS household_name";
    if ($hasHouseholdName && $hasComplaintHouseholdName) {
        $householdSelect = "COALESCE(h.name, c.household_name, 'Unknown household') AS household_name";
    } elseif ($hasHouseholdName) {
        $householdSelect = "COALESCE(h.name, 'Unknown household') AS household_name";
    } elseif ($hasComplaintHouseholdName) {
        $householdSelect = "COALESCE(c.household_name, 'Unknown household') AS household_name";
    }

    $areaSelect = "'Unknown area' AS area";
    if ($hasComplaintArea) {
        $areaSelect = 'c.area';
    } elseif ($hasHouseholdArea) {
        $areaSelect = 'h.area';
    } elseif ($hasHouseholdDistrict) {
        $areaSelect = 'h.district AS area';
    }

    $query = "SELECT c.complaint_id, $descriptionSelect, $dateSelect, $statusSelect, $contactSelect, $householdSelect, $areaSelect
              FROM complaints c
              $joinClause
              ORDER BY $orderBy
              LIMIT $limit";

    $result = mysqli_query($con, $query);

    if (!$result instanceof mysqli_result) {
        return [];
    }

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = [
            'complaint_id' => (int)$row['complaint_id'],
            'description' => (string)$row['description'],
            'complaint_date' => (string)$row['complaint_date'],
            'status' => (string)$row['status'],
            'contact' => (string)($row['contact'] ?? ''),
            'household_name' => (string)($row['household_name'] ?? 'Unknown household'),
            'area' => (string)($row['area'] ?? 'Unknown area'),
        ];
    }

    return $rows;
}

function get_area_schedule_summary(mysqli $con): array
{
    $query = "SELECT area, COUNT(*) AS total_schedules,
                     SUM(CASE WHEN collection_date >= CURDATE() THEN 1 ELSE 0 END) AS upcoming_schedules
              FROM collection_schedule
              GROUP BY area
              ORDER BY total_schedules DESC, area ASC";

    $result = mysqli_query($con, $query);

    if (!$result instanceof mysqli_result) {
        return [];
    }

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = [
            'area' => (string)$row['area'],
            'total_schedules' => (int)$row['total_schedules'],
            'upcoming_schedules' => (int)$row['upcoming_schedules'],
        ];
    }

    return $rows;
}

function get_recent_collection_records(mysqli $con, int $limit = 6): array
{
    $limit = max(1, $limit);
    $hasWorkerId = table_column_exists($con, 'collection_records', 'assigned_worker_id');
    $hasVehicleId = table_column_exists($con, 'collection_records', 'vehicle_id');
    $hasDistrict = table_column_exists($con, 'collection_records', 'district');

    $workerSelect = $hasWorkerId ? 's.staff_name AS worker_name,' : "'' AS worker_name,";
    $vehicleSelect = $hasVehicleId ? 'v.vehicle_number,' : "'' AS vehicle_number,";
    $districtSelect = $hasDistrict ? 'cr.district,' : "'' AS district,";

    $workerJoin = $hasWorkerId ? 'LEFT JOIN staff s ON s.staff_id = cr.assigned_worker_id' : '';
    $vehicleJoin = $hasVehicleId ? 'LEFT JOIN vehicles v ON v.vehicle_id = cr.vehicle_id' : '';

    $query = "SELECT cr.collection_id, cr.status, cr.timestamp, h.name AS household_name, cs.area,
                     $workerSelect
                     $vehicleSelect
                     $districtSelect
                     cr.household_id
              FROM collection_records cr
              LEFT JOIN households h ON h.household_id = cr.household_id
              LEFT JOIN collection_schedule cs ON cs.schedule_id = cr.schedule_id
              $workerJoin
              $vehicleJoin
              ORDER BY cr.timestamp DESC, cr.collection_id DESC
              LIMIT $limit";

    $result = mysqli_query($con, $query);

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $area = (string)($row['area'] ?? '');
        if ($area === '' && isset($row['district'])) {
            $area = (string)$row['district'];
        }

        if ($area === '') {
            $area = 'Unknown area';
        }

        $rows[] = [
            'collection_id' => (int)$row['collection_id'],
            'status' => (string)$row['status'],
            'timestamp' => (string)$row['timestamp'],
            'household_name' => (string)($row['household_name'] ?? 'Unknown household'),
            'area' => $area,
            'worker_name' => (string)($row['worker_name'] ?? ''),
            'vehicle_number' => (string)($row['vehicle_number'] ?? ''),
        ];
    }

    return $rows;
}

function get_assignable_pending_complaints(mysqli $con, int $limit = 40): array
{
    $limit = max(1, $limit);

    $hasComplaintHouseholdId = table_column_exists($con, 'complaints', 'household_id');
    $hasStatus = table_column_exists($con, 'complaints', 'status');
    $hasDistrict = table_column_exists($con, 'complaints', 'district');
    $hasArea = table_column_exists($con, 'complaints', 'area');
    $hasDate = table_column_exists($con, 'complaints', 'complaint_date');
    $hasNic = table_column_exists($con, 'complaints', 'household_nic');
    $hasName = table_column_exists($con, 'complaints', 'household_name');
    $hasText = table_column_exists($con, 'complaints', 'complaint_text');

    $hasHouseholdNic = table_column_exists($con, 'households', 'nic');
    $hasHouseholdName = table_column_exists($con, 'households', 'name');
    $hasHouseholdArea = table_column_exists($con, 'households', 'area');
    $hasHouseholdDistrict = table_column_exists($con, 'households', 'district');

    $statusExpr = $hasStatus ? 'c.status' : "'Pending'";
    $districtExpr = $hasDistrict ? 'c.district' : "''";
    $areaExpr = $hasArea ? 'c.area' : "''";
    $dateExpr = $hasDate ? 'c.complaint_date' : "''";
    $nameExpr = $hasName ? 'c.household_name' : "''";
    $textExpr = $hasText ? 'c.complaint_text' : "''";
    $nicExpr = $hasNic ? 'c.household_nic' : "''";

    $householdJoin = 'LEFT JOIN households h ON 1 = 0';
    if ($hasComplaintHouseholdId) {
        $householdJoin = 'LEFT JOIN households h ON h.household_id = c.household_id';
    } elseif ($hasNic && $hasHouseholdNic) {
        $householdJoin = 'LEFT JOIN households h ON h.nic = c.household_nic';
    } elseif ($hasName && $hasHouseholdName) {
        $householdJoin = 'LEFT JOIN households h ON h.name = c.household_name';
    }

    $resolvedHouseholdNameSelect = $hasHouseholdName
        ? "COALESCE(NULLIF($nameExpr, ''), h.name, '') AS resolved_household_name"
        : "$nameExpr AS resolved_household_name";

    $householdAreaSelect = $hasHouseholdArea ? 'h.area' : "'' AS household_area";
    $householdDistrictSelect = $hasHouseholdDistrict ? 'h.district' : "'' AS household_district";
    $complaintHouseholdIdSelect = $hasComplaintHouseholdId ? 'c.household_id AS complaint_household_id' : 'NULL AS complaint_household_id';

    $where = $hasStatus
        ? "WHERE LOWER(COALESCE(c.status, 'pending')) = 'pending'"
        : '';

    $orderBy = $hasDate ? 'c.complaint_date DESC, c.complaint_id DESC' : 'c.complaint_id DESC';

    $query = "SELECT c.complaint_id,
                     $statusExpr AS status,
                     $districtExpr AS district,
                     $areaExpr AS area,
                     $dateExpr AS complaint_date,
                     $resolvedHouseholdNameSelect,
                     $textExpr AS complaint_text,
                     $nicExpr AS household_nic,
                     $householdAreaSelect,
                     $householdDistrictSelect,
                     $complaintHouseholdIdSelect,
                     h.household_id
              FROM complaints c
              $householdJoin
              $where
              ORDER BY $orderBy
              LIMIT $limit";

    $result = mysqli_query($con, $query);
    if (!$result instanceof mysqli_result) {
        return [];
    }

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $district = trim((string)($row['district'] ?? ''));
        $area = trim((string)($row['area'] ?? ''));
        $householdArea = trim((string)($row['household_area'] ?? ''));
        $householdDistrict = trim((string)($row['household_district'] ?? ''));

        if ($area === '' && $householdArea !== '') {
            $area = $householdArea;
        }

        if ($district === '' && $householdDistrict !== '') {
            $district = $householdDistrict;
        }

        if ($district === '' && $area !== '') {
            $district = $area;
        }

        $householdName = trim((string)($row['resolved_household_name'] ?? ''));

        $rows[] = [
            'complaint_id' => (int)$row['complaint_id'],
            'status' => (string)($row['status'] ?? 'Pending'),
            'district' => $district,
            'area' => $area,
            'complaint_date' => (string)($row['complaint_date'] ?? ''),
            'household_name' => $householdName,
            'complaint_text' => (string)($row['complaint_text'] ?? ''),
            'household_nic' => (string)($row['household_nic'] ?? ''),
            'household_id' => isset($row['complaint_household_id']) && $row['complaint_household_id'] !== null
                ? (int)$row['complaint_household_id']
                : (isset($row['household_id']) ? (int)$row['household_id'] : 0),
        ];
    }

    return $rows;
}

function get_available_workers_by_district(mysqli $con): array
{
    $hasDistrict = table_column_exists($con, 'staff', 'district');
    $hasName = table_column_exists($con, 'staff', 'staff_name');
    $hasRole = table_column_exists($con, 'staff', 'role');
    $hasAvailability = table_column_exists($con, 'staff', 'availability_status');

    $districtSelect = $hasDistrict ? 'district' : "'' AS district";
    $nameSelect = $hasName ? 'staff_name' : "'' AS staff_name";
    $roleSelect = $hasRole ? 'role' : "'' AS role";
    $availabilityFilter = $hasAvailability
        ? "WHERE LOWER(COALESCE(availability_status, 'available')) = 'available'"
        : '';

    $query = "SELECT staff_id, $nameSelect, $roleSelect, $districtSelect
              FROM staff
              $availabilityFilter
              ORDER BY district ASC, staff_name ASC, staff_id ASC";

    $result = mysqli_query($con, $query);
    if (!$result instanceof mysqli_result) {
        return [];
    }

    $grouped = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $district = trim((string)($row['district'] ?? ''));
        if ($district === '') {
            $district = 'Unassigned';
        }

        if (!isset($grouped[$district])) {
            $grouped[$district] = [];
        }

        $grouped[$district][] = [
            'staff_id' => (int)$row['staff_id'],
            'staff_name' => (string)($row['staff_name'] ?? ''),
            'role' => (string)($row['role'] ?? ''),
            'district' => $district,
        ];
    }

    return $grouped;
}

function get_available_vehicles_by_district(mysqli $con): array
{
    $hasDistrict = table_column_exists($con, 'vehicles', 'district');
    $hasType = table_column_exists($con, 'vehicles', 'type');
    $statusFilter = "WHERE LOWER(COALESCE(status, 'active')) IN ('active', 'available')";

    $districtSelect = $hasDistrict ? 'district' : "'' AS district";
    $typeSelect = $hasType ? 'type' : "'' AS type";

    $query = "SELECT vehicle_id, vehicle_number, $typeSelect, $districtSelect
              FROM vehicles
              $statusFilter
              ORDER BY district ASC, vehicle_number ASC, vehicle_id ASC";

    $result = mysqli_query($con, $query);
    if (!$result instanceof mysqli_result) {
        return [];
    }

    $grouped = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $district = trim((string)($row['district'] ?? ''));
        if ($district === '') {
            $district = 'Unassigned';
        }

        if (!isset($grouped[$district])) {
            $grouped[$district] = [];
        }

        $grouped[$district][] = [
            'vehicle_id' => (int)$row['vehicle_id'],
            'vehicle_number' => (string)($row['vehicle_number'] ?? ''),
            'type' => (string)($row['type'] ?? ''),
            'district' => $district,
        ];
    }

    return $grouped;
}

function assign_resources_for_complaint(mysqli $con, int $complaintId, int $workerId, int $vehicleId): array
{
    if ($complaintId <= 0 || $workerId <= 0 || $vehicleId <= 0) {
        return [
            'ok' => false,
            'message' => 'Please select complaint, worker, and vehicle.',
        ];
    }

    mysqli_begin_transaction($con);

    try {
        $hasComplaintHouseholdId = table_column_exists($con, 'complaints', 'household_id');
        $hasComplaintHouseholdNic = table_column_exists($con, 'complaints', 'household_nic');
        $hasComplaintHouseholdName = table_column_exists($con, 'complaints', 'household_name');
        $hasComplaintDistrict = table_column_exists($con, 'complaints', 'district');
        $hasComplaintArea = table_column_exists($con, 'complaints', 'area');
        $hasComplaintStatus = table_column_exists($con, 'complaints', 'status');

        $complaintHouseholdIdExpr = $hasComplaintHouseholdId ? 'household_id' : 'NULL AS household_id';
        $complaintHouseholdNicExpr = $hasComplaintHouseholdNic ? 'household_nic' : "'' AS household_nic";
        $complaintHouseholdNameExpr = $hasComplaintHouseholdName ? 'household_name' : "'' AS household_name";
        $complaintDistrictExpr = $hasComplaintDistrict ? 'district' : "'' AS district";
        $complaintAreaExpr = $hasComplaintArea ? 'area' : "'' AS area";
        $complaintStatusExpr = $hasComplaintStatus ? 'status' : "'Pending' AS status";

        $complaintSql = "SELECT complaint_id,
                                $complaintHouseholdIdExpr,
                                $complaintHouseholdNicExpr,
                                $complaintHouseholdNameExpr,
                                $complaintDistrictExpr,
                                $complaintAreaExpr,
                                $complaintStatusExpr
                         FROM complaints
                         WHERE complaint_id = ?
                         LIMIT 1";
        $complaintStmt = mysqli_prepare($con, $complaintSql);
        if (!$complaintStmt) {
            throw new RuntimeException('Could not read complaint details.');
        }

        mysqli_stmt_bind_param($complaintStmt, 'i', $complaintId);
        mysqli_stmt_execute($complaintStmt);
        $complaintResult = mysqli_stmt_get_result($complaintStmt);
        $complaint = $complaintResult ? mysqli_fetch_assoc($complaintResult) : null;

        if (!$complaint) {
            throw new RuntimeException('Complaint was not found.');
        }

        $complaintStatus = strtolower(trim((string)($complaint['status'] ?? 'pending')));
        if ($complaintStatus !== 'pending') {
            throw new RuntimeException('Only pending complaints can be assigned.');
        }

        $district = trim((string)($complaint['district'] ?? ''));
        if ($district === '') {
            $district = trim((string)($complaint['area'] ?? ''));
        }

        if ($district === '') {
            $householdArea = '';
            $householdDistrict = '';
            $householdName = trim((string)($complaint['household_name'] ?? ''));

            $hasHouseholdArea = table_column_exists($con, 'households', 'area');
            $hasHouseholdDistrict = table_column_exists($con, 'households', 'district');
            $hasHouseholdName = table_column_exists($con, 'households', 'name');
            $hasHouseholdNic = table_column_exists($con, 'households', 'nic');

            $householdLocationColumns = [];
            if ($hasHouseholdArea) {
                $householdLocationColumns[] = 'area';
            }
            if ($hasHouseholdDistrict) {
                $householdLocationColumns[] = 'district';
            }
            $householdLocationSelect = implode(', ', $householdLocationColumns);

            if ($householdName !== '' && $hasHouseholdName && $householdLocationSelect !== '') {
                $fallbackStmt = mysqli_prepare($con, "SELECT $householdLocationSelect FROM households WHERE name = ? LIMIT 1");
                if ($fallbackStmt) {
                    mysqli_stmt_bind_param($fallbackStmt, 's', $householdName);
                    mysqli_stmt_execute($fallbackStmt);
                    $fallbackResult = mysqli_stmt_get_result($fallbackStmt);
                    $fallbackRow = $fallbackResult ? mysqli_fetch_assoc($fallbackResult) : null;
                    if ($fallbackRow) {
                        if ($hasHouseholdArea) {
                            $householdArea = trim((string)($fallbackRow['area'] ?? ''));
                        }
                        if ($hasHouseholdDistrict) {
                            $householdDistrict = trim((string)($fallbackRow['district'] ?? ''));
                        }
                    }
                }
            }

            if ($district === '' && $householdDistrict !== '') {
                $district = $householdDistrict;
            }

            if ($district === '' && $householdArea !== '') {
                $district = $householdArea;
            }

            if ($district === '' && $hasHouseholdNic) {
                $householdNicForDistrict = trim((string)($complaint['household_nic'] ?? ''));
                if ($householdNicForDistrict !== '' && $householdLocationSelect !== '') {
                    $fallbackStmt = mysqli_prepare($con, "SELECT $householdLocationSelect FROM households WHERE nic = ? LIMIT 1");
                    if ($fallbackStmt) {
                        mysqli_stmt_bind_param($fallbackStmt, 's', $householdNicForDistrict);
                        mysqli_stmt_execute($fallbackStmt);
                        $fallbackResult = mysqli_stmt_get_result($fallbackStmt);
                        $fallbackRow = $fallbackResult ? mysqli_fetch_assoc($fallbackResult) : null;
                        if ($fallbackRow) {
                            $district = trim((string)($fallbackRow['district'] ?? ''));
                            if ($district === '') {
                                $district = trim((string)($fallbackRow['area'] ?? ''));
                            }
                        }
                    }
                }
            }

            if ($district === '') {
                throw new RuntimeException('Complaint district is missing.');
            }
        }

        $workerSql = "SELECT staff_id, staff_name, district, availability_status
                      FROM staff
                      WHERE staff_id = ?
                      LIMIT 1";
        $workerStmt = mysqli_prepare($con, $workerSql);
        if (!$workerStmt) {
            throw new RuntimeException('Could not read worker details.');
        }

        mysqli_stmt_bind_param($workerStmt, 'i', $workerId);
        mysqli_stmt_execute($workerStmt);
        $workerResult = mysqli_stmt_get_result($workerStmt);
        $worker = $workerResult ? mysqli_fetch_assoc($workerResult) : null;

        if (!$worker) {
            throw new RuntimeException('Selected worker was not found.');
        }

        $workerStatus = strtolower(trim((string)($worker['availability_status'] ?? 'available')));
        if ($workerStatus !== 'available') {
            throw new RuntimeException('Selected worker is not currently available.');
        }

        $workerDistrict = trim((string)($worker['district'] ?? ''));
        if ($workerDistrict !== '' && strtolower($workerDistrict) !== strtolower($district)) {
            throw new RuntimeException('Selected worker is not in the same district as the complaint.');
        }

        $vehicleSql = "SELECT vehicle_id, district, status
                       FROM vehicles
                       WHERE vehicle_id = ?
                       LIMIT 1";
        $vehicleStmt = mysqli_prepare($con, $vehicleSql);
        if (!$vehicleStmt) {
            throw new RuntimeException('Could not read vehicle details.');
        }

        mysqli_stmt_bind_param($vehicleStmt, 'i', $vehicleId);
        mysqli_stmt_execute($vehicleStmt);
        $vehicleResult = mysqli_stmt_get_result($vehicleStmt);
        $vehicle = $vehicleResult ? mysqli_fetch_assoc($vehicleResult) : null;

        if (!$vehicle) {
            throw new RuntimeException('Selected vehicle was not found.');
        }

        $vehicleStatus = strtolower(trim((string)($vehicle['status'] ?? 'available')));
        if (!in_array($vehicleStatus, ['available', 'active'], true)) {
            throw new RuntimeException('Selected vehicle is not currently available.');
        }

        $vehicleDistrict = trim((string)($vehicle['district'] ?? ''));
        if ($vehicleDistrict !== '' && strtolower($vehicleDistrict) !== strtolower($district)) {
            throw new RuntimeException('Selected vehicle is not in the same district as the complaint.');
        }

        $householdId = isset($complaint['household_id']) && $complaint['household_id'] !== null
            ? (int)$complaint['household_id']
            : null;
        $hasHouseholdNic = table_column_exists($con, 'households', 'nic');
        $hasHouseholdName = table_column_exists($con, 'households', 'name');
        $householdNic = trim((string)($complaint['household_nic'] ?? ''));
        if ($householdNic !== '' && $hasHouseholdNic) {
            $householdStmt = mysqli_prepare($con, 'SELECT household_id FROM households WHERE nic = ? LIMIT 1');
            if ($householdStmt) {
                mysqli_stmt_bind_param($householdStmt, 's', $householdNic);
                mysqli_stmt_execute($householdStmt);
                $householdResult = mysqli_stmt_get_result($householdStmt);
                $household = $householdResult ? mysqli_fetch_assoc($householdResult) : null;
                if ($household && isset($household['household_id'])) {
                    $householdId = (int)$household['household_id'];
                }
            }
        }

        if ($householdId === null && $hasHouseholdName) {
            $householdName = trim((string)($complaint['household_name'] ?? ''));
            if ($householdName !== '') {
                $householdStmt = mysqli_prepare($con, 'SELECT household_id FROM households WHERE name = ? LIMIT 1');
                if ($householdStmt) {
                    mysqli_stmt_bind_param($householdStmt, 's', $householdName);
                    mysqli_stmt_execute($householdStmt);
                    $householdResult = mysqli_stmt_get_result($householdStmt);
                    $household = $householdResult ? mysqli_fetch_assoc($householdResult) : null;
                    if ($household && isset($household['household_id'])) {
                        $householdId = (int)$household['household_id'];
                    }
                }
            }
        }

        $recordStatus = 'Assigned';
        if ($householdId !== null) {
            $recordSql = 'INSERT INTO collection_records (household_id, schedule_id, status, timestamp, assigned_worker_id, vehicle_id, complaint_id, district)
                          VALUES (?, NULL, ?, NOW(), ?, ?, ?, ?)';
            $recordStmt = mysqli_prepare($con, $recordSql);
            if (!$recordStmt) {
                throw new RuntimeException('Could not create collection record.');
            }

            mysqli_stmt_bind_param(
                $recordStmt,
                'isiiis',
                $householdId,
                $recordStatus,
                $workerId,
                $vehicleId,
                $complaintId,
                $district
            );
            mysqli_stmt_execute($recordStmt);
        } else {
            $recordSql = 'INSERT INTO collection_records (household_id, schedule_id, status, timestamp, assigned_worker_id, vehicle_id, complaint_id, district)
                          VALUES (NULL, NULL, ?, NOW(), ?, ?, ?, ?)';
            $recordStmt = mysqli_prepare($con, $recordSql);
            if (!$recordStmt) {
                throw new RuntimeException('Could not create collection record.');
            }

            mysqli_stmt_bind_param(
                $recordStmt,
                'siiis',
                $recordStatus,
                $workerId,
                $vehicleId,
                $complaintId,
                $district
            );
            mysqli_stmt_execute($recordStmt);
        }

        $complaintUpdateStmt = mysqli_prepare($con, "UPDATE complaints SET status = 'In Progress' WHERE complaint_id = ?");
        if (!$complaintUpdateStmt) {
            throw new RuntimeException('Could not update complaint status.');
        }

        mysqli_stmt_bind_param($complaintUpdateStmt, 'i', $complaintId);
        mysqli_stmt_execute($complaintUpdateStmt);

        $workerUpdateStmt = mysqli_prepare($con, "UPDATE staff SET availability_status = 'Assigned' WHERE staff_id = ?");
        if (!$workerUpdateStmt) {
            throw new RuntimeException('Could not update worker availability.');
        }

        mysqli_stmt_bind_param($workerUpdateStmt, 'i', $workerId);
        mysqli_stmt_execute($workerUpdateStmt);

        $vehicleUpdateStmt = mysqli_prepare($con, "UPDATE vehicles SET status = 'On Route' WHERE vehicle_id = ?");
        if (!$vehicleUpdateStmt) {
            throw new RuntimeException('Could not update vehicle status.');
        }

        mysqli_stmt_bind_param($vehicleUpdateStmt, 'i', $vehicleId);
        mysqli_stmt_execute($vehicleUpdateStmt);

        mysqli_commit($con);

        return [
            'ok' => true,
            'message' => 'Worker and vehicle assigned successfully. Collection record created.',
        ];
    } catch (Throwable $exception) {
        mysqli_rollback($con);

        return [
            'ok' => false,
            'message' => $exception->getMessage(),
        ];
    }
}
