<?php
$pageTitle = 'Equipment';
require_once '../../config/database.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';
$rows = $pdo->query("SELECT * FROM equipment ORDER BY equipment_name")->fetchAll(PDO::FETCH_ASSOC);
$statusClass = ['Active'=>'badge-green','Idle'=>'badge-gray','Service'=>'badge-amber','Retired'=>'badge-red'];
?>
<div class="main-content">
  <div class="topbar">
    <div class="topbar-title">Equipment</div>
    <a href="create.php" class="btn btn-primary"><i class="ti ti-plus"></i>Add equipment</a>
  </div>
  <div class="page-body">
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Equipment</th><th>Type</th><th>Serial #</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <?php if(empty($rows)): ?>
          <tr><td colspan="5" style="text-align:center;padding:28px;color:#9ca3af;">No equipment yet. <a href="create.php">Add the first one.</a></td></tr>
          <?php else: foreach($rows as $r): $sc = $statusClass[$r['status']] ?? 'badge-gray'; ?>
          <tr>
            <td style="font-weight:600;"><?= htmlspecialchars($r['equipment_name']) ?></td>
            <td style="color:#6b7280;"><?= htmlspecialchars($r['equipment_type'] ?? '') ?></td>
            <td style="font-family:monospace;font-size:12px;color:#6b7280;"><?= htmlspecialchars($r['serial_number'] ?? '—') ?></td>
            <td><span class="badge <?= $sc ?>"><?= htmlspecialchars($r['status'] ?? '') ?></span></td>
            <td style="text-align:right;">
              <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-ghost"><i class="ti ti-edit"></i>Edit</a>
              <a href="delete.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-ghost" onclick="return confirm('Delete equipment?')" style="color:#dc2626;margin-left:4px;"><i class="ti ti-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
