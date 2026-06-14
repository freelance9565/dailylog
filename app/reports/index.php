<?php
$pageTitle = 'Reports';
require_once '../../config/database.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

// Quick stats for the cards
$thisMonth = date('Y-m-01');
$today     = date('Y-m-d');
$monthLogs = $pdo->query("SELECT COUNT(*) FROM daily_logs WHERE log_date >= '$thisMonth'")->fetchColumn();
$monthHrs  = $pdo->query("SELECT COALESCE(SUM(crew_hours),0) FROM daily_logs WHERE log_date >= '$thisMonth'")->fetchColumn();
?>
<div class="main-content">
  <div class="topbar">
    <div class="topbar-title">Reports</div>
  </div>
  <div class="page-body">

    <div class="kpi-grid" style="margin-bottom:20px;">
      <div class="kpi-card"><div class="kpi-label">Logs this month</div><div class="kpi-value"><?= $monthLogs ?></div><div class="kpi-delta info"><i class="ti ti-calendar"></i><?= date('F Y') ?></div></div>
      <div class="kpi-card"><div class="kpi-label">Crew hours this month</div><div class="kpi-value"><?= number_format($monthHrs) ?></div><div class="kpi-delta info"><i class="ti ti-clock"></i>Total</div></div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px;">
      <?php foreach([
        ['icon'=>'ti-clock',         'color'=>'#dcfce7','ic'=>'#15803d', 'title'=>'Labor hours',       'desc'=>'Hours by worker, trade, or project with date filters and CSV export.', 'href'=>'labor_hours.php',       'tag'=>''],
        ['icon'=>'ti-bulldozer',     'color'=>'#dbeafe','ic'=>'#1d4ed8', 'title'=>'Equipment hours',    'desc'=>'Machine utilization and idle time by unit, type, or project.',          'href'=>'equipment_hours.php',    'tag'=>''],
        ['icon'=>'ti-calendar-stats','color'=>'#fef3c7','ic'=>'#b45309', 'title'=>'Daily log summary',  'desc'=>'Full log list with weather, crew, hours, and problem flags.',            'href'=>'daily_log_summary.php',  'tag'=>''],
        ['icon'=>'ti-users-group',   'color'=>'#f3e8ff','ic'=>'#7e22ce', 'title'=>'Crew attendance',    'desc'=>'Who worked, which days, on which projects.',                            'href'=>'crew_attendance.php',    'tag'=>'New'],
        ['icon'=>'ti-alert-triangle','color'=>'#fee2e2','ic'=>'#b91c1c', 'title'=>'Delays & problems',  'desc'=>'Delay causes ranked by frequency and days lost.',                        'href'=>'delays.php',             'tag'=>'New'],
        ['icon'=>'ti-file-download', 'color'=>'#f3f4f6','ic'=>'#374151', 'title'=>'Export all logs',    'desc'=>'Download every log in date range as CSV.',                               'href'=>'daily_log_summary.php?export=csv&date_from='.date('Y-01-01').'&date_to='.$today, 'tag'=>'CSV'],
      ] as $r): ?>
      <div class="card" style="display:flex;flex-direction:column;gap:12px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;">
          <div style="width:38px;height:38px;border-radius:9px;background:<?=$r['color']?>;display:flex;align-items:center;justify-content:center;">
            <i class="ti <?=$r['icon']?>" style="color:<?=$r['ic']?>;font-size:19px;"></i>
          </div>
          <?php if($r['tag']): ?><span class="badge badge-blue"><?= $r['tag'] ?></span><?php endif; ?>
        </div>
        <div>
          <div style="font-size:14px;font-weight:600;margin-bottom:4px;"><?= $r['title'] ?></div>
          <div style="font-size:12px;color:#6b7280;line-height:1.5;"><?= $r['desc'] ?></div>
        </div>
        <a href="<?= $r['href'] ?>" class="btn btn-sm" style="align-self:flex-start;margin-top:auto;"><i class="ti ti-arrow-right" style="font-size:12px;"></i>Open report</a>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</div>
<?php include '../layouts/footer.php'; ?>
