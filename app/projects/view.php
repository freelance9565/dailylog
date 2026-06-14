<?php
$pageTitle = 'Project';
require_once '../../config/database.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*,c.company_name FROM projects p LEFT JOIN customers c ON c.id=p.customer_id WHERE p.id=?");
$stmt->execute([$id]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$project) { header('Location: index.php'); exit; }

$logCount   = $pdo->prepare("SELECT COUNT(*) FROM daily_logs WHERE project_id=?"); $logCount->execute([$id]); $logCount=$logCount->fetchColumn();
$laborHours = $pdo->prepare("SELECT COALESCE(SUM(crew_hours),0) FROM daily_logs WHERE project_id=?"); $laborHours->execute([$id]); $laborHours=$laborHours->fetchColumn();
$lastLog    = $pdo->prepare("SELECT log_date FROM daily_logs WHERE project_id=? ORDER BY log_date DESC LIMIT 1"); $lastLog->execute([$id]); $lastLog=$lastLog->fetchColumn();

$recentLogs = $pdo->prepare("SELECT d.* FROM daily_logs d WHERE d.project_id=? ORDER BY d.log_date DESC LIMIT 10");
$recentLogs->execute([$id]);
$recentLogs = $recentLogs->fetchAll(PDO::FETCH_ASSOC);

$badgeClass = $project['status']==='Active'?'badge-green':($project['status']==='Hold'||$project['status']==='Pending'?'badge-amber':'badge-gray');
include '../layouts/header.php';
include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Projects</a>
    <div class="topbar-title" style="margin-left:8px;"><?= htmlspecialchars($project['project_name']) ?></div>
    <a href="/dailylogapp/app/daily_logs/create.php?project_id=<?= $id ?>" class="btn btn-primary btn-sm"><i class="ti ti-plus"></i>New log</a>
    <a href="edit.php?id=<?= $id ?>" class="btn btn-sm" style="margin-left:6px;"><i class="ti ti-edit"></i>Edit</a>
  </div>
  <div class="page-body">

    <div class="log-meta-bar" style="margin-bottom:20px;">
      <div class="log-meta-item"><div class="meta-label">Project #</div><div class="meta-val"><?= htmlspecialchars($project['project_number'] ?? '—') ?></div></div>
      <div class="log-meta-item"><div class="meta-label">Customer</div><div class="meta-val"><?= htmlspecialchars($project['company_name'] ?? '—') ?></div></div>
      <div class="log-meta-item"><div class="meta-label">Status</div><div class="meta-val"><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($project['status'] ?? '') ?></span></div></div>
      <?php if($project['start_date']): ?><div class="log-meta-item"><div class="meta-label">Start date</div><div class="meta-val"><?= date('M j, Y', strtotime($project['start_date'])) ?></div></div><?php endif; ?>
    </div>

    <div class="kpi-grid" style="margin-bottom:20px;">
      <div class="kpi-card"><div class="kpi-label">Total logs</div><div class="kpi-value"><?= $logCount ?></div></div>
      <div class="kpi-card"><div class="kpi-label">Labor hours</div><div class="kpi-value"><?= number_format($laborHours) ?></div></div>
      <div class="kpi-card"><div class="kpi-label">Last activity</div><div class="kpi-value" style="font-size:16px;"><?= $lastLog ? date('M j', strtotime($lastLog)) : '—' ?></div></div>
    </div>

    <div class="card">
      <div class="card-header">
        <div class="card-title">Recent daily logs</div>
        <a href="/dailylogapp/app/daily_logs/index.php?project_id=<?= $id ?>" class="btn btn-sm btn-ghost">View all</a>
      </div>
      <?php if(empty($recentLogs)): ?>
      <p style="color:#9ca3af;font-size:13px;text-align:center;padding:20px 0">No logs yet. <a href="/dailylogapp/app/daily_logs/create.php">Create the first one.</a></p>
      <?php else: ?>
      <table class="data-table" style="margin:-1px;">
        <thead><tr><th>Date</th><th>Weather</th><th>Crew</th><th>Summary</th><th></th></tr></thead>
        <tbody>
          <?php foreach($recentLogs as $log): ?>
          <tr>
            <td style="white-space:nowrap;font-size:12px;color:#6b7280;"><?= date('M j, Y', strtotime($log['log_date'])) ?></td>
            <td><?= htmlspecialchars($log['weather'] ?? '') ?></td>
            <td><?= $log['crew_count'] ?? 0 ?></td>
            <td style="color:#6b7280;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars(substr($log['work_completed']??'',0,70)) ?></td>
            <td style="text-align:right;"><a href="/dailylogapp/app/daily_logs/view.php?id=<?= $log['id'] ?>" class="btn btn-sm">View</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>

  </div>
</div>
<?php include '../layouts/footer.php'; ?>
