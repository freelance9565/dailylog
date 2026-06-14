<?php
$pageTitle = 'New Daily Log';
require_once '../../config/database.php';

$projects  = $pdo->query("SELECT id, project_name FROM projects ORDER BY project_name")->fetchAll(PDO::FETCH_ASSOC);
$employees = $pdo->query("SELECT * FROM employees ORDER BY last_name, first_name")->fetchAll(PDO::FETCH_ASSOC);
$equipment = $pdo->query("SELECT * FROM equipment ORDER BY equipment_name")->fetchAll(PDO::FETCH_ASSOC);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['project_id'])) $errors[] = 'Project is required.';
    if (empty($_POST['log_date']))   $errors[] = 'Date is required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO daily_logs
            (project_id,log_date,weather,temperature,work_completed,problems,delay_reason,crew_count,crew_hours,equipment_onsite,safety_notes)
            VALUES (?,?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            $_POST['project_id'],
            $_POST['log_date'],
            $_POST['weather'],
            $_POST['temperature'] ?? null,
            $_POST['work_completed'] ?? '',
            $_POST['problems'] ?? '',
            $_POST['delay_reason'] ?? '',
            $_POST['crew_count'] ?? 0,
            $_POST['crew_hours'] ?? 0,
            '',
            $_POST['safety_notes'] ?? '',
        ]);
        $logId = $pdo->lastInsertId();

        if (!empty($_POST['employee'])) {
            foreach ($_POST['employee'] as $eid) {
                $h = $_POST['employee_hours'][$eid] ?? 8;
                $pdo->prepare("INSERT INTO daily_log_employees (daily_log_id,employee_id,hours_worked) VALUES (?,?,?)")
                    ->execute([$logId, $eid, $h]);
            }
        }

        if (!empty($_POST['equipment'])) {
            foreach ($_POST['equipment'] as $eqid) {
                $h = $_POST['equipment_hours'][$eqid] ?? 8;
                $pdo->prepare("INSERT INTO daily_log_equipment (daily_log_id,equipment_id,hours_used) VALUES (?,?,?)")
                    ->execute([$logId, $eqid, $h]);
            }
        }

        $uploadDir = '../../uploads/daily_logs/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        if (!empty($_FILES['photos']['name'][0])) {
            foreach ($_FILES['photos']['tmp_name'] as $k => $tmp) {
                if (empty($tmp)) continue;
                $filename = time().'_'.$k.'_'.basename($_FILES['photos']['name'][$k]);
                move_uploaded_file($tmp, $uploadDir.$filename);
                $pdo->prepare("INSERT INTO daily_log_photos (daily_log_id,file_name,file_path) VALUES (?,?,?)")
                    ->execute([$logId, $filename, 'uploads/daily_logs/'.$filename]);
            }
        }

        header("Location: view.php?id=$logId&saved=1");
        exit;
    }
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm" style="margin-right:4px;"><i class="ti ti-arrow-left"></i></a>
    <div class="topbar-title">New Daily Log</div>
  </div>
  <div class="page-body">

    <?php if($errors): ?>
    <div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;padding:10px 14px;margin-bottom:14px;color:#b91c1c;font-size:13px;">
      <?php foreach($errors as $e): ?><div><i class="ti ti-alert-circle"></i> <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Site conditions</div>
        <div class="form-row form-row-3">
          <div class="field">
            <label>Project *</label>
            <select name="project_id" required>
              <option value="">— Select project —</option>
              <?php foreach($projects as $p): ?>
              <option value="<?= $p['id'] ?>" <?= ($_POST['project_id']??'')==$p['id']?'selected':'' ?>><?= htmlspecialchars($p['project_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label>Date *</label>
            <input type="date" name="log_date" value="<?= $_POST['log_date'] ?? date('Y-m-d') ?>" required>
          </div>
          <div class="field">
            <label>Weather</label>
            <select name="weather">
              <?php foreach(['Sunny','Partly Cloudy','Cloudy','Overcast','Rain','Heavy Rain','Snow','Fog','Wind'] as $w): ?>
              <option <?= ($_POST['weather']??'')===$w?'selected':'' ?>><?= $w ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row form-row-4">
          <div class="field">
            <label>Temperature (°F)</label>
            <input type="number" name="temperature" value="<?= htmlspecialchars($_POST['temperature'] ?? '') ?>" placeholder="e.g. 72">
          </div>
          <div class="field">
            <label>Crew count</label>
            <input type="number" name="crew_count" value="<?= htmlspecialchars($_POST['crew_count'] ?? '') ?>" placeholder="0">
          </div>
          <div class="field">
            <label>Total crew hours</label>
            <input type="number" name="crew_hours" step="0.25" value="<?= htmlspecialchars($_POST['crew_hours'] ?? '') ?>" placeholder="0">
          </div>
        </div>
      </div>

      <?php if($employees): ?>
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Crew assignments</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
          <div style="font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.07em;padding:0 0 6px;">Worker</div>
          <div style="font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.07em;padding:0 0 6px 10px;">Hours</div>
        </div>
        <?php foreach($employees as $emp): ?>
        <div class="crew-assign-row">
          <label style="display:flex;align-items:center;gap:8px;flex:1;cursor:pointer;font-size:13px;">
            <input type="checkbox" name="employee[]" value="<?= $emp['id'] ?>" style="accent-color:#b86b10;">
            <span class="crew-name"><?= htmlspecialchars($emp['first_name'].' '.$emp['last_name']) ?></span>
          </label>
          <span class="crew-trade"><?= htmlspecialchars($emp['trade'] ?? '') ?></span>
          <input type="number" step="0.25" min="0" max="24" class="hours-input"
                 name="employee_hours[<?= $emp['id'] ?>]" value="8">
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <?php if($equipment): ?>
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Equipment on-site</div>
        <?php foreach($equipment as $eq): ?>
        <div class="crew-assign-row">
          <label style="display:flex;align-items:center;gap:8px;flex:1;cursor:pointer;font-size:13px;">
            <input type="checkbox" name="equipment[]" value="<?= $eq['id'] ?>" style="accent-color:#b86b10;">
            <span class="crew-name"><?= htmlspecialchars($eq['equipment_name']) ?></span>
          </label>
          <span class="crew-trade" style="font-size:11px;color:#9ca3af;"><?= htmlspecialchars($eq['equipment_type'] ?? '') ?></span>
          <input type="number" step="0.25" min="0" max="24" class="hours-input"
                 name="equipment_hours[<?= $eq['id'] ?>]" value="8">
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Field notes</div>
        <div class="form-row form-row-2">
          <div class="field">
            <label>Work completed</label>
            <textarea name="work_completed" placeholder="Describe work completed today…"><?= htmlspecialchars($_POST['work_completed'] ?? '') ?></textarea>
          </div>
          <div class="field">
            <label>Problems &amp; delays</label>
            <textarea name="problems" placeholder="Any issues, delays, or blockers…"><?= htmlspecialchars($_POST['problems'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="form-row form-row-2">
          <div class="field">
            <label>Delay reason</label>
            <textarea name="delay_reason" style="min-height:60px;" placeholder="Reason for any delays…"><?= htmlspecialchars($_POST['delay_reason'] ?? '') ?></textarea>
          </div>
          <div class="field">
            <label>Safety notes</label>
            <textarea name="safety_notes" style="min-height:60px;" placeholder="Toolbox talk topics, incidents, PPE observations…"><?= htmlspecialchars($_POST['safety_notes'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="field">
          <label>Site photos</label>
          <input type="file" name="photos[]" multiple accept="image/*">
        </div>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <a href="index.php" class="btn">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i>Save log</button>
      </div>

    </form>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
