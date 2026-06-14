<?php
$pageTitle = 'Daily Logs';
require_once '../../config/database.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$search = trim($_GET['q'] ?? '');
$projectFilter = (int)($_GET['project_id'] ?? 0);

$where = [];
$params = [];
if ($search) {
    $where[] = "p.project_name LIKE ?";
    $params[] = "%$search%";
}
if ($projectFilter) {
    $where[] = "d.project_id = ?";
    $params[] = $projectFilter;
}
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$logs = $pdo->prepare("
    SELECT d.*, p.project_name
    FROM daily_logs d
    LEFT JOIN projects p ON p.id=d.project_id
    $whereSQL
    ORDER BY d.log_date DESC, d.id DESC
");
$logs->execute($params);
$logs = $logs->fetchAll(PDO::FETCH_ASSOC);

$projects = $pdo->query("SELECT id, project_name FROM projects ORDER BY project_name")->fetchAll(PDO::FETCH_ASSOC);

$weatherIcons = ['Sunny'=>'ti-sun','Cloudy'=>'ti-cloud','Rain'=>'ti-droplet','Snow'=>'ti-snowflake'];
?>
<div class="main-content">
  <div class="topbar">
    <div class="topbar-title">Daily Logs</div>
    <a href="/dailylogapp/app/daily_logs/create.php" class="btn btn-primary"><i class="ti ti-plus"></i>New log</a>
  </div>
  <div class="page-body">

    <div style="display:flex;gap:10px;margin-bottom:16px;align-items:center;">
      <form method="get" style="display:flex;gap:8px;flex:1;">
        <div class="field" style="flex:1;margin:0;">
          <input name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search by project name…" style="width:100%">
        </div>
        <div class="field" style="min-width:180px;margin:0;">
          <select name="project_id">
            <option value="">All projects</option>
            <?php foreach($projects as $p): ?>
            <option value="<?= $p['id'] ?>" <?= $projectFilter==$p['id']?'selected':'' ?>><?= htmlspecialchars($p['project_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn"><i class="ti ti-search"></i>Filter</button>
        <?php if($search || $projectFilter): ?><a href="index.php" class="btn btn-ghost"><i class="ti ti-x"></i>Clear</a><?php endif; ?>
      </form>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Project</th>
            <th>Crew</th>
            <th>Conditions</th>
            <th>Work summary</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($logs)): ?>
          <tr><td colspan="6" style="text-align:center;padding:32px;color:#9ca3af;">
            No logs found. <a href="create.php">Create the first one.</a>
          </td></tr>
          <?php else: foreach($logs as $log):
            $wIcon = $weatherIcons[$log['weather']] ?? 'ti-cloud';
          ?>
          <tr>
            <td style="font-size:12px;color:#6b7280;white-space:nowrap;"><?= date('M j, Y', strtotime($log['log_date'])) ?></td>
            <td style="font-weight:600;"><?= htmlspecialchars($log['project_name'] ?? '—') ?></td>
            <td><?= $log['crew_count'] ?? 0 ?> workers</td>
            <td>
              <span style="display:inline-flex;align-items:center;gap:4px;font-size:12px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:20px;padding:2px 8px;">
                <i class="ti <?= $wIcon ?>" style="font-size:12px;"></i>
                <?= htmlspecialchars($log['weather'] ?? '') ?>
              </span>
            </td>
            <td style="color:#6b7280;max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
              <?= htmlspecialchars(substr($log['work_completed'] ?? '', 0, 80)) ?><?= strlen($log['work_completed'] ?? '') > 80 ? '…' : '' ?>
            </td>
            <td style="text-align:right;white-space:nowrap;">
              <a href="view.php?id=<?= $log['id'] ?>" class="btn btn-sm">View</a>
              <a href="edit.php?id=<?= $log['id'] ?>" class="btn btn-sm btn-ghost" style="margin-left:4px"><i class="ti ti-edit"></i></a>
              <a href="delete.php?id=<?= $log['id'] ?>" class="btn btn-sm btn-ghost" onclick="return confirm('Delete this log?')" style="margin-left:2px;color:#dc2626;"><i class="ti ti-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>
<?php include '../layouts/footer.php'; ?>
