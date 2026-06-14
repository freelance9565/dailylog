<?php
$pageTitle = 'Edit Customer';
require_once '../../config/database.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM customers WHERE id=?"); $stmt->execute([$id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$r) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("UPDATE customers SET company_name=?,contact_name=?,phone=?,email=?,address=?,city=?,province=?,postal_code=?,notes=? WHERE id=?")
        ->execute([$_POST['company_name'],$_POST['contact_name'],$_POST['phone'],$_POST['email'],$_POST['address'],$_POST['city'],$_POST['province'],$_POST['postal_code'],$_POST['notes'],$id]);
    header('Location: index.php'); exit;
}
$r = array_merge($r, $_POST ?: []);
include '../layouts/header.php'; include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Customers</a>
    <div class="topbar-title" style="margin-left:8px;">Edit Customer</div>
  </div>
  <div class="page-body">
    <form method="post" style="max-width:600px;">
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Company information</div>
        <div class="form-row form-row-2">
          <div class="field"><label>Company name *</label><input name="company_name" value="<?=htmlspecialchars($r['company_name']??'')?>" required></div>
          <div class="field"><label>Primary contact</label><input name="contact_name" value="<?=htmlspecialchars($r['contact_name']??'')?>"></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Phone</label><input name="phone" type="tel" value="<?=htmlspecialchars($r['phone']??'')?>"></div>
          <div class="field"><label>Email</label><input name="email" type="email" value="<?=htmlspecialchars($r['email']??'')?>"></div>
        </div>
        <div class="field" style="margin-bottom:12px;"><label>Street address</label><input name="address" value="<?=htmlspecialchars($r['address']??'')?>"></div>
        <div class="form-row form-row-3">
          <div class="field"><label>City</label><input name="city" value="<?=htmlspecialchars($r['city']??'')?>"></div>
          <div class="field"><label>State / Province</label><input name="province" value="<?=htmlspecialchars($r['province']??'')?>"></div>
          <div class="field"><label>Postal code</label><input name="postal_code" value="<?=htmlspecialchars($r['postal_code']??'')?>"></div>
        </div>
        <div class="field"><label>Notes</label><textarea name="notes" style="min-height:60px;"><?=htmlspecialchars($r['notes']??'')?></textarea></div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <a href="index.php" class="btn">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i>Save changes</button>
      </div>
    </form>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
