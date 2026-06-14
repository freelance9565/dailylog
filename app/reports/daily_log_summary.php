<?php
$pageTitle = 'Daily Log Summary';
require_once '../../config/database.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$dateFrom  = $_GET['date_from']  ?? date('Y-m-01');
$dateTo    = $_GET['date_to']    ?? date('Y-m-d');
$projectId = (int)($_GET['project_id'] ?? 0);
$weather   = $_GET['weather']    ?? '';

$projects = $pdo->query("SELECT id, project_name FROM projects ORDER BY project_name")->fetchAll(PDO::FETCH_ASSOC);
$weathers = ['Sunny','Partly Cloudy','Cloudy','Overcast','Rain','Heavy Rain','Snow','Fog','Wind'];

$where  = ["dl.log_date BETWEEN ? AND ?"];
$params = [$dateFrom, $dateTo];
if ($projectId) { $where[] = "dl.project_id = ?"; $params[] = $projectId; }
if ($weather)   { $where[] = "dl.weather = ?";     $params[] = $weather; }
$whereSQL = 'WHERE ' . implode(' AND ', $where);

$stmt = $pdo->prepare("
    SELECT dl.*, p.project_name, p.project_number
    FROM daily_logs dl
    JOIN projects p ON p.id = dl.project_id
    $whereSQL
    ORDER BY dl.log_date DESC, dl.id DESC
");
$stmt->execute($params);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalLogs    = count($logs);
$totalCrew    = array_sum(array_column($logs, 'crew_count'));
$totalHours   = array_sum(array_column($logs, 'crew_hours'));
$withProblems = count(array_filter($logs, fn($l) => !empty(trim($l['problems'] ?? ''))));

// Weather breakdown
$weatherCounts = [];
foreach ($logs as $l) $weatherCounts[$l['weather'] ?? 'Unknown'] = ($weatherCounts[$l['weather'] ?? 'Unknown'] ?? 0) + 1;
arsort($weatherCounts);
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Reports</a>
    <div class="topbar-title" style="margin-left:8px;">Daily Log Summary</div>
    <a href="daily_log_summary.php?<?= http_build_query($_GET) ?>&export=csv" class="btn btn-sm"><i class="ti ti-download"></i>CSV</a>
    <a href="/dailylogapp/app/daily_logs/pdf.php?report=summary&<?= http_build_query($_GET) ?>" class="btn btn-sm" style="margin-left:6px;"><i class="ti ti-file-invoice"></i>PDF</a>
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
        <div class="field" style="min-width:140px;">
          <label>Weather</label>
          <select name="weather">
            <option value="">All conditions</option>
            <?php foreach($weathers as $w): ?><option value="<?=$w?>" <?=$weather===$w?'selected':''?>><?=$w?></option><?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary"><i class="ti ti-filter"></i>Run</button>
        <a href="daily_log_summary.php" class="btn btn-ghost"><i class="ti ti-x"></i></a>
      </form>
    </div>

    <div class="kpi-grid" style="margin-bottom:16px;">
      <div class="kpi-card"><div class="kpi-label">Logs in range</div><div class="kpi-value"><?= $totalLogs ?></div><div class="kpi-delta info"><i class="ti ti-calendar"></i><?= date('M j', strtotime($dateFrom)) ?> – <?= date('M j', strtotime($dateTo)) ?></div></div>
      <div class="kpi-card"><div class="kpi-label">Total crew-days</div><div class="kpi-value"><?= number_format($totalCrew) ?></div><div class="kpi-delta info"><i class="ti ti-users"></i>Workers logged</div></div>
      <div class="kpi-card"><div class="kpi-label">Total crew hours</div><div class="kpi-value"><?= number_format($totalHours) ?></div><div class="kpi-delta info"><i class="ti ti-clock"></i>Hrs recorded</div></div>
      <div class="kpi-card"><div class="kpi-label">Logs with problems</div><div class="kpi-value"><?= $withProblems ?></div><div class="kpi-delta <?= $withProblems>0?'warn':'good' ?>"><i class="ti ti-alert-triangle"></i><?= $totalLogs ? round($withProblems/$totalLogs*100) : 0 ?>% of total</div></div>
    </div>

    <?php if($weatherCounts): ?>
    <div class="card" style="margin-bottom:16px;">
      <div class="card-title">Weather breakdown</div>
      <div style="display:flex;flex-wrap:wrap;gap:8px;">
        <?php foreach($weatherCounts as $w => $count): ?>
        <span class="badge badge-gray" style="font-size:12px;padding:4px 12px;"><?= htmlspecialchars($w) ?> <strong><?= $count ?></strong></span>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Project</th>
            <th>Weather</th>
            <th style="text-align:right;">Crew</th>
            <th style="text-align:right;">Hrs</th>
            <th>Work summary</th>
            <th>Issues</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($logs)): ?>
          <tr><td colspan="8" style="text-align:center;padding:28px;color:#9ca3af;">No logs found for this range.</td></tr>
          <?php else: foreach($logs as $l): $hasProblems = !empty(trim($l['problems'] ?? '')); ?>
          <tr>
            <td style="white-space:nowrap;font-size:12px;color:#6b7280;"><?= date('M j, Y', strtotime($l['log_date'])) ?></td>
            <td style="font-weight:600;max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($l['project_name']) ?></td>
            <td style="font-size:12px;"><?= htmlspecialchars($l['weather'] ?? '') ?><?= $l['temperature'] ? ' '.$l['temperature'].'°' : '' ?></td>
            <td style="text-align:right;"><?= $l['crew_count'] ?? 0 ?></td>
            <td style="text-align:right;"><?= number_format((float)($l['crew_hours']??0),1) ?></td>
            <td style="color:#6b7280;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-size:12px;"><?= htmlspecialchars(substr($l['work_completed']??'',0,60)) ?></td>
            <td><?php if($hasProblems): ?><span class="badge badge-amber"><i class="ti ti-alert-triangle"></i>Issues</span><?php else: ?><span style="color:#9ca3af;font-size:12px;">—</span><?php endif; ?></td>
            <td><a href="/dailylogapp/app/daily_logs/view.php?id=<?= $l['id'] ?>" class="btn btn-sm">View</a></td>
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
    header('Content-Disposition: attachment; filename="log_summary_'.date('Y-m-d').'.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Date', 'Project', 'Project #', 'Weather', 'Temperature', 'Crew Count', 'Crew Hours', 'Work Completed', 'Problems', 'Safety Notes']);
    foreach ($logs as $l) fputcsv($out, [$l['log_date'], $l['project_name'], $l['project_number'], $l['weather'], $l['temperature'], $l['crew_count'], $l['crew_hours'], $l['work_completed'], $l['problems'], $l['safety_notes']]);
    fclose($out);
    exit;
}
include '../layouts/footer.php'; ?>
