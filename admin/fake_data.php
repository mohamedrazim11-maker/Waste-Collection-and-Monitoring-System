<?php
/**
 * Fake Data Loader
 * Inserts sample data into all waste management tables for testing.
 * Run this once after sql_quary.php has created the database and tables.
 */

include "../conn.php";

mysqli_select_db($con, "waste_managment");

$results = [];

function runInsert($con, $sql, $label) {
    global $results;
    if (mysqli_query($con, $sql)) {
        $results[] = ['ok', "✅ $label inserted successfully."];
    } else {
        $err = mysqli_error($con);
        // Ignore duplicate entry errors gracefully
        if (strpos($err, 'Duplicate entry') !== false) {
            $results[] = ['warn', "⚠️ $label already exists (skipped)."];
        } else {
            $results[] = ['err', "❌ $label error: $err"];
        }
    }
}

// ── Households ───────────────────────────────────────────────────────────────
$households = [
    ["Mohamed Rizwan",    "12, Main Street, Colombo 03",         "0771234001", "Colombo"],
    ["Priya Navaratnam",  "45, Temple Road, Kurunegala",         "0772345002", "Kurunegala"],
    ["Suresh Fernando",   "7, Galle Road, Kalutara",             "0773456003", "Kalutara"],
    ["Fathima Noor",      "89, Beach Avenue, Puttalam",          "0774567004", "Puttalam"],
    ["Amara Silva",       "23, Hill Lane, Hambantota",           "0775678005", "Hambantota"],
    ["Nimal Perera",      "56, Fort Street, Galle",              "0776789006", "Galle"],
    ["Dilshan Wickrama",  "34, Lotus Road, Colombo 07",          "0777890007", "Colombo"],
    ["Ruwanika Gunawardhana","9, Kandy Road, Kurunegala",        "0778901008", "Kurunegala"],
    ["Shantha Jayaweera", "78, Sea View, Kalutara",              "0779012009", "Kalutara"],
    ["Azeez Mohaideen",   "3, Old Road, Puttalam",               "0770123010", "Puttalam"],
];

foreach ($households as $h) {
    $n = mysqli_real_escape_string($con, $h[0]);
    $a = mysqli_real_escape_string($con, $h[1]);
    $p = mysqli_real_escape_string($con, $h[2]);
    $r = mysqli_real_escape_string($con, $h[3]);
    runInsert($con,
        "INSERT INTO households (name, address, phone, area) VALUES ('$n','$a','$p','$r')",
        "Household: $h[0]"
    );
}

// ── Vehicles ─────────────────────────────────────────────────────────────────
$vehicles = [
    ["WP-TRUCK-001", "Compactor Truck",   3000, "Active"],
    ["CP-TRUCK-002", "Mini Truck",        1500, "Active"],
    ["NW-TRUCK-003", "Large Truck",       5000, "Maintenance"],
    ["SP-TRUCK-004", "Compactor Truck",   3500, "Active"],
    ["SB-TRUCK-005", "Mini Truck",        1200, "Inactive"],
];

foreach ($vehicles as $v) {
    $vn = mysqli_real_escape_string($con, $v[0]);
    $vt = mysqli_real_escape_string($con, $v[1]);
    $vc = (int)$v[2];
    $vs = mysqli_real_escape_string($con, $v[3]);
    runInsert($con,
        "INSERT INTO vehicles (vehicle_number, type, capacity, status) VALUES ('$vn','$vt',$vc,'$vs')",
        "Vehicle: $v[0]"
    );
}

// ── Staff ─────────────────────────────────────────────────────────────────────
$staff = [
    ["Kasun Bandara",    "Driver",     "0711223344"],
    ["Lalith Kumara",    "Collector",  "0722334455"],
    ["Saman Rathnayake", "Driver",     "0733445566"],
    ["Nirosha Perera",   "Supervisor", "0744556677"],
    ["Ajith Fernando",   "Collector",  "0755667788"],
    ["Buddhika Madusanka","Driver",    "0766778899"],
    ["Chamari Wickrama", "Collector",  "0777889900"],
    ["Thilina Jayasena", "Supervisor", "0788990011"],
];

