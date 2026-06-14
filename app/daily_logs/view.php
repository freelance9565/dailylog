<?php
$pageTitle = 'Daily Log';
require_once '../../config/database.php';
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT d.*,p.project_name,p.project_number FROM daily_logs d LEFT JOIN projects p ON p.id=d.project_id WHERE d.id=?");
$stmt->execute([$id]);
$log = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$log) { header('Location: index.php'); exit; }

$assignedEmployees = $pdo->prepare("
    SELECT e.first_name, e.last_name, e.trade, dle.hours_worked
    FROM daily_log_employees dle
    JOIN employees e ON e.id=dle.employee_id
    WHERE dle.daily_log_id=?
    ORDER BY e.last_name
");
$assignedEmployees->execute([$id]);
$assignedEmployees = $assignedEmployees->fetchAll(PDO::FETCH_ASSOC);

$assignedEquipment = $pdo->prepare("
    SELECT eq.equipment_name, eq.equipment_type, dleq.hours_used
    FROM daily_log_equipment dleq
    JOIN equipment eq ON eq.id=dleq.equipment_id
    WHERE dleq.daily_log_id=?
");
$assignedEquipment->execute([$id]);
$assignedEquipment = $assignedEquipment->fetchAll(PDO::FETCH_ASSOC);

$photos = $pdo->prepare("SELECT * FROM daily_log_photos WHERE daily_log_id=?");
$photos->execute([$id]);
$photos = $photos->fetchAll(PDO::FETCH_ASSOC);

$weatherIcons = ['Sunny'=>'ti-sun','Partly Cloudy'=>'ti-cloud-sun','Cloudy'=>'ti-cloud','Rain'=>'ti-droplet','Heavy Rain'=>'ti-cloud-rain','Snow'=>'ti-snowflake'];
$wIcon = $weatherIcons[$log['weather']] ?? 'ti-cloud';

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>All logs</a>
    <div class="topbar-title" style="margin-left:8px;"><?= htmlspecialchars($log['project_name'] ?? 'Daily Log') ?></div>
    <a href="/dailylogapp/app/daily_logs/pdf.php?id=<?= $id ?>&auto=1" class="btn btn-sm" target="_blank"><i class="ti ti-file-invoice"></i>Export PDF</a>
    <a href="edit.php?id=<?= $id ?>" class="btn btn-primary btn-sm" style="margin-left:6px;"><i class="ti ti-edit"></i>Edit</a>
  </div>
  <div class="page-body">

    <?php if(isset($_GET['saved'])): ?>
    <div style="background:#dcfce7;border:1px solid #86efac;border-radius:8px;padding:10px 14px;margin-bottom:14px;color:#15803d;font-size:13px;display:flex;align-items:center;gap:6px;">
      <i class="ti ti-circle-check"></i> Log saved successfully.
    </div>
    <?php endif; ?>

    <div class="log-meta-bar">
      <div class="log-meta-item"><div class="meta-label">Date</div><div class="meta-val"><?= date('M j, Y', strtotime($log['log_date'])) ?></div></div>
      <div class="log-meta-item"><div class="meta-label">Project #</div><div class="meta-val"><?= htmlspecialchars($log['project_number'] ?? '—') ?></div></div>
      <div class="log-meta-item"><div class="meta-label">Weather</div><div class="meta-val"><i class="ti <?= $wIcon ?>"></i> <?= htmlspecialchars($log['weather'] ?? '') ?><?= $log['temperature'] ? ', '.$log['temperature'].'°F' : '' ?></div></div>
      <div class="log-meta-item"><div class="meta-label">Crew count</div><div class="meta-val"><?= $log['crew_count'] ?? 0 ?> workers</div></div>
      <div class="log-meta-item"><div class="meta-label">Crew hours</div><div class="meta-val"><?= $log['crew_hours'] ?? 0 ?> hrs</div></div>
    </div>

    <?php if($log['work_completed']): ?>
    <div class="log-section">
      <div class="log-section-header"><i class="ti ti-checklist" style="color:#15803d;"></i><span>Work completed</span></div>
      <div class="log-section-body"><?= nl2br(htmlspecialchars($log['work_completed'])) ?></div>
    </div>
    <?php endif; ?>

    <?php if($log['problems']): ?>
    <div class="log-section">
      <div class="log-section-header"><i class="ti ti-alert-circle" style="color:#b45309;"></i><span>Problems &amp; delays</span></div>
      <div class="log-section-body"><?= nl2br(htmlspecialchars($log['problems'])) ?></div>
    </div>
    <?php endif; ?>

    <?php if($log['safety_notes']): ?>
    <div class="log-section">
      <div class="log-section-header"><i class="ti ti-shield-check" style="color:#1d4ed8;"></i><span>Safety notes</span></div>
      <div class="log-section-body"><?= nl2br(htmlspecialchars($log['safety_notes'])) ?></div>
    </div>
    <?php endif; ?>

    <?php if($assignedEmployees): ?>
    <div class="log-section">
      <div class="log-section-header"><i class="ti ti-users" style="color:#6b7280;"></i><span>Crew (<?= count($assignedEmployees) ?>)</span></div>
      <div class="log-section-body" style="padding:0;">
        <table class="data-table" style="border-radius:0;">
          <thead><tr><th>Worker</th><th>Trade</th><th style="text-align:right;">Hours</th></tr></thead>
          <tbody>
          <?php foreach($assignedEmployees as $e): ?>
          <tr>
            <td style="font-weight:600;"><?= htmlspecialchars($e['first_name'].' '.$e['last_name']) ?></td>
            <td style="color:#6b7280;"><?= htmlspecialchars($e['trade'] ?? '') ?></td>
            <td style="text-align:right;"><?= $e['hours_worked'] ?></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>

    <?php if($assignedEquipment): ?>
    <div class="log-section">
      <div class="log-section-header"><i class="ti ti-bulldozer" style="color:#6b7280;"></i><span>Equipment (<?= count($assignedEquipment) ?>)</span></div>
      <div class="log-section-body" style="padding:0;">
        <table class="data-table" style="border-radius:0;">
          <thead><tr><th>Equipment</th><th>Type</th><th style="text-align:right;">Hours</th></tr></thead>
          <tbody>
          <?php foreach($assignedEquipment as $e): ?>
          <tr>
            <td style="font-weight:600;"><?= htmlspecialchars($e['equipment_name']) ?></td>
            <td style="color:#6b7280;"><?= htmlspecialchars($e['equipment_type'] ?? '') ?></td>
            <td style="text-align:right;"><?= $e['hours_used'] ?></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>

    <?php if($photos): ?>
    <div class="log-section">
      <div class="log-section-header"><i class="ti ti-photo" style="color:#6b7280;"></i><span>Photos (<?= count($photos) ?>)</span></div>
      <div class="log-section-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:10px;">
          <?php foreach($photos as $photo): ?>
          <a href="/dailylogapp/<?= htmlspecialchars($photo['file_path']) ?>" target="_blank">
            <img src="/dailylogapp/<?= htmlspecialchars($photo['file_path']) ?>" alt="Site photo"
                 style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:8px;border:1px solid #e5e7eb;">
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

  </div>
</div>
<?php include '../layouts/footer.php'; ?>
