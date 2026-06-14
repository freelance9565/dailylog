<?php
$pageTitle = 'New Project';
require_once '../../config/database.php';
$customers = $pdo->query("SELECT id, company_name FROM customers ORDER BY company_name")->fetchAll(PDO::FETCH_ASSOC);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['project_name'])) $errors[] = 'Project name is required.';
    if (empty($errors)) {
        $pdo->prepare("INSERT INTO projects (customer_id,project_number,project_name,address,start_date,end_date,status,description,percent_complete) VALUES (?,?,?,?,?,?,?,?,?)")
            ->execute([$_POST['customer_id']??null,$_POST['project_number'],$_POST['project_name'],$_POST['address'],$_POST['start_date']??null,$_POST['end_date']??null,$_POST['status'],$_POST['description'],0]);
        header('Location: index.php'); exit;
    }
}
include '../layouts/header.php'; include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Projects</a>
    <div class="topbar-title" style="margin-left:8px;">New Project</div>
  </div>
  <div class="page-body">
    <?php if($errors): ?><div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;padding:10px 14px;margin-bottom:14px;color:#b91c1c;font-size:13px;"><?php foreach($errors as $e): ?><div><i class="ti ti-alert-circle"></i> <?=htmlspecialchars($e)?></div><?php endforeach; ?></div><?php endif; ?>
    <form method="post">
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Project details</div>
        <div class="form-row form-row-2">
          <div class="field"><label>Project name *</label><input name="project_name" value="<?=htmlspecialchars($_POST['project_name']??'')?>" required placeholder="e.g. Riverside Bridge Retrofit"></div>
          <div class="field"><label>Project number</label><input name="project_number" value="<?=htmlspecialchars($_POST['project_number']??'')?>" placeholder="e.g. 2024-041"></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Customer</label>
            <select name="customer_id">
              <option value="">— No customer —</option>
              <?php foreach($customers as $c): ?><option value="<?=$c['id']?>" <?=($_POST['customer_id']??'')==$c['id']?'selected':''?>><?=htmlspecialchars($c['company_name'])?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label>Status</label>
            <select name="status">
              <?php foreach(['Planning','Active','On Hold','Completed','Closed'] as $s): ?><option <?=($_POST['status']??'Active')===$s?'selected':''?>><?=$s?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row" style="grid-template-columns:1fr;">
          <div class="field"><label>Address / location</label><input name="address" value="<?=htmlspecialchars($_POST['address']??'')?>" placeholder="Site address"></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Start date</label><input type="date" name="start_date" value="<?=htmlspecialchars($_POST['start_date']??'')?>"></div>
          <div class="field"><label>End date</label><input type="date" name="end_date" value="<?=htmlspecialchars($_POST['end_date']??'')?>"></div>
        </div>
        <div class="field"><label>Description</label><textarea name="description" placeholder="Project scope, notes…"><?=htmlspecialchars($_POST['description']??'')?></textarea></div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <a href="index.php" class="btn">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i>Save project</button>
      </div>
    </form>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
