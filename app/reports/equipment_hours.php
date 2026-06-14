<?php
$pageTitle = 'Equipment Hours Report';
require_once '../../config/database.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$dateFrom  = $_GET['date_from']  ?? date('Y-m-01');
$dateTo    = $_GET['date_to']    ?? date('Y-m-d');
$projectId = (int)($_GET['project_id'] ?? 0);
$type      = $_GET['eq_type']    ?? '';

$projects = $pdo->query("SELECT id, project_name FROM projects ORDER BY project_name")->fetchAll(PDO::FETCH_ASSOC);
$types    = $pdo->query("SELECT DISTINCT equipment_type FROM equipment WHERE equipment_type IS NOT NULL AND equipment_type != '' ORDER BY equipment_type")->fetchAll(PDO::FETCH_COLUMN);

$where  = ["dl.log_date BETWEEN ? AND ?"];
$params = [$dateFrom, $dateTo];
if ($projectId) { $where[] = "dl.project_id = ?";  $params[] = $projectId; }
if ($type)      { $where[] = "eq.equipment_type = ?"; $params[] = $type; }
$whereSQL = 'WHERE ' . implode(' AND ', $where);

$stmt = $pdo->prepare("
    SELECT
        eq.equipment_name,
        eq.equipment_type,
        eq.serial_number,
        COUNT(DISTINCT dl.id)       AS log_count,
        COUNT(DISTINCT dl.log_date) AS days_used,
        SUM(dleq.hours_used)        AS total_hours,
        AVG(dleq.hours_used)        AS avg_hours
    FROM daily_log_equipment dleq
    JOIN daily_logs dl  ON dl.id  = dleq.daily_log_id
    JOIN equipment  eq  ON eq.id  = dleq.equipment_id
    JOIN projects   p   ON p.id   = dl.project_id
    $whereSQL
    GROUP BY dleq.equipment_id
    ORDER BY total_hours DESC
");
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$grandTotal = array_sum(array_column($rows, 'total_hours'));
$maxHours   = $rows ? max(array_column($rows, 'total_hours')) : 1;
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Reports</a>
    <div class="topbar-title" style="margin-left:8px;">Equipment Hours</div>
    <a href="equipment_hours.php?<?= http_build_query($_GET) ?>&export=csv" class="btn btn-sm"><i class="ti ti-download"></i>CSV</a>
    <a href="/dailylogapp/app/daily_logs/pdf.php?report=equipment&<?= http_build_query($_GET) ?>" class="btn btn-sm" style="margin-left:6px;"><i class="ti ti-file-invoice"></i>PDF</a>
  </div>
  <div class="page-body">

    <div class="card" style="margin-bottom:16px;">
      <form method="get" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
        <div class="field" style="min-width:130px;"><label>From</label><input type="date" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>"></div>
        <div class="field" style="min-width:130px;"><label>To</label><input type="date" name="date_to" value="<?= htmlspecialchars($dateTo) ?>"></div>
        <div class="field" style="min-width:180px;">
          <label>Project</label>
          <select name="project_id">
            <option value="">All projects</option>
            <?php foreach($projects as $p): ?><option value="<?=$p['id']?>" <?=$projectId==$p['id']?'selected':''?>><?=htmlspecialchars($p['project_name'])?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field" style="min-width:150px;">
          <label>Equipment type</label>
          <select name="eq_type">
            <option value="">All types</option>
            <?php foreach($types as $t): ?><option value="<?=htmlspecialchars($t)?>" <?=$type===$t?'selected':''?>><?=htmlspecialchars($t)?></option><?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary"><i class="ti ti-filter"></i>Run</button>
        <a href="equipment_hours.php" class="btn btn-ghost"><i class="ti ti-x"></i></a>
      </form>
    </div>

    <div class="kpi-grid" style="margin-bottom:16px;">
      <div class="kpi-card"><div class="kpi-label">Total machine hours</div><div class="kpi-value"><?= number_format($grandTotal,1) ?></div><div class="kpi-delta info"><i class="ti ti-calendar"></i><?= date('M j', strtotime($dateFrom)) ?> – <?= date('M j', strtotime($dateTo)) ?></div></div>
      <div class="kpi-card"><div class="kpi-label">Units tracked</div><div class="kpi-value"><?= count($rows) ?></div><div class="kpi-delta info"><i class="ti ti-bulldozer"></i>In range</div></div>
      <div class="kpi-card"><div class="kpi-label">Avg per unit</div><div class="kpi-value"><?= count($rows) ? number_format($grandTotal/count($rows),1) : '0' ?></div><div class="kpi-delta info"><i class="ti ti-clock"></i>Hours</div></div>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Equipment</th>
            <th>Type</th>
            <th>Serial #</th>
            <th>Days used</th>
            <th>Log entries</th>
            <th style="text-align:right;">Total hours</th>
            <th style="min-width:120px;">Utilization</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($rows)): ?>
          <tr><td colspan="7" style="text-align:center;padding:28px;color:#9ca3af;">No data for this filter range.</td></tr>
          <?php else: foreach($rows as $r): $pct = $maxHours ? round(($r['total_hours']/$maxHours)*100) : 0; ?>
          <tr>
            <td style="font-weight:600;"><?= htmlspecialchars($r['equipment_name']) ?></td>
            <td style="color:#6b7280;"><?= htmlspecialchars($r['equipment_type'] ?? '—') ?></td>
            <td style="font-family:monospace;font-size:12px;color:#9ca3af;"><?= htmlspecialchars($r['serial_number'] ?? '—') ?></td>
            <td><?= $r['days_used'] ?></td>
            <td><?= $r['log_count'] ?></td>
            <td style="text-align:right;font-weight:600;"><?= number_format($r['total_hours'],1) ?></td>
            <td>
              <div style="display:flex;align-items:center;gap:7px;">
                <div class="progress" style="flex:1;"><div class="progress-fill" style="width:<?= $pct ?>%;background:#1d4ed8;"></div></div>
                <span style="font-size:11px;color:#9ca3af;min-width:28px;text-align:right;"><?= $pct ?>%</span>
              </div>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
        <?php if($rows): ?>
        <tfoot>
          <tr style="background:#f9fafb;border-top:2px solid #e5e7eb;">
            <td colspan="5" style="font-weight:700;padding:10px 14px;">Total</td>
            <td style="text-align:right;font-weight:700;padding:10px 14px;"><?= number_format($grandTotal,1) ?></td>
            <td style="padding:10px 14px;"></td>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>
  </div>
</div>
<?php
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="equipment_hours_'.date('Y-m-d').'.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Equipment', 'Type', 'Serial #', 'Days Used', 'Log Entries', 'Total Hours', 'Avg Hours/Entry']);
    foreach ($rows as $r) fputcsv($out, [$r['equipment_name'], $r['equipment_type'], $r['serial_number'], $r['days_used'], $r['log_count'], number_format($r['total_hours'],2), number_format($r['avg_hours'],2)]);
    fclose($out);
    exit;
}
include '../layouts/footer.php'; ?>
