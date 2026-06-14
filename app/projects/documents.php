<?php
$pageTitle = 'Project Documents';
require_once '../../config/database.php';
$id = (int)($_GET['project_id'] ?? 0);
$stmt = $pdo->prepare("SELECT project_name FROM projects WHERE id=?"); $stmt->execute([$id]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$project) { header('Location: index.php'); exit; }

$docs = $pdo->prepare("SELECT * FROM project_documents WHERE project_id=? ORDER BY uploaded_at DESC");
$docs->execute([$id]); $docs = $docs->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['document']['tmp_name'])) {
    $uploadDir = '../../uploads/documents/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    $filename = time().'_'.basename($_FILES['document']['name']);
    move_uploaded_file($_FILES['document']['tmp_name'], $uploadDir.$filename);
    $pdo->prepare("INSERT INTO project_documents (project_id,document_name,file_path) VALUES (?,?,?)")
        ->execute([$id, $_FILES['document']['name'], 'uploads/documents/'.$filename]);
    header("Location: documents.php?project_id=$id"); exit;
}
include '../layouts/header.php'; include '../layouts/sidebar.php';
?>
<div class="main-content">
  <div class="topbar">
    <a href="view.php?id=<?=$id?>" class="btn btn-ghost btn-sm"><i class="ti ti-arrow-left"></i>Project</a>
    <div class="topbar-title" style="margin-left:8px;">Documents — <?=htmlspecialchars($project['project_name'])?></div>
  </div>
  <div class="page-body">
    <div class="card" style="margin-bottom:16px;">
      <div class="card-title">Upload document</div>
      <form method="post" enctype="multipart/form-data" style="display:flex;gap:10px;align-items:flex-end;">
        <div class="field" style="flex:1;margin:0;"><label>File</label><input type="file" name="document" required></div>
        <button type="submit" class="btn btn-primary"><i class="ti ti-upload"></i>Upload</button>
      </form>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Document</th><th>Uploaded</th><th></th></tr></thead>
        <tbody>
          <?php if(empty($docs)): ?>
          <tr><td colspan="3" style="text-align:center;padding:28px;color:#9ca3af;">No documents uploaded yet.</td></tr>
          <?php else: foreach($docs as $d): ?>
          <tr>
            <td style="font-weight:600;"><i class="ti ti-file" style="color:#9ca3af;margin-right:6px;"></i><?=htmlspecialchars($d['document_name']??$d['file_name']??'File')?></td>
            <td style="color:#6b7280;font-size:12px;"><?=date('M j, Y g:i A',strtotime($d['uploaded_at']))?></td>
            <td style="text-align:right;">
              <a href="/dailylogapp/<?=htmlspecialchars($d['file_path'])?>" class="btn btn-sm" target="_blank"><i class="ti ti-download"></i>Download</a>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../layouts/footer.php'; ?>
