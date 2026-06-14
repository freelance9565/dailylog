<?php
$pageTitle = 'Projects';
require_once '../../config/database.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$rows = $pdo->query("
    SELECT p.*, c.company_name,
           (SELECT COUNT(*) FROM daily_logs WHERE project_id=p.id) as log_count
    FROM projects p
    LEFT JOIN customers c ON p.customer_id=c.id
    ORDER BY p.status DESC, p.project_name
")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="main-content">
  <div class="topbar">
    <div class="topbar-title">Projects</div>
    <a href="create.php" class="btn btn-primary"><i class="ti ti-plus"></i>New project</a>
  </div>
  <div class="page-body">

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;">
      <?php if(empty($rows)): ?>
      <p style="color:#9ca3af;">No projects yet. <a href="create.php">Add the first one.</a></p>
      <?php else: foreach($rows as $r):
        $abbr = strtoupper(substr($r['project_name'],0,1) . (strpos($r['project_name'],' ')!==false ? substr($r['project_name'],strpos($r['project_name'],' ')+1,1) : ''));
        $badgeClass = $r['status']==='Active' ? 'badge-green' : ($r['status']==='Hold'||$r['status']==='Pending'?'badge-amber':'badge-gray');
      ?>
      <div class="card" style="display:flex;flex-direction:column;gap:10px;">
        <div style="display:flex;align-items:flex-start;gap:10px;">
          <div style="width:36px;height:36px;border-radius:8px;background:#dbeafe;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#1d4ed8;flex-shrink:0;"><?= htmlspecialchars($abbr) ?></div>
          <div style="flex:1;min-width:0;">
            <div style="font-size:14px;font-weight:600;color:#111827;"><?= htmlspecialchars($r['project_name']) ?></div>
            <div style="font-size:11px;color:#9ca3af;margin-top:1px;"><?= htmlspecialchars($r['project_number'] ?? '') ?> &middot; <?= htmlspecialchars($r['company_name'] ?? 'No customer') ?></div>
          </div>
          <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($r['status'] ?? '') ?></span>
        </div>
        <div style="font-size:12px;color:#9ca3af;display:flex;gap:14px;">
          <span><i class="ti ti-file-text" style="font-size:12px;"></i> <?= $r['log_count'] ?> log<?= $r['log_count']!=1?'s':'' ?></span>
          <?php if($r['start_date']): ?><span><i class="ti ti-calendar" style="font-size:12px;"></i> <?= date('M j, Y', strtotime($r['start_date'])) ?></span><?php endif; ?>
        </div>
        <div style="display:flex;gap:6px;padding-top:4px;border-top:1px solid #f3f4f6;">
          <a href="view.php?id=<?= $r['id'] ?>" class="btn btn-sm" style="flex:1;justify-content:center;">View</a>
          <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-ghost"><i class="ti ti-edit"></i></a>
          <a href="delete.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-ghost" onclick="return confirm('Delete project and all its data?')" style="color:#dc2626;"><i class="ti ti-trash"></i></a>
        </div>
      </div>
      <?php endforeach; endif; ?>
    </div>

  </div>
</div>
<?php include '../layouts/footer.php'; ?>
