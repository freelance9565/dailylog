<?php
$pageTitle = 'Add Equipment';
require_once '../../config/database.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['equipment_name'])) $errors[] = 'Equipment name is required.';
    if (empty($errors)) {
        $pdo->prepare("INSERT INTO equipment (equipment_name,equipment_type,serial_number,status,manufacturer,model,asset_number,year_acquired,notes) VALUES (?,?,?,?,?,?,?,?,?)")
            ->execute([$_POST['equipment_name'],$_POST['equipment_type'],$_POST['serial_number'],$_POST['status'],$_POST['manufacturer'],$_POST['model'],$_POST['asset_number'],$_POST['year_acquired']??null,$_POST['notes']]);
        header('Location: index.php'); exit;
    }
}
$types = ['Heavy Equipment','Crane','Pump','Compact Equipment','Truck','Trailer','Tool','Generator','Compressor','Other'];
include '../layouts/header.php'; include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Equipment</a>
    <div class="topbar-title" style="margin-left:8px;">Add Equipment</div>
  </div>
  <div class="page-body">
    <?php if($errors): ?><div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;padding:10px 14px;margin-bottom:14px;color:#b91c1c;font-size:13px;"><?php foreach($errors as $e): ?><div><i class="ti ti-alert-circle"></i> <?=htmlspecialchars($e)?></div><?php endforeach; ?></div><?php endif; ?>
    <form method="post" style="max-width:600px;">
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Equipment details</div>
        <div class="form-row form-row-2">
          <div class="field"><label>Equipment name *</label><input name="equipment_name" value="<?=htmlspecialchars($_POST['equipment_name']??'')?>" required placeholder="e.g. Cat 336 Excavator"></div>
          <div class="field"><label>Type</label>
            <select name="equipment_type">
              <option value="">— Select type —</option>
              <?php foreach($types as $t): ?><option value="<?=$t?>" <?=($_POST['equipment_type']??'')===$t?'selected':''?>><?=$t?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Manufacturer</label><input name="manufacturer" value="<?=htmlspecialchars($_POST['manufacturer']??'')?>" placeholder="e.g. Caterpillar"></div>
          <div class="field"><label>Model</label><input name="model" value="<?=htmlspecialchars($_POST['model']??'')?>" placeholder="e.g. 336 GC"></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Serial number</label><input name="serial_number" value="<?=htmlspecialchars($_POST['serial_number']??'')?>"></div>
          <div class="field"><label>Asset number</label><input name="asset_number" value="<?=htmlspecialchars($_POST['asset_number']??'')?>"></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Year acquired</label><input name="year_acquired" type="number" min="1950" max="<?=date('Y')+1?>" value="<?=htmlspecialchars($_POST['year_acquired']??'')?>" placeholder="<?=date('Y')?>"></div>
          <div class="field"><label>Status</label>
            <select name="status">
              <?php foreach(['Active','Idle','Service','Retired'] as $s): ?><option <?=($_POST['status']??'Active')===$s?'selected':''?>><?=$s?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="field"><label>Notes</label><textarea name="notes" style="min-height:60px;" placeholder="Maintenance notes, special instructions…"><?=htmlspecialchars($_POST['notes']??'')?></textarea></div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <a href="index.php" class="btn">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i>Save equipment</button>
      </div>
    </form>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
