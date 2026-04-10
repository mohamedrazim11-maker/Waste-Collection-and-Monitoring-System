<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

include "../conn.php";
$dbSelected = @mysqli_select_db($con, "waste_managment");

$view = $_GET['view'] ?? 'overview';
$adminUser = htmlspecialchars($_SESSION['admin_username'] ?? 'Admin');

// ── Handle complaint status update ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_complaint'])) {
    $cid    = (int)($_POST['complaint_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $allowed = ['Open', 'In Progress', 'Resolved'];
    if ($cid > 0 && in_array($status, $allowed)) {
        $stmt = mysqli_prepare($con, "UPDATE complaints SET status=? WHERE complaint_id=?");
        mysqli_stmt_bind_param($stmt, "si", $status, $cid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: dashboard.php?view=complaints&msg=updated");
    exit();
}

// ── Fetch stats ───────────────────────────────────────────────────────────────
function fetchCount($con, $table, $where = '') {
    $sql = "SELECT COUNT(*) AS c FROM `$table`" . ($where ? " WHERE $where" : "");
    $r = mysqli_query($con, $sql);
    if (!$r) return 0;
    return (int)mysqli_fetch_assoc($r)['c'];
}

$stats = [];
if ($dbSelected) {
    $stats['households']        = fetchCount($con, 'households');
    $stats['vehicles']          = fetchCount($con, 'vehicles');
    $stats['staff']             = fetchCount($con, 'staff');
    $stats['schedules']         = fetchCount($con, 'collection_schedule');
    $stats['records']           = fetchCount($con, 'collection_records');
    $stats['complaints']        = fetchCount($con, 'complaints');
    $stats['open_complaints']   = fetchCount($con, 'complaints', "status='Open'");
    $stats['active_vehicles']   = fetchCount($con, 'vehicles', "status='Active'");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Municipal Waste Management System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ── Reset & base ─────────────────────────────────────────── */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f0f4f0;display:flex;min-height:100vh;}

/* ── Sidebar ──────────────────────────────────────────────── */
.sidebar{
  width:240px;min-height:100vh;background:#1a3d1f;
  display:flex;flex-direction:column;
  position:fixed;top:0;left:0;z-index:100;
  box-shadow:3px 0 16px rgba(0,0,0,.3);
}
.sidebar-brand{
  padding:24px 20px 20px;
  display:flex;align-items:center;gap:10px;
  border-bottom:1px solid rgba(255,255,255,.08);
}
.sidebar-brand img{width:42px;border-radius:10px;}
.sidebar-brand-text .s-name{font-size:12px;font-weight:800;color:#2eb032;letter-spacing:1.5px;}
.sidebar-brand-text .s-sub{font-size:9px;color:#aaa;letter-spacing:2px;}
nav{flex:1;padding:14px 0;}
nav a{
  display:flex;align-items:center;gap:12px;
  padding:12px 22px;color:#cde8ce;font-size:13px;font-weight:500;
  text-decoration:none;transition:all .2s;border-left:3px solid transparent;
}
nav a:hover{background:rgba(46,176,50,.12);color:#fff;border-left-color:#2eb032;}
nav a.active{background:rgba(46,176,50,.18);color:#fff;border-left-color:#2eb032;font-weight:600;}
nav a .nav-icon{font-size:16px;width:20px;text-align:center;}
.sidebar-footer{
  padding:16px 20px;border-top:1px solid rgba(255,255,255,.08);
  font-size:12px;color:#888;
}
.sidebar-footer span{display:block;color:#cde8ce;font-weight:600;}

/* ── Main wrapper ─────────────────────────────────────────── */
.main-wrapper{margin-left:240px;flex:1;display:flex;flex-direction:column;min-height:100vh;}

/* ── Topbar ───────────────────────────────────────────────── */
.topbar{
  background:#fff;padding:0 28px;height:62px;
  display:flex;align-items:center;justify-content:space-between;
  box-shadow:0 2px 8px rgba(0,0,0,.07);position:sticky;top:0;z-index:50;
}
.topbar-left .page-title{font-size:17px;font-weight:700;color:#1a3d1f;}
.topbar-left .breadcrumb{font-size:11px;color:#999;}
.topbar-right{display:flex;align-items:center;gap:14px;}
.admin-badge{
  background:#edf7ed;color:#1a3d1f;border-radius:20px;
  padding:6px 14px;font-size:12px;font-weight:600;
}
.logout-btn{
  background:#e74c3c;color:#fff;border:none;border-radius:8px;
  padding:8px 16px;font-size:12px;font-weight:700;cursor:pointer;
  text-decoration:none;letter-spacing:.5px;transition:background .2s;
}
.logout-btn:hover{background:#c0392b;}

/* ── Content ──────────────────────────────────────────────── */
.content{padding:28px;flex:1;}

/* ── Alert banner ─────────────────────────────────────────── */
.alert{
  background:#edf7ed;border:1px solid #a8d5a9;border-radius:10px;
  padding:12px 16px;margin-bottom:20px;color:#1a5c1c;font-size:13px;
}

/* ── Stats grid ───────────────────────────────────────────── */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:28px;}
.stat-card{
  background:#fff;border-radius:14px;padding:22px 20px;
  box-shadow:0 2px 12px rgba(0,0,0,.06);
  display:flex;align-items:center;gap:16px;
}
.stat-icon{
  width:52px;height:52px;border-radius:12px;
  display:flex;align-items:center;justify-content:center;font-size:22px;
}
.stat-icon.green{background:#edf7ed;}
.stat-icon.blue{background:#e8f4fd;}
.stat-icon.orange{background:#fff4e6;}
.stat-icon.red{background:#fdeaea;}
.stat-info .stat-val{font-size:26px;font-weight:800;color:#1a1a1a;line-height:1;}
.stat-info .stat-lbl{font-size:11px;color:#999;margin-top:4px;font-weight:500;}

/* ── Section header ───────────────────────────────────────── */
.section-header{
  display:flex;align-items:center;justify-content:space-between;
  margin-bottom:16px;
}
.section-title{font-size:16px;font-weight:700;color:#1a3d1f;}

/* ── Table card ───────────────────────────────────────────── */
.table-card{background:#fff;border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.06);overflow:hidden;}
.table-scroll{overflow-x:auto;}
table{width:100%;border-collapse:collapse;}
thead tr{background:#1a3d1f;}
thead th{color:#cde8ce;padding:13px 16px;font-size:12px;font-weight:600;text-align:left;letter-spacing:.4px;}
tbody tr{border-bottom:1px solid #f0f4f0;transition:background .15s;}
tbody tr:hover{background:#f7fbf7;}
tbody td{padding:12px 16px;font-size:13px;color:#333;}

/* ── Status badges ────────────────────────────────────────── */
.badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;}
.badge-green{background:#edf7ed;color:#1a5c1c;}
.badge-orange{background:#fff4e6;color:#a84300;}
.badge-red{background:#fdeaea;color:#c0392b;}
.badge-blue{background:#e8f4fd;color:#1565c0;}
.badge-gray{background:#f0f0f0;color:#555;}

/* ── Two-col grid ─────────────────────────────────────────── */
.two-col{display:grid;grid-template-columns:1fr 1fr;gap:20px;}

/* ── Complaint status form ────────────────────────────────── */
.status-select{
  padding:5px 8px;border:1px solid #ddd;border-radius:6px;
  font-size:12px;font-family:'Poppins',sans-serif;cursor:pointer;
}
.update-btn{
  background:#2eb032;color:#fff;border:none;border-radius:6px;
  padding:5px 10px;font-size:11px;font-weight:700;cursor:pointer;
  margin-left:4px;transition:background .2s;
}
.update-btn:hover{background:#259c29;}

/* ── Responsive ───────────────────────────────────────────── */
@media(max-width:1024px){
  .stats-grid{grid-template-columns:repeat(2,1fr);}
  .two-col{grid-template-columns:1fr;}
}
@media(max-width:768px){
  .sidebar{width:200px;}
  .main-wrapper{margin-left:200px;}
  .stats-grid{grid-template-columns:1fr 1fr;}
}
</style>
</head>
<body>

<!-- ── Sidebar ─────────────────────────────────────────────────── -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <img src="../assets/logo.png" alt="Logo">
    <div class="sidebar-brand-text">
      <div class="s-name">MUNI WASTE</div>
      <div class="s-sub">ADMIN PANEL</div>
    </div>
  </div>
  <nav>
    <a href="?view=overview"       class="<?= $view==='overview'   ? 'active':'' ?>"><span class="nav-icon">📊</span> Overview</a>
    <a href="?view=households"     class="<?= $view==='households' ? 'active':'' ?>"><span class="nav-icon">🏠</span> Households</a>
    <a href="?view=vehicles"       class="<?= $view==='vehicles'   ? 'active':'' ?>"><span class="nav-icon">🚛</span> Vehicles</a>
    <a href="?view=staff"          class="<?= $view==='staff'      ? 'active':'' ?>"><span class="nav-icon">👷</span> Staff</a>
    <a href="?view=schedules"      class="<?= $view==='schedules'  ? 'active':'' ?>"><span class="nav-icon">📅</span> Schedules</a>
    <a href="?view=records"        class="<?= $view==='records'    ? 'active':'' ?>"><span class="nav-icon">📋</span> Collection Records</a>
    <a href="?view=complaints"     class="<?= $view==='complaints' ? 'active':'' ?>"><span class="nav-icon">📣</span> Complaints</a>
    <a href="?view=citizens"       class="<?= $view==='citizens'   ? 'active':'' ?>"><span class="nav-icon">👤</span> Citizens</a>
  </nav>
  <div class="sidebar-footer">
    Logged in as<br><span><?= $adminUser ?></span>
  </div>
</aside>

<!-- ── Main wrapper ────────────────────────────────────────────── -->
<div class="main-wrapper">

  <!-- Topbar -->
  <div class="topbar">
    <div class="topbar-left">
      <?php
      $titles = [
        'overview'   => ['Overview', 'Home / Dashboard Overview'],
        'households' => ['Households', 'Home / Households'],
        'vehicles'   => ['Vehicles', 'Home / Vehicles'],
        'staff'      => ['Staff', 'Home / Staff'],
        'schedules'  => ['Schedules', 'Home / Collection Schedules'],
        'records'    => ['Collection Records', 'Home / Collection Records'],
        'complaints' => ['Complaints', 'Home / Complaints'],
        'citizens'   => ['Citizens', 'Home / Citizens'],
      ];
      $t = $titles[$view] ?? ['Dashboard', 'Home'];
      ?>
      <div class="page-title"><?= $t[0] ?></div>
      <div class="breadcrumb"><?= $t[1] ?></div>
    </div>
    <div class="topbar-right">
      <div class="admin-badge">👤 <?= $adminUser ?></div>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </div>

  <!-- Content -->
  <div class="content">
  <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
    <div class="alert">✅ Complaint status updated successfully.</div>
  <?php endif; ?>

  <?php if (!$dbSelected): ?>
    <div style="background:#fdeaea;border:1px solid #e74c3c;border-radius:10px;padding:20px;color:#c0392b;">
      <strong>⚠️ Database not connected.</strong> Please run <code>sql_quary.php</code> first to set up the database and tables.
    </div>
  <?php elseif ($view === 'overview'): ?>
    <!-- ═══════════════ OVERVIEW ═══════════════ -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon green">🏠</div>
        <div class="stat-info">
          <div class="stat-val"><?= $stats['households'] ?></div>
          <div class="stat-lbl">Total Households</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon blue">🚛</div>
        <div class="stat-info">
          <div class="stat-val"><?= $stats['active_vehicles'] ?></div>
          <div class="stat-lbl">Active Vehicles</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon orange">👷</div>
        <div class="stat-info">
          <div class="stat-val"><?= $stats['staff'] ?></div>
          <div class="stat-lbl">Staff Members</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon red">📣</div>
        <div class="stat-info">
          <div class="stat-val"><?= $stats['open_complaints'] ?></div>
          <div class="stat-lbl">Open Complaints</div>
        </div>
      </div>
    </div>

    <div class="two-col">
      <!-- Recent Complaints -->
      <div>
        <div class="section-header">
          <div class="section-title">📣 Recent Complaints</div>
          <a href="?view=complaints" style="font-size:12px;color:#2eb032;text-decoration:none;">View all →</a>
        </div>
        <div class="table-card">
          <div class="table-scroll">
            <table>
              <thead><tr><th>#</th><th>Household</th><th>Date</th><th>Status</th></tr></thead>
              <tbody>
                <?php
                $rc = mysqli_query($con, "SELECT c.complaint_id, h.name, c.complaint_date, c.status FROM complaints c LEFT JOIN households h ON c.household_id=h.household_id ORDER BY c.complaint_id DESC LIMIT 6");
                if ($rc && mysqli_num_rows($rc) > 0):
                  while ($row = mysqli_fetch_assoc($rc)):
                    $badge = $row['status']==='Resolved' ? 'badge-green' : ($row['status']==='In Progress' ? 'badge-orange' : 'badge-red');
                ?>
                <tr>
                  <td><?= $row['complaint_id'] ?></td>
                  <td><?= htmlspecialchars($row['name'] ?? 'N/A') ?></td>
                  <td><?= htmlspecialchars($row['complaint_date']) ?></td>
                  <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="4" style="text-align:center;color:#aaa;padding:20px;">No complaints found</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Today's / Upcoming Schedules -->
      <div>
        <div class="section-header">
          <div class="section-title">📅 Upcoming Schedules</div>
          <a href="?view=schedules" style="font-size:12px;color:#2eb032;text-decoration:none;">View all →</a>
        </div>
        <div class="table-card">
          <div class="table-scroll">
            <table>
              <thead><tr><th>#</th><th>Area</th><th>Date</th><th>Time</th></tr></thead>
              <tbody>
                <?php
                $rs = mysqli_query($con, "SELECT schedule_id, area, collection_date, collection_time FROM collection_schedule ORDER BY collection_date ASC LIMIT 6");
                if ($rs && mysqli_num_rows($rs) > 0):
                  while ($row = mysqli_fetch_assoc($rs)):
                ?>
                <tr>
                  <td><?= $row['schedule_id'] ?></td>
                  <td><?= htmlspecialchars($row['area']) ?></td>
                  <td><?= htmlspecialchars($row['collection_date']) ?></td>
                  <td><?= htmlspecialchars($row['collection_time']) ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="4" style="text-align:center;color:#aaa;padding:20px;">No schedules found</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Summary row -->
    <div class="stats-grid" style="margin-top:20px;">
      <div class="stat-card">
        <div class="stat-icon blue">📋</div>
        <div class="stat-info">
          <div class="stat-val"><?= $stats['records'] ?></div>
          <div class="stat-lbl">Collection Records</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green">📅</div>
        <div class="stat-info">
          <div class="stat-val"><?= $stats['schedules'] ?></div>
          <div class="stat-lbl">Total Schedules</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon orange">📣</div>
        <div class="stat-info">
          <div class="stat-val"><?= $stats['complaints'] ?></div>
          <div class="stat-lbl">Total Complaints</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green">🚛</div>
        <div class="stat-info">
          <div class="stat-val"><?= $stats['vehicles'] ?></div>
          <div class="stat-lbl">Total Vehicles</div>
        </div>
      </div>
    </div>

  <?php elseif ($view === 'households'): ?>
    <!-- ═══════════════ HOUSEHOLDS ═══════════════ -->
    <div class="section-header">
      <div class="section-title">🏠 All Households</div>
      <span style="font-size:12px;color:#999;"><?= $stats['households'] ?> total records</span>
    </div>
    <div class="table-card">
      <div class="table-scroll">
        <table>
          <thead><tr><th>#</th><th>Name</th><th>Address</th><th>Phone</th><th>Area</th></tr></thead>
          <tbody>
            <?php
            $res = mysqli_query($con, "SELECT * FROM households ORDER BY household_id");
            if ($res && mysqli_num_rows($res) > 0):
              while ($row = mysqli_fetch_assoc($res)):
            ?>
            <tr>
              <td><?= $row['household_id'] ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['address']) ?></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td><span class="badge badge-green"><?= htmlspecialchars($row['area']) ?></span></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" style="text-align:center;color:#aaa;padding:24px;">No households found. <a href="fake_data.php">Load fake data?</a></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  <?php elseif ($view === 'vehicles'): ?>
    <!-- ═══════════════ VEHICLES ═══════════════ -->
    <div class="section-header">
      <div class="section-title">🚛 All Vehicles</div>
      <span style="font-size:12px;color:#999;"><?= $stats['vehicles'] ?> total records</span>
    </div>
    <div class="table-card">
      <div class="table-scroll">
        <table>
          <thead><tr><th>#</th><th>Vehicle No.</th><th>Type</th><th>Capacity (kg)</th><th>Status</th></tr></thead>
          <tbody>
            <?php
            $res = mysqli_query($con, "SELECT * FROM vehicles ORDER BY vehicle_id");
            if ($res && mysqli_num_rows($res) > 0):
              while ($row = mysqli_fetch_assoc($res)):
                $vbadge = $row['status']==='Active' ? 'badge-green' : ($row['status']==='Maintenance' ? 'badge-orange' : 'badge-red');
            ?>
            <tr>
              <td><?= $row['vehicle_id'] ?></td>
              <td><strong><?= htmlspecialchars($row['vehicle_number']) ?></strong></td>
              <td><?= htmlspecialchars($row['type']) ?></td>
              <td><?= htmlspecialchars($row['capacity']) ?></td>
              <td><span class="badge <?= $vbadge ?>"><?= htmlspecialchars($row['status']) ?></span></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" style="text-align:center;color:#aaa;padding:24px;">No vehicles found. <a href="fake_data.php">Load fake data?</a></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  <?php elseif ($view === 'staff'): ?>
    <!-- ═══════════════ STAFF ═══════════════ -->
    <div class="section-header">
      <div class="section-title">👷 All Staff Members</div>
      <span style="font-size:12px;color:#999;"><?= $stats['staff'] ?> total records</span>
    </div>
    <div class="table-card">
      <div class="table-scroll">
        <table>
          <thead><tr><th>#</th><th>Name</th><th>Role</th><th>Phone</th></tr></thead>
          <tbody>
            <?php
            $res = mysqli_query($con, "SELECT * FROM staff ORDER BY staff_id");
            if ($res && mysqli_num_rows($res) > 0):
              while ($row = mysqli_fetch_assoc($res)):
                $rbadge = $row['role']==='Supervisor' ? 'badge-blue' : ($row['role']==='Driver' ? 'badge-green' : 'badge-orange');
            ?>
            <tr>
              <td><?= $row['staff_id'] ?></td>
              <td><?= htmlspecialchars($row['staff_name']) ?></td>
              <td><span class="badge <?= $rbadge ?>"><?= htmlspecialchars($row['role']) ?></span></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="4" style="text-align:center;color:#aaa;padding:24px;">No staff found. <a href="fake_data.php">Load fake data?</a></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  <?php elseif ($view === 'schedules'): ?>
    <!-- ═══════════════ SCHEDULES ═══════════════ -->
    <div class="section-header">
      <div class="section-title">📅 Collection Schedules</div>
      <span style="font-size:12px;color:#999;"><?= $stats['schedules'] ?> total records</span>
    </div>
    <div class="table-card">
      <div class="table-scroll">
        <table>
          <thead><tr><th>#</th><th>Area</th><th>Date</th><th>Time</th><th>Vehicle</th></tr></thead>
          <tbody>
            <?php
            $res = mysqli_query($con, "SELECT cs.*, v.vehicle_number FROM collection_schedule cs LEFT JOIN vehicles v ON cs.vehicle_id=v.vehicle_id ORDER BY cs.collection_date ASC");
            if ($res && mysqli_num_rows($res) > 0):
              while ($row = mysqli_fetch_assoc($res)):
            ?>
            <tr>
              <td><?= $row['schedule_id'] ?></td>
              <td><span class="badge badge-green"><?= htmlspecialchars($row['area']) ?></span></td>
              <td><?= htmlspecialchars($row['collection_date']) ?></td>
              <td><?= htmlspecialchars($row['collection_time']) ?></td>
              <td><?= htmlspecialchars($row['vehicle_number'] ?? 'N/A') ?></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" style="text-align:center;color:#aaa;padding:24px;">No schedules found. <a href="fake_data.php">Load fake data?</a></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  <?php elseif ($view === 'records'): ?>
    <!-- ═══════════════ COLLECTION RECORDS ═══════════════ -->
    <div class="section-header">
      <div class="section-title">📋 Collection Records</div>
      <span style="font-size:12px;color:#999;"><?= $stats['records'] ?> total records</span>
    </div>
    <div class="table-card">
      <div class="table-scroll">
        <table>
          <thead><tr><th>#</th><th>Household</th><th>Area</th><th>Status</th><th>Timestamp</th></tr></thead>
          <tbody>
            <?php
            $res = mysqli_query($con, "SELECT cr.collection_id, h.name, h.area, cr.status, cr.timestamp FROM collection_records cr LEFT JOIN households h ON cr.household_id=h.household_id ORDER BY cr.timestamp DESC");
            if ($res && mysqli_num_rows($res) > 0):
              while ($row = mysqli_fetch_assoc($res)):
                $rbadge = $row['status']==='Collected' ? 'badge-green' : ($row['status']==='Pending' ? 'badge-orange' : 'badge-red');
            ?>
            <tr>
              <td><?= $row['collection_id'] ?></td>
              <td><?= htmlspecialchars($row['name'] ?? 'N/A') ?></td>
              <td><?= htmlspecialchars($row['area'] ?? 'N/A') ?></td>
              <td><span class="badge <?= $rbadge ?>"><?= htmlspecialchars($row['status']) ?></span></td>
              <td><?= htmlspecialchars($row['timestamp'] ?? '') ?></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" style="text-align:center;color:#aaa;padding:24px;">No records found. <a href="fake_data.php">Load fake data?</a></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  <?php elseif ($view === 'complaints'): ?>
    <!-- ═══════════════ COMPLAINTS ═══════════════ -->
    <div class="section-header">
      <div class="section-title">📣 Complaints Management</div>
      <span style="font-size:12px;color:#999;"><?= $stats['complaints'] ?> total · <?= $stats['open_complaints'] ?> open</span>
    </div>
    <div class="table-card">
      <div class="table-scroll">
        <table>
          <thead><tr><th>#</th><th>Household</th><th>Description</th><th>Date</th><th>Status</th><th>Update</th></tr></thead>
          <tbody>
            <?php
            $res = mysqli_query($con, "SELECT c.*, h.name FROM complaints c LEFT JOIN households h ON c.household_id=h.household_id ORDER BY c.complaint_id DESC");
            if ($res && mysqli_num_rows($res) > 0):
              while ($row = mysqli_fetch_assoc($res)):
                $cbadge = $row['status']==='Resolved' ? 'badge-green' : ($row['status']==='In Progress' ? 'badge-orange' : 'badge-red');
            ?>
            <tr>
              <td><?= $row['complaint_id'] ?></td>
              <td><?= htmlspecialchars($row['name'] ?? 'N/A') ?></td>
              <td style="max-width:260px;white-space:normal;"><?= htmlspecialchars($row['description']) ?></td>
              <td><?= htmlspecialchars($row['complaint_date']) ?></td>
              <td><span class="badge <?= $cbadge ?>"><?= htmlspecialchars($row['status']) ?></span></td>
              <td>
                <form method="POST" action="?view=complaints" style="display:flex;align-items:center;gap:4px;">
                  <input type="hidden" name="complaint_id" value="<?= $row['complaint_id'] ?>">
                  <input type="hidden" name="update_complaint" value="1">
                  <select name="status" class="status-select">
                    <option value="Open"        <?= $row['status']==='Open'        ? 'selected':'' ?>>Open</option>
                    <option value="In Progress" <?= $row['status']==='In Progress' ? 'selected':'' ?>>In Progress</option>
                    <option value="Resolved"    <?= $row['status']==='Resolved'    ? 'selected':'' ?>>Resolved</option>
                  </select>
                  <button type="submit" class="update-btn">Save</button>
                </form>
              </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="6" style="text-align:center;color:#aaa;padding:24px;">No complaints found. <a href="fake_data.php">Load fake data?</a></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  <?php elseif ($view === 'citizens'): ?>
    <!-- ═══════════════ CITIZENS ═══════════════ -->
    <?php $citizenCount = fetchCount($con, 'citizens'); ?>
    <div class="section-header">
      <div class="section-title">👤 Registered Citizens</div>
      <span style="font-size:12px;color:#999;"><?= $citizenCount ?> total records</span>
    </div>
    <div class="table-card">
      <div class="table-scroll">
        <table>
          <thead><tr><th>#</th><th>NIC</th><th>Username</th><th>District</th></tr></thead>
          <tbody>
            <?php
            $res = mysqli_query($con, "SELECT id, nic, username, district FROM citizens ORDER BY id");
            if ($res && mysqli_num_rows($res) > 0):
              while ($row = mysqli_fetch_assoc($res)):
            ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['nic']) ?></td>
              <td><?= htmlspecialchars($row['username']) ?></td>
              <td><span class="badge badge-blue"><?= htmlspecialchars($row['district']) ?></span></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="4" style="text-align:center;color:#aaa;padding:24px;">No citizens registered yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  <?php endif; ?>
  </div><!-- /content -->
</div><!-- /main-wrapper -->
</body>
</html>
