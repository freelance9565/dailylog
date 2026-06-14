<?php

$pageTitle = 'Dashboard';

require_once '../../config/database.php';

include '../layouts/header.php';
include '../layouts/sidebar.php';

$activeProjects  = $pdo->query("SELECT COUNT(*) FROM projects WHERE status='Active'")->fetchColumn();
$todayLogs       = $pdo->query("SELECT COUNT(*) FROM daily_logs WHERE log_date=CURDATE()")->fetchColumn();
$totalEmployees  = $pdo->query("SELECT COUNT(*) FROM employees")->fetchColumn();
$totalEquipment  = $pdo->query("SELECT COUNT(*) FROM equipment WHERE status='Active'")->fetchColumn();

$recentLogs = $pdo->query("
    SELECT d.*, p.project_name
    FROM daily_logs d
    LEFT JOIN projects p ON p.id=d.project_id
    ORDER BY d.log_date DESC, d.id DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

$activeProjectsList = $pdo->query("
    SELECT p.*, c.company_name
    FROM projects p
    LEFT JOIN customers c ON c.id=p.customer_id
    WHERE p.status='Active'
    ORDER BY p.project_name
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="main-content">
  <div class="topbar">
    <div class="topbar-title">Operations Dashboard</div>
    <div class="topbar-meta"><i class="ti ti-calendar"></i><?= date('D, M j Y') ?></div>
    <a href="/dailylogapp/app/daily_logs/create.php" class="btn btn-primary"><i class="ti ti-plus"></i>New log</a>
  </div>
  <div class="page-body">

    <div class="kpi-grid">
      <div class="kpi-card">
        <div class="kpi-label">Active projects</div>
        <div class="kpi-value"><?= $activeProjects ?></div>
        <div class="kpi-delta info"><i class="ti ti-building-skyscraper"></i>In progress</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Logs today</div>
        <div class="kpi-value"><?= $todayLogs ?></div>
        <div class="kpi-delta good"><i class="ti ti-check"></i><?= $todayLogs > 0 ? 'Submitted' : 'None yet' ?></div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Workforce</div>
        <div class="kpi-value"><?= $totalEmployees ?></div>
        <div class="kpi-delta info"><i class="ti ti-users"></i>Total workers</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Equipment active</div>
        <div class="kpi-value"><?= $totalEquipment ?></div>
        <div class="kpi-delta good"><i class="ti ti-bulldozer"></i>Units on-site</div>
      </div>
    </div>

    <div class="grid-2">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Recent logs</div>
          <a href="/dailylogapp/app/daily_logs/index.php" class="btn btn-sm btn-ghost">View all</a>
        </div>
        <?php if(empty($recentLogs)): ?>
          <p style="color:#9ca3af;font-size:13px;text-align:center;padding:20px 0">No logs yet. <a href="/dailylogapp/app/daily_logs/create.php">Create the first one.</a></p>
        <?php else: foreach($recentLogs as $log): ?>
        <div style="display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #f3f4f6;">
          <div style="font-size:12px;color:#6b7280;min-width:56px;"><?= date('M j', strtotime($log['log_date'])) ?></div>
          <div style="flex:1">
            <div style="font-size:13px;font-weight:600;color:#111827;"><?= htmlspecialchars($log['project_name'] ?? 'Unknown') ?></div>
            <div style="font-size:11px;color:#9ca3af;"><?= $log['crew_count'] ?? 0 ?> crew &middot; <?= htmlspecialchars($log['weather'] ?? '') ?></div>
          </div>
          <a href="/dailylogapp/app/daily_logs/view.php?id=<?= $log['id'] ?>" class="btn btn-sm">View</a>
        </div>
        <?php endforeach; endif; ?>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title">Active projects</div>
          <a href="/dailylogapp/app/projects/" class="btn btn-sm btn-ghost">View all</a>
        </div>
        <?php if(empty($activeProjectsList)): ?>
          <p style="color:#9ca3af;font-size:13px;text-align:center;padding:20px 0">No active projects. <a href="/dailylogapp/app/projects/create.php">Add one.</a></p>
        <?php else: foreach($activeProjectsList as $proj):
          $abbr = strtoupper(substr($proj['project_name'],0,1) . (strpos($proj['project_name'],' ')!==false ? substr($proj['project_name'],strpos($proj['project_name'],' ')+1,1) : ''));
        ?>
        <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #f3f4f6;">
          <div style="width:30px;height:30px;border-radius:7px;background:#dbeafe;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#1d4ed8;flex-shrink:0;"><?= htmlspecialchars($abbr) ?></div>
          <div style="flex:1;min-width:0;">
            <div style="font-size:13px;font-weight:600;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($proj['project_name']) ?></div>
            <div style="font-size:11px;color:#9ca3af;"><?= htmlspecialchars($proj['project_number'] ?? '') ?></div>
          </div>
          <span class="badge badge-green">Active</span>
        </div>
        <?php endforeach; endif; ?>
      </div>
    </div>

  </div>
</div>
<?php include '../layouts/footer.php'; ?>
