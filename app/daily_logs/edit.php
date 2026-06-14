<?php
$pageTitle = 'Edit Daily Log';
require_once '../../config/database.php';
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM daily_logs WHERE id=?");
$stmt->execute([$id]);
$log = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$log) { header('Location: index.php'); exit; }

$projects  = $pdo->query("SELECT id, project_name FROM projects ORDER BY project_name")->fetchAll(PDO::FETCH_ASSOC);
$employees = $pdo->query("SELECT * FROM employees ORDER BY last_name, first_name")->fetchAll(PDO::FETCH_ASSOC);
$equipment = $pdo->query("SELECT * FROM equipment ORDER BY equipment_name")->fetchAll(PDO::FETCH_ASSOC);

$assignedEmployees = $pdo->prepare("SELECT employee_id, hours_worked FROM daily_log_employees WHERE daily_log_id=?")->execute([$id]) ? [] : [];
$empStmt = $pdo->prepare("SELECT employee_id, hours_worked FROM daily_log_employees WHERE daily_log_id=?");
$empStmt->execute([$id]);
$assignedEmpMap = [];
foreach ($empStmt->fetchAll(PDO::FETCH_ASSOC) as $r) $assignedEmpMap[$r['employee_id']] = $r['hours_worked'];

$eqStmt = $pdo->prepare("SELECT equipment_id, hours_used FROM daily_log_equipment WHERE daily_log_id=?");
$eqStmt->execute([$id]);
$assignedEqMap = [];
foreach ($eqStmt->fetchAll(PDO::FETCH_ASSOC) as $r) $assignedEqMap[$r['equipment_id']] = $r['hours_used'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("UPDATE daily_logs SET project_id=?,log_date=?,weather=?,temperature=?,work_completed=?,problems=?,delay_reason=?,crew_count=?,crew_hours=?,safety_notes=? WHERE id=?")
        ->execute([$_POST['project_id'],$_POST['log_date'],$_POST['weather'],$_POST['temperature']??null,$_POST['work_completed']??'',$_POST['problems']??'',$_POST['delay_reason']??'',$_POST['crew_count']??0,$_POST['crew_hours']??0,$_POST['safety_notes']??'',$id]);

    $pdo->prepare("DELETE FROM daily_log_employees WHERE daily_log_id=?")->execute([$id]);
    if (!empty($_POST['employee'])) {
        foreach ($_POST['employee'] as $eid) {
            $pdo->prepare("INSERT INTO daily_log_employees (daily_log_id,employee_id,hours_worked) VALUES (?,?,?)")->execute([$id,$eid,$_POST['employee_hours'][$eid]??8]);
        }
    }
    $pdo->prepare("DELETE FROM daily_log_equipment WHERE daily_log_id=?")->execute([$id]);
    if (!empty($_POST['equipment'])) {
        foreach ($_POST['equipment'] as $eqid) {
            $pdo->prepare("INSERT INTO daily_log_equipment (daily_log_id,equipment_id,hours_used) VALUES (?,?,?)")->execute([$id,$eqid,$_POST['equipment_hours'][$eqid]??8]);
        }
    }
    header("Location: view.php?id=$id&saved=1"); exit;
}

$log = array_merge($log, $_POST ?: []);
include '../layouts/header.php';
include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="view.php?id=<?= $id ?>" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Back</a>
    <div class="topbar-title" style="margin-left:8px;">Edit Daily Log</div>
  </div>
  <div class="page-body">
    <form method="post">
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Site conditions</div>
        <div class="form-row form-row-3">
          <div class="field"><label>Project</label>
            <select name="project_id">
              <?php foreach($projects as $p): ?>
              <option value="<?=$p['id']?>" <?=$log['project_id']==$p['id']?'selected':''?>><?=htmlspecialchars($p['project_name'])?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label>Date</label><input type="date" name="log_date" value="<?=htmlspecialchars($log['log_date'])?>"></div>
          <div class="field"><label>Weather</label>
            <select name="weather">
              <?php foreach(['Sunny','Partly Cloudy','Cloudy','Overcast','Rain','Heavy Rain','Snow','Fog','Wind'] as $w): ?>
              <option <?=$log['weather']===$w?'selected':''?>><?=$w?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row form-row-4">
          <div class="field"><label>Temperature (°F)</label><input type="number" name="temperature" value="<?=htmlspecialchars($log['temperature']??'')?>"></div>
          <div class="field"><label>Crew count</label><input type="number" name="crew_count" value="<?=htmlspecialchars($log['crew_count']??0)?>"></div>
          <div class="field"><label>Crew hours</label><input type="number" name="crew_hours" step="0.25" value="<?=htmlspecialchars($log['crew_hours']??0)?>"></div>
        </div>
      </div>

      <?php if($employees): ?>
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Crew assignments</div>
        <?php foreach($employees as $emp): $checked = isset($assignedEmpMap[$emp['id']]); $hrs = $assignedEmpMap[$emp['id']] ?? 8; ?>
        <div class="crew-assign-row">
          <label style="display:flex;align-items:center;gap:8px;flex:1;cursor:pointer;font-size:13px;">
            <input type="checkbox" name="employee[]" value="<?=$emp['id']?>" style="accent-color:#b86b10;" <?=$checked?'checked':''?>>
            <?=htmlspecialchars($emp['first_name'].' '.$emp['last_name'])?>
          </label>
          <span class="crew-trade"><?=htmlspecialchars($emp['trade']??'')?></span>
          <input type="number" step="0.25" class="hours-input" name="employee_hours[<?=$emp['id']?>]" value="<?=$hrs?>">
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Field notes</div>
        <div class="form-row form-row-2">
          <div class="field"><label>Work completed</label><textarea name="work_completed"><?=htmlspecialchars($log['work_completed']??'')?></textarea></div>
          <div class="field"><label>Problems &amp; delays</label><textarea name="problems"><?=htmlspecialchars($log['problems']??'')?></textarea></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Delay reason</label><textarea name="delay_reason" style="min-height:60px"><?=htmlspecialchars($log['delay_reason']??'')?></textarea></div>
          <div class="field"><label>Safety notes</label><textarea name="safety_notes" style="min-height:60px"><?=htmlspecialchars($log['safety_notes']??'')?></textarea></div>
        </div>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <a href="view.php?id=<?=$id?>" class="btn">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i>Save changes</button>
      </div>
    </form>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
