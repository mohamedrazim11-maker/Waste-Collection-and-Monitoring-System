<?php

declare(strict_types=1);

require_once __DIR__ . '/../conn.php';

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

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = [
            'status' => (string)$row['status_label'],
            'total' => (int)$row['total'],
        ];
    }

    return $rows;
}

function get_recent_complaints(mysqli $con, int $limit = 6): array
{
    $limit = max(1, $limit);
    $query = "SELECT c.complaint_id, c.description, c.complaint_date, c.status, h.name AS household_name, h.area
              FROM complaints c
              LEFT JOIN households h ON h.household_id = c.household_id
              ORDER BY c.complaint_date DESC, c.complaint_id DESC
              LIMIT $limit";

    $result = mysqli_query($con, $query);

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = [
            'complaint_id' => (int)$row['complaint_id'],
            'description' => (string)$row['description'],
            'complaint_date' => (string)$row['complaint_date'],
            'status' => (string)$row['status'],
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
    $query = "SELECT cr.collection_id, cr.status, cr.timestamp, h.name AS household_name, cs.area
              FROM collection_records cr
              LEFT JOIN households h ON h.household_id = cr.household_id
              LEFT JOIN collection_schedule cs ON cs.schedule_id = cr.schedule_id
              ORDER BY cr.timestamp DESC, cr.collection_id DESC
              LIMIT $limit";

    $result = mysqli_query($con, $query);

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = [
            'collection_id' => (int)$row['collection_id'],
            'status' => (string)$row['status'],
            'timestamp' => (string)$row['timestamp'],
            'household_name' => (string)($row['household_name'] ?? 'Unknown household'),
            'area' => (string)($row['area'] ?? 'Unknown area'),
        ];
    }

    return $rows;
}
