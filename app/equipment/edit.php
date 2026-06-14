<?php
$pageTitle = 'Edit Equipment';
require_once '../../config/database.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM equipment WHERE id=?"); $stmt->execute([$id]);
$eq = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$eq) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("UPDATE equipment SET equipment_name=?,equipment_type=?,serial_number=?,status=?,manufacturer=?,model=?,asset_number=?,year_acquired=?,notes=? WHERE id=?")
        ->execute([$_POST['equipment_name'],$_POST['equipment_type'],$_POST['serial_number'],$_POST['status'],$_POST['manufacturer'],$_POST['model'],$_POST['asset_number'],$_POST['year_acquired']??null,$_POST['notes'],$id]);
    header('Location: index.php'); exit;
}
$eq = array_merge($eq, $_POST ?: []);
$types = ['Heavy Equipment','Crane','Pump','Compact Equipment','Truck','Trailer','Tool','Generator','Compressor','Other'];
include '../layouts/header.php'; include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Equipment</a>
    <div class="topbar-title" style="margin-left:8px;">Edit Equipment</div>
  </div>
  <div class="page-body">
    <form method="post" style="max-width:600px;">
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Equipment details</div>
        <div class="form-row form-row-2">
          <div class="field"><label>Equipment name *</label><input name="equipment_name" value="<?=htmlspecialchars($eq['equipment_name']??'')?>" required></div>
          <div class="field"><label>Type</label>
            <select name="equipment_type">
              <option value="">— Select type —</option>
              <?php foreach($types as $t): ?><option value="<?=$t?>" <?=$eq['equipment_type']===$t?'selected':''?>><?=$t?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Manufacturer</label><input name="manufacturer" value="<?=htmlspecialchars($eq['manufacturer']??'')?>"></div>
          <div class="field"><label>Model</label><input name="model" value="<?=htmlspecialchars($eq['model']??'')?>"></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Serial number</label><input name="serial_number" value="<?=htmlspecialchars($eq['serial_number']??'')?>"></div>
          <div class="field"><label>Asset number</label><input name="asset_number" value="<?=htmlspecialchars($eq['asset_number']??'')?>"></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Year acquired</label><input name="year_acquired" type="number" value="<?=htmlspecialchars($eq['year_acquired']??'')?>"></div>
          <div class="field"><label>Status</label>
            <select name="status">
              <?php foreach(['Active','Idle','Service','Retired'] as $s): ?><option <?=$eq['status']===$s?'selected':''?>><?=$s?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="field"><label>Notes</label><textarea name="notes" style="min-height:60px;"><?=htmlspecialchars($eq['notes']??'')?></textarea></div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <a href="index.php" class="btn">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i>Save changes</button>
      </div>
    </form>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
