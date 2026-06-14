<?php
$currentPath = $_SERVER['PHP_SELF'] ?? '';
function navActive($path) {
    global $currentPath;
    return strpos($currentPath, $path) !== false ? ' active' : '';
}
?>
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="sidebar-brand-icon"><i class="ti ti-clipboard-list"></i></div>
    <div>
      <div class="sidebar-brand-name">DailyLog</div>
      <div class="sidebar-brand-sub">Field Operations</div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Overview</div>
    <a href="/dailylogapp/app/dashboard/" class="<?= trim(navActive('/dashboard')) ?>"><i class="ti ti-layout-dashboard"></i>Dashboard</a>

    <div class="nav-section">Logs</div>
    <a href="/dailylogapp/app/daily_logs/index.php"  class="<?= trim(navActive('/daily_logs/index').navActive('/daily_logs/view')) ?>"><i class="ti ti-file-text"></i>All logs</a>
    <a href="/dailylogapp/app/daily_logs/create.php" class="<?= trim(navActive('/daily_logs/create').navActive('/daily_logs/edit')) ?>"><i class="ti ti-plus"></i>New log</a>
    <a href="/dailylogapp/app/photos/index.php"      class="<?= trim(navActive('/photos')) ?>"><i class="ti ti-photo"></i>Site photos</a>

    <div class="nav-section">Work</div>
    <a href="/dailylogapp/app/projects/index.php"    class="<?= trim(navActive('/projects')) ?>"><i class="ti ti-building-skyscraper"></i>Projects</a>
    <a href="/dailylogapp/app/customers/index.php"   class="<?= trim(navActive('/customers')) ?>"><i class="ti ti-building"></i>Customers</a>
    <a href="/dailylogapp/app/employees/index.php"   class="<?= trim(navActive('/employees')) ?>"><i class="ti ti-users"></i>Workforce</a>
    <a href="/dailylogapp/app/equipment/index.php"   class="<?= trim(navActive('/equipment')) ?>"><i class="ti ti-bulldozer"></i>Equipment</a>

    <div class="nav-section">Reports</div>
    <a href="/dailylogapp/app/reports/index.php"           class="<?= trim(navActive('/reports/index')) ?>"><i class="ti ti-chart-bar"></i>Reports</a>
    <a href="/dailylogapp/app/reports/labor_hours.php"     class="<?= trim(navActive('/labor_hours')) ?>" style="font-size:12px;padding-left:28px;"><i class="ti ti-clock"></i>Labor hours</a>
    <a href="/dailylogapp/app/reports/equipment_hours.php" class="<?= trim(navActive('/equipment_hours')) ?>" style="font-size:12px;padding-left:28px;"><i class="ti ti-bulldozer"></i>Equipment hrs</a>
    <a href="/dailylogapp/app/reports/daily_log_summary.php" class="<?= trim(navActive('/daily_log_summary')) ?>" style="font-size:12px;padding-left:28px;"><i class="ti ti-calendar-stats"></i>Log summary</a>
    <a href="/dailylogapp/app/reports/crew_attendance.php" class="<?= trim(navActive('/crew_attendance')) ?>" style="font-size:12px;padding-left:28px;"><i class="ti ti-users-group"></i>Attendance</a>
    <a href="/dailylogapp/app/reports/delays.php"          class="<?= trim(navActive('/delays')) ?>" style="font-size:12px;padding-left:28px;"><i class="ti ti-alert-triangle"></i>Delays</a>
  </nav>
  <div class="sidebar-footer">
    <a href="/dailylogapp/app/settings/company.php" class="<?= trim(navActive('/settings')) ?>"><i class="ti ti-settings"></i>Settings</a>
  </div>
</aside>
