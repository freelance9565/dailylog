<?php
$pageTitle = 'Company Settings';
require_once '../../config/database.php';

// Ensure settings row exists
$pdo->query("INSERT IGNORE INTO company_settings (id) VALUES (1)");
$settings = $pdo->query("SELECT * FROM company_settings WHERE id=1")->fetch(PDO::FETCH_ASSOC);

$saved = false;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle logo upload
    $logoPath = $settings['company_logo'] ?? '';
    if (!empty($_FILES['logo']['tmp_name'])) {
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
            $errors[] = 'Logo must be a JPG, PNG, GIF, or WebP image.';
        } else {
            $uploadDir = '../../uploads/settings/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $logoFile = 'logo_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['logo']['tmp_name'], $uploadDir . $logoFile);
            $logoPath = 'uploads/settings/' . $logoFile;
        }
    }
    if (empty($errors)) {
        $pdo->prepare("UPDATE company_settings SET company_name=?,company_address=?,company_phone=?,company_email=?,company_logo=? WHERE id=1")
            ->execute([$_POST['company_name'],$_POST['company_address'],$_POST['company_phone'],$_POST['company_email'],$logoPath]);
        $settings = $pdo->query("SELECT * FROM company_settings WHERE id=1")->fetch(PDO::FETCH_ASSOC);
        $saved = true;
    }
}
include '../layouts/header.php'; include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <div class="topbar-title">Company Settings</div>
  </div>
  <div class="page-body">

    <?php if($saved): ?><div style="background:#dcfce7;border:1px solid #86efac;border-radius:8px;padding:10px 14px;margin-bottom:14px;color:#15803d;font-size:13px;display:flex;align-items:center;gap:6px;"><i class="ti ti-circle-check"></i> Settings saved.</div><?php endif; ?>
    <?php if($errors): ?><div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:8px;padding:10px 14px;margin-bottom:14px;color:#b91c1c;font-size:13px;"><?php foreach($errors as $e): ?><div><i class="ti ti-alert-circle"></i> <?=htmlspecialchars($e)?></div><?php endforeach; ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" style="max-width:580px;">
      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Company information</div>
        <div class="field" style="margin-bottom:12px;"><label>Company name</label><input name="company_name" value="<?=htmlspecialchars($settings['company_name']??'')?>" placeholder="e.g. Apex Construction Inc."></div>
        <div class="field" style="margin-bottom:12px;"><label>Address</label><textarea name="company_address" style="min-height:60px;"><?=htmlspecialchars($settings['company_address']??'')?></textarea></div>
        <div class="form-row form-row-2">
          <div class="field"><label>Phone</label><input name="company_phone" type="tel" value="<?=htmlspecialchars($settings['company_phone']??'')?>"></div>
          <div class="field"><label>Email</label><input name="company_email" type="email" value="<?=htmlspecialchars($settings['company_email']??'')?>"></div>
        </div>
      </div>

      <div class="card" style="margin-bottom:14px;">
        <div class="card-title">Company logo</div>
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:12px;">
          <?php if(!empty($settings['company_logo'])): ?>
          <img src="/dailylogapp/<?=htmlspecialchars($settings['company_logo'])?>" alt="Logo" style="height:56px;object-fit:contain;border:1px solid #e5e7eb;border-radius:8px;padding:4px;background:#f9fafb;">
          <?php else: ?>
          <div style="width:80px;height:56px;border:1px dashed #d1d5db;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#9ca3af;font-size:11px;">No logo</div>
          <?php endif; ?>
          <div>
            <div class="field"><label>Upload new logo</label><input type="file" name="logo" accept="image/*"></div>
            <div style="font-size:11px;color:#9ca3af;margin-top:4px;">JPG, PNG, WebP. Shown on PDF exports.</div>
          </div>
        </div>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i>Save settings</button>
      </div>
    </form>

    <!-- Navigation shortcuts -->
    <div style="margin-top:24px;">
      <div style="font-size:12px;font-weight:600;color:#6b7280;text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;">Other settings</div>
      <div style="display:flex;flex-wrap:wrap;gap:8px;">
        <a href="/dailylogapp/app/customers/index.php" class="btn"><i class="ti ti-building"></i>Customers</a>
        <a href="/dailylogapp/app/employees/index.php" class="btn"><i class="ti ti-users"></i>Workforce</a>
        <a href="/dailylogapp/app/equipment/index.php" class="btn"><i class="ti ti-bulldozer"></i>Equipment</a>
      </div>
    </div>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
