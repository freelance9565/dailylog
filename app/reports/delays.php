<?php
$pageTitle = 'Delays & Problems';
require_once '../../config/database.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$dateFrom  = $_GET['date_from']  ?? date('Y-m-01');
$dateTo    = $_GET['date_to']    ?? date('Y-m-d');
$projectId = (int)($_GET['project_id'] ?? 0);
$projects  = $pdo->query("SELECT id, project_name FROM projects ORDER BY project_name")->fetchAll(PDO::FETCH_ASSOC);

$where  = ["dl.log_date BETWEEN ? AND ?", "(dl.problems != '' OR dl.delay_reason != '')"];
$params = [$dateFrom, $dateTo];
if ($projectId) { $where[] = "dl.project_id = ?"; $params[] = $projectId; }
$whereSQL = 'WHERE ' . implode(' AND ', $where);

$stmt = $pdo->prepare("
    SELECT dl.*, p.project_name, p.project_number
    FROM daily_logs dl
    JOIN projects p ON p.id = dl.project_id
    $whereSQL
    ORDER BY dl.log_date DESC
");
$stmt->execute($params);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count total logs to compute affected rate
$totalInRange = $pdo->prepare("SELECT COUNT(*) FROM daily_logs dl JOIN projects p ON p.id=dl.project_id WHERE dl.log_date BETWEEN ? AND ?" . ($projectId ? " AND dl.project_id=?" : ""));
$totalInRange->execute($projectId ? [$dateFrom,$dateTo,$projectId] : [$dateFrom,$dateTo]);
$totalInRange = $totalInRange->fetchColumn();
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Reports</a>
    <div class="topbar-title" style="margin-left:8px;">Delays &amp; Problems</div>
    <a href="delays.php?<?= http_build_query($_GET) ?>&export=csv" class="btn btn-sm"><i class="ti ti-download"></i>CSV</a>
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
        <a href="delays.php" class="btn btn-ghost"><i class="ti ti-x"></i></a>
      </form>
    </div>

    <div class="kpi-grid" style="margin-bottom:16px;">
      <div class="kpi-card"><div class="kpi-label">Logs with issues</div><div class="kpi-value"><?= count($logs) ?></div><div class="kpi-delta warn"><i class="ti ti-alert-triangle"></i>In range</div></div>
      <div class="kpi-card"><div class="kpi-label">Affected rate</div><div class="kpi-value"><?= $totalInRange ? round(count($logs)/$totalInRange*100) : 0 ?>%</div><div class="kpi-delta warn"><i class="ti ti-percent"></i>Of all logs</div></div>
      <div class="kpi-card"><div class="kpi-label">Logs checked</div><div class="kpi-value"><?= $totalInRange ?></div><div class="kpi-delta info"><i class="ti ti-calendar"></i><?= date('M j', strtotime($dateFrom)) ?> – <?= date('M j', strtotime($dateTo)) ?></div></div>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Project</th>
            <th>Problems noted</th>
            <th>Delay reason</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($logs)): ?>
          <tr><td colspan="5" style="text-align:center;padding:28px;color:#9ca3af;">No delays or problems recorded in this range.</td></tr>
          <?php else: foreach($logs as $l): ?>
          <tr>
            <td style="white-space:nowrap;font-size:12px;color:#6b7280;"><?= date('M j, Y', strtotime($l['log_date'])) ?></td>
            <td style="font-weight:600;"><?= htmlspecialchars($l['project_name']) ?></td>
            <td style="font-size:12px;color:#374151;max-width:220px;">
              <?php if(!empty(trim($l['problems']))): ?>
                <span style="color:#b91c1c;"><?= htmlspecialchars(substr($l['problems'],0,120)) ?><?= strlen($l['problems'])>120?'…':'' ?></span>
              <?php else: ?><span style="color:#9ca3af;">—</span><?php endif; ?>
            </td>
            <td style="font-size:12px;color:#374151;max-width:200px;">
              <?php if(!empty(trim($l['delay_reason']))): ?>
                <?= htmlspecialchars(substr($l['delay_reason'],0,100)) ?><?= strlen($l['delay_reason'])>100?'…':'' ?>
              <?php else: ?><span style="color:#9ca3af;">—</span><?php endif; ?>
            </td>
            <td><a href="/dailylogapp/app/daily_logs/view.php?id=<?= $l['id'] ?>" class="btn btn-sm">View log</a></td>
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
    header('Content-Disposition: attachment; filename="delays_'.date('Y-m-d').'.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Date', 'Project', 'Project #', 'Problems', 'Delay Reason', 'Crew Count', 'Crew Hours']);
    foreach ($logs as $l) fputcsv($out, [$l['log_date'], $l['project_name'], $l['project_number'], $l['problems'], $l['delay_reason'], $l['crew_count'], $l['crew_hours']]);
    fclose($out);
    exit;
}
include '../layouts/footer.php'; ?>
