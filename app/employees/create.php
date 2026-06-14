<?php
$pageTitle = 'Add Worker';
require_once '../../config/database.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['first_name'])) $errors[] = 'First name is required.';
    if (empty($_POST['last_name']))  $errors[] = 'Last name is required.';
    if (empty($errors)) {
        $pdo->prepare("INSERT INTO employees (first_name,last_name,trade,phone,email) VALUES (?,?,?,?,?)")
            ->execute([$_POST['first_name'],$_POST['last_name'],$_POST['trade'],$_POST['phone'],$_POST['email']]);
        header('Location: index.php'); exit;
    }
}
$trades = ['Foreman','Superintendent','Project Manager','Carpenter','Ironworker','Pipefitter','Electrician','Welder','Operator','Laborer','Safety Officer','Mason','Concrete Finisher','Roofer','Painter','HVAC Technician','Plumber','Other'];
include '../layouts/header.php'; include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Workforce</a>
    <div class="topbar-title" style="margin-left:8px;">Add Worker</div>
  </div>
  <div class="page-body">
    <?php if($errors): ?><div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;padding:10px 14px;margin-bottom:14px;color:#b91c1c;font-size:13px;"><?php foreach($errors as $e): ?><div><i class="ti ti-alert-circle"></i> <?=htmlspecialchars($e)?></div><?php endforeach; ?></div><?php endif; ?>
    <form method="post" style="max-width:560px;">
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Worker information</div>
        <div class="form-row form-row-2">
          <div class="field"><label>First name *</label><input name="first_name" value="<?=htmlspecialchars($_POST['first_name']??'')?>" required></div>
          <div class="field"><label>Last name *</label><input name="last_name" value="<?=htmlspecialchars($_POST['last_name']??'')?>" required></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Trade / role</label>
            <select name="trade">
              <option value="">— Select trade —</option>
              <?php foreach($trades as $t): ?><option value="<?=$t?>" <?=($_POST['trade']??'')===$t?'selected':''?>><?=$t?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Phone</label><input name="phone" type="tel" value="<?=htmlspecialchars($_POST['phone']??'')?>" placeholder="(555) 000-0000"></div>
          <div class="field"><label>Email</label><input name="email" type="email" value="<?=htmlspecialchars($_POST['email']??'')?>" placeholder="worker@company.com"></div>
        </div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <a href="index.php" class="btn">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i>Save worker</button>
      </div>
    </form>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
