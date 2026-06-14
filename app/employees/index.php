<?php
$pageTitle = 'Workforce';
require_once '../../config/database.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';
$rows = $pdo->query("SELECT * FROM employees ORDER BY last_name, first_name")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="main-content">
  <div class="topbar">
    <div class="topbar-title">Workforce</div>
    <a href="create.php" class="btn btn-primary"><i class="ti ti-plus"></i>Add worker</a>
  </div>
  <div class="page-body">
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Name</th><th>Trade</th><th>Phone</th><th>Email</th><th></th></tr></thead>
        <tbody>
          <?php if(empty($rows)): ?>
          <tr><td colspan="5" style="text-align:center;padding:28px;color:#9ca3af;">No workers yet. <a href="create.php">Add the first one.</a></td></tr>
          <?php else: foreach($rows as $r):
            $initials = strtoupper(substr($r['first_name'],0,1).substr($r['last_name'],0,1));
          ?>
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:9px;">
                <div style="width:30px;height:30px;border-radius:50%;background:#f3f4f6;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#374151;flex-shrink:0;"><?= $initials ?></div>
                <span style="font-weight:600;"><?= htmlspecialchars($r['first_name'].' '.$r['last_name']) ?></span>
              </div>
            </td>
            <td style="color:#6b7280;"><?= htmlspecialchars($r['trade'] ?? '') ?></td>
            <td style="color:#6b7280;font-size:12px;"><?= htmlspecialchars($r['phone'] ?? '—') ?></td>
            <td style="color:#6b7280;font-size:12px;"><?= htmlspecialchars($r['email'] ?? '—') ?></td>
            <td style="text-align:right;">
              <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-ghost"><i class="ti ti-edit"></i>Edit</a>
              <a href="delete.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-ghost" onclick="return confirm('Delete worker?')" style="color:#dc2626;margin-left:4px;"><i class="ti ti-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
