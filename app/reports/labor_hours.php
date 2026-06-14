<?php
$pageTitle = 'Labor Hours Report';
require_once '../../config/database.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

// Filters
$dateFrom    = $_GET['date_from']    ?? date('Y-m-01');
$dateTo      = $_GET['date_to']      ?? date('Y-m-d');
$projectId   = (int)($_GET['project_id'] ?? 0);
$employeeId  = (int)($_GET['employee_id'] ?? 0);
$groupBy     = $_GET['group_by']     ?? 'employee';

$projects  = $pdo->query("SELECT id, project_name FROM projects ORDER BY project_name")->fetchAll(PDO::FETCH_ASSOC);
$employees = $pdo->query("SELECT id, first_name, last_name FROM employees ORDER BY last_name")->fetchAll(PDO::FETCH_ASSOC);

// Build query
$where  = ["dl.log_date BETWEEN ? AND ?"];
$params = [$dateFrom, $dateTo];
if ($projectId)  { $where[] = "dl.project_id = ?";  $params[] = $projectId; }
if ($employeeId) { $where[] = "dle.employee_id = ?"; $params[] = $employeeId; }
$whereSQL = 'WHERE ' . implode(' AND ', $where);

if ($groupBy === 'project') {
    $selectCols = "p.project_name AS group_label, p.project_number AS group_sub";
    $groupCol   = "dl.project_id";
} elseif ($groupBy === 'trade') {
    $selectCols = "COALESCE(e.trade,'Unspecified') AS group_label, '' AS group_sub";
    $groupCol   = "COALESCE(e.trade,'Unspecified')";
} else {
    $selectCols = "CONCAT(e.first_name,' ',e.last_name) AS group_label, COALESCE(e.trade,'') AS group_sub";
    $groupCol   = "dle.employee_id";
}

$sql = "
    SELECT
        $selectCols,
        COUNT(DISTINCT dl.id)    AS log_count,
        COUNT(DISTINCT dl.log_date) AS days_worked,
        SUM(dle.hours_worked)    AS total_hours,
        AVG(dle.hours_worked)    AS avg_hours
    FROM daily_log_employees dle
    JOIN daily_logs dl ON dl.id = dle.daily_log_id
    JOIN employees  e  ON e.id  = dle.employee_id
    JOIN projects   p  ON p.id  = dl.project_id
    $whereSQL
    GROUP BY $groupCol
    ORDER BY total_hours DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$grandTotal = array_sum(array_column($rows, 'total_hours'));
