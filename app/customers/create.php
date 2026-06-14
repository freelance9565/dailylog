<?php
$pageTitle = 'Add Customer';
require_once '../../config/database.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['company_name'])) $errors[] = 'Company name is required.';
    if (empty($errors)) {
        $pdo->prepare("INSERT INTO customers (company_name,contact_name,phone,email,address,city,province,postal_code,notes) VALUES (?,?,?,?,?,?,?,?,?)")
            ->execute([$_POST['company_name'],$_POST['contact_name'],$_POST['phone'],$_POST['email'],$_POST['address'],$_POST['city'],$_POST['province'],$_POST['postal_code'],$_POST['notes']]);
        header('Location: index.php'); exit;
    }
}
include '../layouts/header.php'; include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Customers</a>
    <div class="topbar-title" style="margin-left:8px;">Add Customer</div>
  </div>
  <div class="page-body">
    <?php if($errors): ?><div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;padding:10px 14px;margin-bottom:14px;color:#b91c1c;font-size:13px;"><?php foreach($errors as $e): ?><div><i class="ti ti-alert-circle"></i> <?=htmlspecialchars($e)?></div><?php endforeach; ?></div><?php endif; ?>
    <form method="post" style="max-width:600px;">
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Company information</div>
        <div class="form-row form-row-2">
          <div class="field"><label>Company name *</label><input name="company_name" value="<?=htmlspecialchars($_POST['company_name']??'')?>" required></div>
          <div class="field"><label>Primary contact</label><input name="contact_name" value="<?=htmlspecialchars($_POST['contact_name']??'')?>"></div>
        </div>
        <div class="form-row form-row-2">
          <div class="field"><label>Phone</label><input name="phone" type="tel" value="<?=htmlspecialchars($_POST['phone']??'')?>"></div>
          <div class="field"><label>Email</label><input name="email" type="email" value="<?=htmlspecialchars($_POST['email']??'')?>"></div>
        </div>
        <div class="field" style="margin-bottom:12px;"><label>Street address</label><input name="address" value="<?=htmlspecialchars($_POST['address']??'')?>"></div>
        <div class="form-row form-row-3">
          <div class="field"><label>City</label><input name="city" value="<?=htmlspecialchars($_POST['city']??'')?>"></div>
          <div class="field"><label>State / Province</label><input name="province" value="<?=htmlspecialchars($_POST['province']??'')?>"></div>
          <div class="field"><label>Postal code</label><input name="postal_code" value="<?=htmlspecialchars($_POST['postal_code']??'')?>"></div>
        </div>
        <div class="field"><label>Notes</label><textarea name="notes" style="min-height:60px;"><?=htmlspecialchars($_POST['notes']??'')?></textarea></div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <a href="index.php" class="btn">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i>Save customer</button>
      </div>
    </form>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
