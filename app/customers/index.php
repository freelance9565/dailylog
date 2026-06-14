<?php
$pageTitle = 'Customers';
require_once '../../config/database.php';
include '../layouts/header.php'; include '../layouts/sidebar.php';
$rows = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM projects WHERE customer_id=c.id) AS project_count FROM customers c ORDER BY c.company_name")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="main-content">
  <div class="topbar">
    <div class="topbar-title">Customers</div>
    <a href="create.php" class="btn btn-primary"><i class="ti ti-plus"></i>Add customer</a>
  </div>
  <div class="page-body">
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Company</th><th>Contact</th><th>Phone</th><th>Email</th><th>Projects</th><th></th></tr></thead>
        <tbody>
          <?php if(empty($rows)): ?>
          <tr><td colspan="6" style="text-align:center;padding:28px;color:#9ca3af;">No customers yet. <a href="create.php">Add the first one.</a></td></tr>
          <?php else: foreach($rows as $r): ?>
          <tr>
            <td style="font-weight:600;"><?=htmlspecialchars($r['company_name'])?></td>
            <td style="color:#6b7280;"><?=htmlspecialchars($r['contact_name']??'—')?></td>
            <td style="font-size:12px;color:#6b7280;"><?=htmlspecialchars($r['phone']??'—')?></td>
            <td style="font-size:12px;color:#6b7280;"><?=htmlspecialchars($r['email']??'—')?></td>
            <td><span class="badge badge-blue"><?=$r['project_count']?> project<?=$r['project_count']!=1?'s':''?></span></td>
            <td style="text-align:right;">
              <a href="edit.php?id=<?=$r['id']?>" class="btn btn-sm btn-ghost"><i class="ti ti-edit"></i>Edit</a>
              <a href="delete.php?id=<?=$r['id']?>" class="btn btn-sm btn-ghost" onclick="return confirm('Delete customer?')" style="color:#dc2626;margin-left:4px;"><i class="ti ti-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
