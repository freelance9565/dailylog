<?php
$pageTitle = 'Crew Attendance';
require_once '../../config/database.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$dateFrom  = $_GET['date_from']  ?? date('Y-m-01');
$dateTo    = $_GET['date_to']    ?? date('Y-m-d');
$projectId = (int)($_GET['project_id'] ?? 0);
$projects  = $pdo->query("SELECT id, project_name FROM projects ORDER BY project_name")->fetchAll(PDO::FETCH_ASSOC);

$where  = ["dl.log_date BETWEEN ? AND ?"];
$params = [$dateFrom, $dateTo];
if ($projectId) { $where[] = "dl.project_id = ?"; $params[] = $projectId; }
$whereSQL = 'WHERE ' . implode(' AND ', $where);

$stmt = $pdo->prepare("
    SELECT
        e.id, CONCAT(e.first_name,' ',e.last_name) AS worker_name, COALESCE(e.trade,'') AS trade,
        COUNT(DISTINCT dl.log_date) AS days_worked,
        COUNT(DISTINCT dl.project_id) AS projects_count,
        SUM(dle.hours_worked) AS total_hours,
        MIN(dl.log_date) AS first_day,
        MAX(dl.log_date) AS last_day,
        GROUP_CONCAT(DISTINCT p.project_name ORDER BY p.project_name SEPARATOR ', ') AS project_names
    FROM daily_log_employees dle
    JOIN daily_logs dl ON dl.id = dle.daily_log_id
    JOIN employees  e  ON e.id  = dle.employee_id
    JOIN projects   p  ON p.id  = dl.project_id
    $whereSQL
    GROUP BY e.id
    ORDER BY days_worked DESC, total_hours DESC
");
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalDays  = array_sum(array_column($rows, 'days_worked'));
$totalHours = array_sum(array_column($rows, 'total_hours'));
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Reports</a>
    <div class="topbar-title" style="margin-left:8px;">Crew Attendance</div>
    <a href="crew_attendance.php?<?= http_build_query($_GET) ?>&export=csv" class="btn btn-sm"><i class="ti ti-download"></i>CSV</a>
  </div>
  <div class="page-body">

    <div class="card" style="margin-bottom:16px;">
      <form method="get" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
        <div class="field" style="min-width:130px;"><label>From</label><input type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>"></div>
        <div class="field" style="min-width:130px;"><label>To</label><input type="date" name="date_to" value="<?= htmlspecialchars($dateTo) ?>"></div>
        <div class="field" style="min-width:200px;">
          <label>Project</label>
          <select name="project_id">
            <option value="">All projects</option>
            <?php foreach($projects as $p): ?><option value="<?=$p['id']?>" <?=$projectId==$p['id']?'selected':''?>><?=htmlspecialchars($p['project_name'])?></option><?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary"><i class="ti ti-filter"></i>Run</button>
        <a href="crew_attendance.php" class="btn btn-ghost"><i class="ti ti-x"></i></a>
      </form>
    </div>

    <div class="kpi-grid" style="margin-bottom:16px;">
      <div class="kpi-card"><div class="kpi-label">Workers in range</div><div class="kpi-value"><?= count($rows) ?></div><div class="kpi-delta info"><i class="ti ti-users"></i>Active</div></div>
      <div class="kpi-card"><div class="kpi-label">Total crew-days</div><div class="kpi-value"><?= number_format($totalDays) ?></div><div class="kpi-delta info"><i class="ti ti-calendar"></i>Combined</div></div>
      <div class="kpi-card"><div class="kpi-label">Total hours</div><div class="kpi-value"><?= number_format($totalHours,1) ?></div><div class="kpi-delta info"><i class="ti ti-clock"></i>Logged</div></div>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Worker</th>
            <th>Trade</th>
            <th style="text-align:right;">Days</th>
            <th style="text-align:right;">Hours</th>
            <th>Projects</th>
            <th>First day</th>
            <th>Last day</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($rows)): ?>
          <tr><td colspan="7" style="text-align:center;padding:28px;color:#9ca3af;">No attendance data for this range.</td></tr>
          <?php else: foreach($rows as $r):
            $initials = strtoupper(implode('', array_map(fn($w)=>$w[0], explode(' ', $r['worker_name']))));
          ?>
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:28px;height:28px;border-radius:50%;background:#f3f4f6;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#374151;flex-shrink:0;"><?= htmlspecialchars($initials) ?></div>
                <span style="font-weight:600;"><?= htmlspecialchars($r['worker_name']) ?></span>
              </div>
            </td>
            <td style="color:#6b7280;"><?= htmlspecialchars($r['trade']) ?></td>
            <td style="text-align:right;font-weight:600;"><?= $r['days_worked'] ?></td>
            <td style="text-align:right;"><?= number_format($r['total_hours'],1) ?></td>
            <td style="font-size:12px;color:#6b7280;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?= htmlspecialchars($r['project_names']) ?>"><?= htmlspecialchars($r['project_names']) ?></td>
            <td style="font-size:12px;color:#6b7280;"><?= $r['first_day'] ? date('M j', strtotime($r['first_day'])) : '—' ?></td>
            <td style="font-size:12px;color:#6b7280;"><?= $r['last_day']  ? date('M j', strtotime($r['last_day']))  : '—' ?></td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>
<?php
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="crew_attendance_'.date('Y-m-d').'.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Worker', 'Trade', 'Days Worked', 'Total Hours', 'Projects', 'First Day', 'Last Day']);
    foreach ($rows as $r) fputcsv($out, [$r['worker_name'], $r['trade'], $r['days_worked'], $r['total_hours'], $r['project_names'], $r['first_day'], $r['last_day']]);
    fclose($out);
    exit;
}
include '../layouts/footer.php'; ?>