foreach ($staff as $s) {
    $sn = mysqli_real_escape_string($con, $s[0]);
    $sr = mysqli_real_escape_string($con, $s[1]);
    $sp = mysqli_real_escape_string($con, $s[2]);
    runInsert($con,
        "INSERT INTO staff (staff_name, role, phone) VALUES ('$sn','$sr','$sp')",
        "Staff: $s[0]"
    );
}

// ── Collection Schedules ──────────────────────────────────────────────────────
// Fetch actual vehicle IDs from DB to use as foreign keys
$vidResult = mysqli_query($con, "SELECT vehicle_id FROM vehicles ORDER BY vehicle_id LIMIT 5");
$vids = [];
while ($row = mysqli_fetch_assoc($vidResult)) {
    $vids[] = $row['vehicle_id'];
}

if (count($vids) > 0) {
    $schedules = [
        ["Colombo",     "2026-04-15", "07:00:00", 0],
        ["Kurunegala",  "2026-04-16", "08:00:00", 1],
        ["Kalutara",    "2026-04-17", "07:30:00", 2],
        ["Puttalam",    "2026-04-18", "09:00:00", 3],
        ["Hambantota",  "2026-04-19", "08:30:00", 0],
        ["Galle",       "2026-04-20", "07:00:00", 1],
        ["Colombo",     "2026-04-22", "07:00:00", 2],
        ["Kurunegala",  "2026-04-23", "08:00:00", 3],
        ["Kalutara",    "2026-04-24", "07:30:00", 0],
        ["Puttalam",    "2026-04-25", "09:00:00", 1],
    ];

    foreach ($schedules as $sc) {
        $area  = mysqli_real_escape_string($con, $sc[0]);
        $date  = $sc[1];
        $time  = $sc[2];
        $vid   = $vids[$sc[3] % count($vids)];
        runInsert($con,
            "INSERT INTO collection_schedule (area, collection_date, collection_time, vehicle_id) VALUES ('$area','$date','$time',$vid)",
            "Schedule: $sc[0] on $sc[1]"
        );
    }
} else {
    $results[] = ['warn', "⚠️ Schedules skipped — no vehicles found. Insert vehicles first."];
}

// ── Collection Records ────────────────────────────────────────────────────────
// Fetch actual household and schedule IDs
$hidResult = mysqli_query($con, "SELECT household_id FROM households ORDER BY household_id LIMIT 10");
$hids = [];
while ($row = mysqli_fetch_assoc($hidResult)) {
    $hids[] = $row['household_id'];
}

$sidResult = mysqli_query($con, "SELECT schedule_id FROM collection_schedule ORDER BY schedule_id LIMIT 10");
$sids = [];
while ($row = mysqli_fetch_assoc($sidResult)) {
    $sids[] = $row['schedule_id'];
}

if (count($hids) > 0 && count($sids) > 0) {
    $recordData = [
        [0, 0, "Collected",  "2026-04-10 08:05:00"],
        [1, 1, "Collected",  "2026-04-10 09:15:00"],
        [2, 2, "Missed",     "2026-04-10 10:00:00"],
        [3, 3, "Pending",    "2026-04-11 07:45:00"],
        [4, 4, "Collected",  "2026-04-11 08:30:00"],
        [5, 5, "Collected",  "2026-04-12 09:00:00"],
        [6, 6, "Pending",    "2026-04-12 10:20:00"],
        [7, 7, "Missed",     "2026-04-13 07:50:00"],
        [8, 8, "Collected",  "2026-04-13 08:45:00"],
        [9, 9, "Collected",  "2026-04-14 09:30:00"],
        [0, 2, "Collected",  "2026-04-14 10:10:00"],
        [2, 4, "Pending",    "2026-04-15 07:00:00"],
        [4, 6, "Missed",     "2026-04-15 08:20:00"],
        [6, 8, "Collected",  "2026-04-16 09:00:00"],
        [8, 0, "Collected",  "2026-04-16 10:30:00"],
    ];

    foreach ($recordData as $rec) {
        $hid    = $hids[$rec[0] % count($hids)];
        $sid    = $sids[$rec[1] % count($sids)];
        $status = mysqli_real_escape_string($con, $rec[2]);
        $ts     = $rec[3];
        runInsert($con,
            "INSERT INTO collection_records (household_id, schedule_id, status, timestamp) VALUES ($hid,$sid,'$status','$ts')",
            "Record: household $hid, schedule $sid"
        );
    }
} else {
    $results[] = ['warn', "⚠️ Collection records skipped — households or schedules missing."];
}