$maxHours   = $rows ? max(array_column($rows, 'total_hours')) : 1;
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Reports</a>
    <div class="topbar-title" style="margin-left:8px;">Labor Hours</div>
    <a href="labor_hours.php?<?= http_build_query($_GET) ?>&export=csv" class="btn btn-sm"><i class="ti ti-download"></i>CSV</a>
    <a href="/dailylogapp/app/daily_logs/pdf.php?report=labor&<?= http_build_query($_GET) ?>" class="btn btn-sm" style="margin-left:6px;"><i class="ti ti-file-invoice"></i>PDF</a>
  </div>
  <div class="page-body">

    <!-- Filters -->
    <div class="card" style="margin-bottom:16px;">
      <form method="get" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
        <div class="field" style="min-width:130px;">
          <label>From</label>
          <input type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>">
        </div>
        <div class="field" style="min-width:130px;">
          <label>To</label>
          <input type="date" name="date_to" value="<?= htmlspecialchars($dateTo) ?>">
        </div>
        <div class="field" style="min-width:180px;">
          <label>Project</label>
          <select name="project_id">
            <option value="">All projects</option>
            <?php foreach($projects as $p): ?>
            <option value="<?=$p['id']?>" <?=$projectId==$p['id']?'selected':''?>><?=htmlspecialchars($p['project_name'])?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field" style="min-width:160px;">
          <label>Employee</label>
          <select name="employee_id">
            <option value="">All employees</option>
            <?php foreach($employees as $e): ?>
            <option value="<?=$e['id']?>" <?=$employeeId==$e['id']?'selected':''?>><?=htmlspecialchars($e['first_name'].' '.$e['last_name'])?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field" style="min-width:130px;">
          <label>Group by</label>
          <select name="group_by">
            <option value="employee" <?=$groupBy==='employee'?'selected':''?>>Employee</option>
            <option value="project"  <?=$groupBy==='project'?'selected':''?>>Project</option>
            <option value="trade"    <?=$groupBy==='trade'?'selected':''?>>Trade</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary"><i class="ti ti-filter"></i>Run</button>
        <a href="labor_hours.php" class="btn btn-ghost"><i class="ti ti-x"></i></a>
      </form>
    </div>

    <!-- Summary KPIs -->
    <div class="kpi-grid" style="margin-bottom:16px;">
      <div class="kpi-card">
        <div class="kpi-label">Total hours</div>
        <div class="kpi-value"><?= number_format($grandTotal, 1) ?></div>
        <div class="kpi-delta info"><i class="ti ti-calendar"></i><?= date('M j', strtotime($dateFrom)) ?> – <?= date('M j', strtotime($dateTo)) ?></div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label"><?= ucfirst($groupBy) === 'Trade' ? 'Trades' : ucfirst($groupBy).'s' ?></div>
        <div class="kpi-value"><?= count($rows) ?></div>
        <div class="kpi-delta info"><i class="ti ti-users"></i>In range</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Avg per <?= $groupBy ?></div>
        <div class="kpi-value"><?= count($rows) ? number_format($grandTotal / count($rows), 1) : '0' ?></div>
        <div class="kpi-delta info"><i class="ti ti-clock"></i>Hours</div>
      </div>
    </div>

    <!-- Data table with inline bar chart -->
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th><?= ucfirst($groupBy) ?></th>
            <th>Days worked</th>
            <th>Log entries</th>
            <th style="text-align:right;">Total hours</th>
            <th style="text-align:right;">Avg / entry</th>
            <th style="min-width:120px;">Distribution</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($rows)): ?>
          <tr><td colspan="6" style="text-align:center;padding:28px;color:#9ca3af;">No data for this filter range.</td></tr>
          <?php else: foreach($rows as $r): $pct = $maxHours ? round(($r['total_hours']/$maxHours)*100) : 0; ?>
          <tr>
            <td>
              <div style="font-weight:600;"><?= htmlspecialchars($r['group_label']) ?></div>
              <?php if($r['group_sub']): ?><div style="font-size:11px;color:#9ca3af;"><?= htmlspecialchars($r['group_sub']) ?></div><?php endif; ?>
            </td>
            <td><?= $r['days_worked'] ?></td>
            <td><?= $r['log_count'] ?></td>
            <td style="text-align:right;font-weight:600;"><?= number_format($r['total_hours'], 1) ?></td>
            <td style="text-align:right;color:#6b7280;"><?= number_format($r['avg_hours'], 1) ?></td>
            <td>
              <div style="display:flex;align-items:center;gap:7px;">
                <div class="progress" style="flex:1;"><div class="progress-fill" style="width:<?= $pct ?>%;"></div></div>
                <span style="font-size:11px;color:#9ca3af;min-width:28px;text-align:right;"><?= $pct ?>%</span>
              </div>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
        <?php if($rows): ?>
        <tfoot>
          <tr style="background:#f9fafb;border-top:2px solid #e5e7eb;">
            <td style="font-weight:700;padding:10px 14px;">Total</td>
            <td style="padding:10px 14px;"></td>
            <td style="padding:10px 14px;"></td>
            <td style="text-align:right;font-weight:700;padding:10px 14px;"><?= number_format($grandTotal, 1) ?></td>
            <td colspan="2" style="padding:10px 14px;"></td>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>

  </div>
</div>
<?php
// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="labor_hours_'.date('Y-m-d').'.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, [ucfirst($groupBy), 'Days Worked', 'Log Entries', 'Total Hours', 'Avg Hours/Entry']);
    foreach ($rows as $r) fputcsv($out, [$r['group_label'].($r['group_sub']?' ('.$r['group_sub'].')':''), $r['days_worked'], $r['log_count'], number_format($r['total_hours'],2), number_format($r['avg_hours'],2)]);
    fclose($out);
    exit;
}
include '../layouts/footer.php'; ?>
