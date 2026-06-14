<?php
$pageTitle = 'Edit Worker';
require_once '../../config/database.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id=?"); $stmt->execute([$id]);
$emp = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$emp) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("UPDATE employees SET first_name=?,last_name=?,trade=?,phone=?,email=? WHERE id=?")
        ->execute([$_POST['first_name'],$_POST['last_name'],$_POST['trade'],$_POST['phone'],$_POST['email'],$id]);
    header('Location: index.php'); exit;
}
$emp = array_merge($emp, $_POST ?: []);
$trades = ['Foreman','Superintendent','Project Manager','Carpenter','Ironworker','Pipefitter','Electrician','Welder','Operator','Laborer','Safety Officer','Mason','Concrete Finisher','Roofer','Painter','HVAC Technician','Plumber','Other'];
include '../layouts/header.php'; include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Workforce</a>
    <div class="topbar-title" style="margin-left:8px;">Edit Worker</div>
  </div>
  <div class="page-body">
    <form method="post" style="max-width:560px;">
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Worker information</div>
        <div class="form-row form-row-2">
          <div class="field"><label>First name *</label><input name="first_name" value="<?=htmlspecialchars($emp['first_name']??'')?>" required></div>
          <div class="field"><label>Last name *</label><input name="last_name" value="<?=htmlspecialchars($emp['last_name']??'')?>" required></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Trade / role</label>
            <select name="trade">
              <option value="">— Select trade —</option>
              <?php foreach($trades as $t): ?><option value="<?=$t?>" <?=$emp['trade']===$t?'selected':''?>><?=$t?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Phone</label><input name="phone" type="tel" value="<?=htmlspecialchars($emp['phone']??'')?>"></div>
          <div class="field"><label>Email</label><input name="email" type="email" value="<?=htmlspecialchars($emp['email']??'')?>"></div>
        </div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <a href="index.php" class="btn">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i>Save changes</button>
      </div>
    </form>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
