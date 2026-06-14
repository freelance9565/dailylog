<?php
$pageTitle = 'Edit Project';
require_once '../../config/database.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id=?"); $stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) { header('Location: index.php'); exit; }
$customers = $pdo->query("SELECT id, company_name FROM customers ORDER BY company_name")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("UPDATE projects SET customer_id=?,project_number=?,project_name=?,address=?,start_date=?,end_date=?,status=?,description=?,percent_complete=? WHERE id=?")
        ->execute([$_POST['customer_id']??null,$_POST['project_number'],$_POST['project_name'],$_POST['address'],$_POST['start_date']??null,$_POST['end_date']??null,$_POST['status'],$_POST['description'],$_POST['percent_complete']??0,$id]);
    header("Location: view.php?id=$id"); exit;
}
$p = array_merge($p, $_POST ?: []);
include '../layouts/header.php'; include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="view.php?id=<?=$id?>" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Project</a>
    <div class="topbar-title" style="margin-left:8px;">Edit Project</div>
  </div>
  <div class="page-body">
    <form method="post">
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Project details</div>
        <div class="form-row form-row-2">
          <div class="field"><label>Project name *</label><input name="project_name" value="<?=htmlspecialchars($p['project_name']??'')?>" required></div>
          <div class="field"><label>Project number</label><input name="project_number" value="<?=htmlspecialchars($p['project_number']??'')?>"></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Customer</label>
            <select name="customer_id">
              <option value="">— No customer —</option>
              <?php foreach($customers as $c): ?><option value="<?=$c['id']?>" <?=$p['customer_id']==$c['id']?'selected':''?>><?=htmlspecialchars($c['company_name'])?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label>Status</label>
            <select name="status">
              <?php foreach(['Planning','Active','On Hold','Completed','Closed'] as $s): ?><option <?=$p['status']===$s?'selected':''?>><?=$s?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row" style="grid-template-columns:1fr;">
          <div class="field"><label>Address / location</label><input name="address" value="<?=htmlspecialchars($p['address']??'')?>"></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Start date</label><input type="date" name="start_date" value="<?=htmlspecialchars($p['start_date']??'')?>"></div>
          <div class="field"><label>End date</label><input type="date" name="end_date" value="<?=htmlspecialchars($p['end_date']??'')?>"></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>% complete (0–100)</label><input type="number" min="0" max="100" name="percent_complete" value="<?=htmlspecialchars($p['percent_complete']??0)?>"></div>
        </div>
        <div class="field"><label>Description</label><textarea name="description"><?=htmlspecialchars($p['description']??'')?></textarea></div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <a href="view.php?id=<?=$id?>" class="btn">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i>Save changes</button>
      </div>
    </form>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
