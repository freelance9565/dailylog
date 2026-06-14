<?php
$pageTitle = 'Site Photos';
require_once '../../config/database.php';
include '../layouts/header.php'; include '../layouts/sidebar.php';

$projectId = (int)($_GET['project_id'] ?? 0);
$projects  = $pdo->query("SELECT id, project_name FROM projects ORDER BY project_name")->fetchAll(PDO::FETCH_ASSOC);

$where  = [];
$params = [];
if ($projectId) { $where[] = "dl.project_id = ?"; $params[] = $projectId; }
$whereSQL = $where ? 'WHERE '.implode(' AND ',$where) : '';

$stmt = $pdo->prepare("
    SELECT dlp.*, dl.log_date, dl.project_id, p.project_name
    FROM daily_log_photos dlp
    JOIN daily_logs dl ON dl.id = dlp.daily_log_id
    JOIN projects p ON p.id = dl.project_id
    $whereSQL
    ORDER BY dlp.uploaded_at DESC
    LIMIT 100
");
$stmt->execute($params);
$photos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalCount = count($photos);
?>
<div class="main-content">
  <div class="topbar">
    <div class="topbar-title">Site Photos</div>
  </div>
  <div class="page-body">

    <div style="display:flex;gap:10px;align-items:center;margin-bottom:16px;">
      <form method="get" style="display:flex;gap:8px;align-items:center;">
        <div class="field" style="min-width:200px;margin:0;">
          <select name="project_id" onchange="this.form.submit()">
            <option value="">All projects</option>
            <?php foreach($projects as $p): ?><option value="<?=$p['id']?>" <?=$projectId==$p['id']?'selected':''?>><?=htmlspecialchars($p['project_name'])?></option><?php endforeach; ?>
          </select>
        </div>
        <?php if($projectId): ?><a href="index.php" class="btn btn-ghost"><i class="ti ti-x"></i>Clear</a><?php endif; ?>
      </form>
      <span style="font-size:12px;color:#9ca3af;"><?=$totalCount?> photo<?=$totalCount!=1?'s':''?></span>
    </div>

    <?php if(empty($photos)): ?>
    <div style="text-align:center;padding:48px;color:#9ca3af;">
      <i class="ti ti-photo" style="font-size:36px;display:block;margin-bottom:8px;opacity:.4;"></i>
      No photos yet. Photos are uploaded when creating daily logs.
    </div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;">
      <?php foreach($photos as $ph): ?>
      <a href="/dailylogapp/<?=htmlspecialchars($ph['file_path'])?>" target="_blank" style="text-decoration:none;display:flex;flex-direction:column;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;background:#fff;transition:border-color .1s;" onmouseover="this.style.borderColor='#b86b10'" onmouseout="this.style.borderColor='#e5e7eb'">
        <img src="/dailylogapp/<?=htmlspecialchars($ph['file_path'])?>" alt="Site photo" style="width:100%;aspect-ratio:4/3;object-fit:cover;">
        <div style="padding:8px 10px;">
          <div style="font-size:12px;font-weight:600;color:#374151;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?=htmlspecialchars($ph['project_name'])?></div>
          <div style="font-size:11px;color:#9ca3af;margin-top:2px;"><?=date('M j, Y',strtotime($ph['log_date']))?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

  </div>
</div>
<?php include '../layouts/footer.php'; ?>