// ── Complaints ────────────────────────────────────────────────────────────────
if (count($hids) > 0) {
    $complaints = [
        [0, "Waste not collected for 3 days in our area.",           "2026-04-05", "Open"],
        [1, "Garbage truck came late and left without full pickup.",  "2026-04-06", "In Progress"],
        [2, "Bin is overflowing near Temple Road junction.",          "2026-04-07", "Open"],
        [3, "Workers left waste scattered on the road.",              "2026-04-07", "Resolved"],
        [4, "No collection service last Tuesday.",                    "2026-04-08", "Open"],
        [5, "Requesting additional pickup twice per week.",           "2026-04-08", "In Progress"],
        [6, "Bin damaged by the collection vehicle.",                 "2026-04-09", "Open"],
        [7, "Foul smell from uncollected organic waste.",             "2026-04-09", "Resolved"],
    ];

    foreach ($complaints as $c) {
        $hid  = $hids[$c[0] % count($hids)];
        $desc = mysqli_real_escape_string($con, $c[1]);
        $date = $c[2];
        $stat = mysqli_real_escape_string($con, $c[3]);
        runInsert($con,
            "INSERT INTO complaints (household_id, description, complaint_date, status) VALUES ($hid,'$desc','$date','$stat')",
            "Complaint: $c[1]"
        );
    }
} else {
    $results[] = ['warn', "⚠️ Complaints skipped — no households found."];
}

mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fake Data Loader | Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
  body{background:#f0f4f0;display:flex;justify-content:center;align-items:flex-start;padding:40px 20px;min-height:100vh;}
  .card{background:#fff;border-radius:16px;padding:36px;width:100%;max-width:680px;box-shadow:0 8px 32px rgba(0,0,0,.1);}
  h2{color:#1a3d1f;font-size:20px;margin-bottom:6px;}
  .sub{color:#888;font-size:13px;margin-bottom:24px;}
  .result{padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:8px;}
  .result.ok  {background:#edf7ed;color:#1a5c1c;border-left:4px solid #2eb032;}
  .result.warn{background:#fff8e1;color:#a84300;border-left:4px solid #f39c12;}
  .result.err {background:#fdeaea;color:#c0392b;border-left:4px solid #e74c3c;}
  .btn{display:inline-block;margin-top:22px;padding:12px 28px;background:#2eb032;color:#fff;text-decoration:none;border-radius:10px;font-weight:700;font-size:14px;letter-spacing:.5px;transition:background .2s;}
  .btn:hover{background:#259c29;}
  .btn-gray{background:#888;margin-left:10px;}
  .btn-gray:hover{background:#666;}
</style>
</head>
<body>
<div class="card">
  <h2>📦 Fake Data Loader</h2>
  <p class="sub">Inserting sample data into all waste management tables&hellip;</p>
  <?php foreach ($results as $r): ?>
    <div class="result <?= $r[0] ?>"><?= htmlspecialchars($r[1]) ?></div>
  <?php endforeach; ?>
  <br>
  <a href="dashboard.php" class="btn">← Go to Dashboard</a>
  <a href="fake_data.php" class="btn btn-gray">↺ Run Again</a>
</div>
</body>
</html>
