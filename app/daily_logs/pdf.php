<?php
/**
 * PDF Export — single log or report
 * Uses pure HTML+CSS with @media print — no library required.
 * Browsers can print/save as PDF natively, or use ?auto=1 to trigger window.print() automatically.
 */
require_once '../../config/database.php';

$report = $_GET['report'] ?? 'log';
$logId  = (int)($_GET['id'] ?? 0);

// Fetch company branding
$company = $pdo->query("SELECT * FROM company_settings WHERE id=1")->fetch(PDO::FETCH_ASSOC);
$companyName    = $company['company_name']    ?? 'DailyLog';
$companyPhone   = $company['company_phone']   ?? '';
$companyEmail   = $company['company_email']   ?? '';
$companyAddress = $company['company_address'] ?? '';
$logoPath       = !empty($company['company_logo']) ? '/dailylogapp/'.$company['company_logo'] : '';

/* ============================================================
   SINGLE LOG PDF
   ============================================================ */
if ($report === 'log' && $logId) {
    $stmt = $pdo->prepare("SELECT d.*,p.project_name,p.project_number,p.address AS project_address,c.company_name AS customer_name FROM daily_logs d LEFT JOIN projects p ON p.id=d.project_id LEFT JOIN customers c ON c.id=p.customer_id WHERE d.id=?");
    $stmt->execute([$logId]); $log = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$log) die('Log not found.');

    $crew = $pdo->prepare("SELECT e.first_name,e.last_name,e.trade,dle.hours_worked FROM daily_log_employees dle JOIN employees e ON e.id=dle.employee_id WHERE dle.daily_log_id=? ORDER BY e.last_name");
    $crew->execute([$logId]); $crew = $crew->fetchAll(PDO::FETCH_ASSOC);

    $equip = $pdo->prepare("SELECT eq.equipment_name,eq.equipment_type,dleq.hours_used FROM daily_log_equipment dleq JOIN equipment eq ON eq.id=dleq.equipment_id WHERE dleq.daily_log_id=?");
    $equip->execute([$logId]); $equip = $equip->fetchAll(PDO::FETCH_ASSOC);

    $photos = $pdo->prepare("SELECT * FROM daily_log_photos WHERE daily_log_id=?");
    $photos->execute([$logId]); $photos = $photos->fetchAll(PDO::FETCH_ASSOC);
}

/* ============================================================
   REPORT PDFS  (labor | equipment | summary)
   ============================================================ */
if (in_array($report, ['labor','equipment','summary'])) {
    $dateFrom  = $_GET['date_from']  ?? date('Y-m-01');
    $dateTo    = $_GET['date_to']    ?? date('Y-m-d');
    $projectId = (int)($_GET['project_id'] ?? 0);

    if ($report === 'labor') {
        $where = ["dl.log_date BETWEEN ? AND ?"]; $params = [$dateFrom,$dateTo];
        if($projectId){$where[]="dl.project_id=?";$params[]=$projectId;}
        $stmt = $pdo->prepare("SELECT CONCAT(e.first_name,' ',e.last_name) AS worker, COALESCE(e.trade,'') AS trade, SUM(dle.hours_worked) AS total_hours, COUNT(DISTINCT dl.log_date) AS days FROM daily_log_employees dle JOIN daily_logs dl ON dl.id=dle.daily_log_id JOIN employees e ON e.id=dle.employee_id WHERE ".implode(' AND ',$where)." GROUP BY dle.employee_id ORDER BY total_hours DESC");
        $stmt->execute($params); $reportRows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $reportTitle = 'Labor Hours Report';
        $reportCols  = ['Worker','Trade','Days','Total Hours'];
        $reportData  = array_map(fn($r)=>[$r['worker'],$r['trade'],$r['days'],number_format($r['total_hours'],1)],$reportRows);
        $grandTotal  = number_format(array_sum(array_column($reportRows,'total_hours')),1);
    }
    if ($report === 'equipment') {
        $where = ["dl.log_date BETWEEN ? AND ?"]; $params = [$dateFrom,$dateTo];
        if($projectId){$where[]="dl.project_id=?";$params[]=$projectId;}
        $stmt = $pdo->prepare("SELECT eq.equipment_name,COALESCE(eq.equipment_type,'') AS type,SUM(dleq.hours_used) AS total_hours,COUNT(DISTINCT dl.log_date) AS days FROM daily_log_equipment dleq JOIN daily_logs dl ON dl.id=dleq.daily_log_id JOIN equipment eq ON eq.id=dleq.equipment_id WHERE ".implode(' AND ',$where)." GROUP BY dleq.equipment_id ORDER BY total_hours DESC");
        $stmt->execute($params); $reportRows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $reportTitle = 'Equipment Hours Report';
        $reportCols  = ['Equipment','Type','Days','Total Hours'];
        $reportData  = array_map(fn($r)=>[$r['equipment_name'],$r['type'],$r['days'],number_format($r['total_hours'],1)],$reportRows);
        $grandTotal  = number_format(array_sum(array_column($reportRows,'total_hours')),1);
    }
    if ($report === 'summary') {
        $where = ["dl.log_date BETWEEN ? AND ?"]; $params = [$dateFrom,$dateTo];
        if($projectId){$where[]="dl.project_id=?";$params[]=$projectId;}
        $stmt = $pdo->prepare("SELECT dl.log_date,p.project_name,dl.weather,dl.crew_count,dl.crew_hours,dl.work_completed FROM daily_logs dl JOIN projects p ON p.id=dl.project_id WHERE ".implode(' AND ',$where)." ORDER BY dl.log_date DESC");
        $stmt->execute($params); $reportRows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $reportTitle = 'Daily Log Summary';
        $reportCols  = ['Date','Project','Weather','Crew','Hours','Work completed'];
        $reportData  = array_map(fn($r)=>[date('M j, Y',strtotime($r['log_date'])),$r['project_name'],$r['weather']??'',$r['crew_count']??0,number_format((float)($r['crew_hours']??0),1),mb_strimwidth($r['work_completed']??'',0,80,'…')],$reportRows);
        $grandTotal  = null;
    }
}
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?= isset($reportTitle) ? htmlspecialchars($reportTitle) : 'Daily Log — '.htmlspecialchars($log['project_name']??'') ?></title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,Helvetica,sans-serif;font-size:11pt;color:#1a1a1a;background:#fff;padding:18mm 20mm;}
.pdf-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;padding-bottom:12px;border-bottom:2px solid #b86b10;}
.pdf-logo{max-height:50px;max-width:140px;object-fit:contain;}
.company-name{font-size:15pt;font-weight:700;color:#b86b10;}
.company-details{font-size:9pt;color:#555;margin-top:3px;line-height:1.5;}
.doc-title{font-size:14pt;font-weight:700;margin-bottom:2px;}
.doc-sub{font-size:10pt;color:#555;}
.meta-bar{display:flex;flex-wrap:wrap;gap:0;margin:14px 0;border:1px solid #e5e7eb;border-radius:4px;overflow:hidden;}
.meta-cell{padding:7px 12px;border-right:1px solid #e5e7eb;flex:1;min-width:120px;}
.meta-cell:last-child{border-right:none;}
.meta-label{font-size:8pt;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.06em;}
.meta-val{font-size:10.5pt;font-weight:600;margin-top:2px;}
.section{margin-top:16px;}
.section-title{font-size:10pt;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#374151;border-bottom:1px solid #e5e7eb;padding-bottom:4px;margin-bottom:8px;}
.section-body{font-size:10.5pt;line-height:1.6;color:#374151;}
table{width:100%;border-collapse:collapse;margin-top:4px;}
th{background:#f9fafb;font-size:9pt;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#6b7280;padding:6px 10px;text-align:left;border:1px solid #e5e7eb;}
td{padding:6px 10px;font-size:10.5pt;border:1px solid #e5e7eb;vertical-align:top;}
tr:nth-child(even) td{background:#fafafa;}
tfoot td{font-weight:700;background:#f3f4f6;}
.badge{display:inline-block;font-size:9pt;font-weight:600;padding:1px 7px;border-radius:10px;background:#dcfce7;color:#15803d;}
.photos-grid{display:flex;flex-wrap:wrap;gap:8px;margin-top:8px;}
.photos-grid img{width:120px;height:90px;object-fit:cover;border:1px solid #e5e7eb;border-radius:4px;}
.footer{margin-top:20px;padding-top:10px;border-top:1px solid #e5e7eb;font-size:8.5pt;color:#9ca3af;display:flex;justify-content:space-between;}
@media print{body{padding:0;}@page{margin:15mm 18mm;}}
</style>
<?php if(isset($_GET['auto'])): ?><script>window.onload=function(){window.print();}</script><?php endif; ?>
</head>
<body>

<!-- Header / Branding -->
<div class="pdf-header">
  <div>
    <?php if($logoPath): ?><img src="<?=htmlspecialchars($logoPath)?>" class="pdf-logo" alt="Logo"><?php else: ?><div class="company-name"><?=htmlspecialchars($companyName)?></div><?php endif; ?>
    <div class="company-details">
      <?php if($companyAddress): ?><?=nl2br(htmlspecialchars($companyAddress))?><br><?php endif; ?>
      <?php if($companyPhone): ?><?=htmlspecialchars($companyPhone)?><?php endif; ?>
      <?php if($companyPhone && $companyEmail): ?> &nbsp;&middot;&nbsp; <?php endif; ?>
      <?php if($companyEmail): ?><?=htmlspecialchars($companyEmail)?><?php endif; ?>
    </div>
  </div>
  <div style="text-align:right;">
    <?php if($report==='log' && isset($log)): ?>
    <div class="doc-title">Daily Field Log</div>
    <div class="doc-sub"><?=htmlspecialchars($log['project_name']??'')?></div>
    <?php else: ?>
    <div class="doc-title"><?=htmlspecialchars($reportTitle??'')?></div>
    <div class="doc-sub"><?=date('M j, Y',strtotime($dateFrom??'today'))?> – <?=date('M j, Y',strtotime($dateTo??'today'))?></div>
    <?php endif; ?>
    <div style="font-size:9pt;color:#9ca3af;margin-top:4px;">Generated <?=date('M j, Y g:i A')?></div>
  </div>
</div>

<?php if($report==='log' && isset($log)): ?>
<!-- ===== SINGLE LOG ===== -->
<div class="meta-bar">
  <div class="meta-cell"><div class="meta-label">Date</div><div class="meta-val"><?=date('M j, Y',strtotime($log['log_date']))?></div></div>
  <div class="meta-cell"><div class="meta-label">Project #</div><div class="meta-val"><?=htmlspecialchars($log['project_number']??'—')?></div></div>
  <div class="meta-cell"><div class="meta-label">Customer</div><div class="meta-val"><?=htmlspecialchars($log['customer_name']??'—')?></div></div>
  <div class="meta-cell"><div class="meta-label">Weather</div><div class="meta-val"><?=htmlspecialchars($log['weather']??'—')?><?=$log['temperature']?', '.$log['temperature'].'°F':''?></div></div>
  <div class="meta-cell"><div class="meta-label">Crew</div><div class="meta-val"><?=$log['crew_count']??0?> workers</div></div>
  <div class="meta-cell"><div class="meta-label">Crew hours</div><div class="meta-val"><?=number_format((float)($log['crew_hours']??0),1)?> hrs</div></div>
</div>

<?php foreach([['Work completed','work_completed'],['Problems & delays','problems'],['Delay reason','delay_reason'],['Safety notes','safety_notes']] as [$label,$field]): ?>
<?php if(!empty(trim($log[$field]??''))): ?>
<div class="section">
  <div class="section-title"><?=$label?></div>
  <div class="section-body"><?=nl2br(htmlspecialchars($log[$field]))?></div>
</div>
<?php endif; ?>
<?php endforeach; ?>

<?php if($crew): ?>
<div class="section">
  <div class="section-title">Crew (<?=count($crew)?>)</div>
  <table>
    <thead><tr><th>Worker</th><th>Trade</th><th style="text-align:right;">Hours</th></tr></thead>
    <tbody>
    <?php foreach($crew as $w): ?>
    <tr><td><?=htmlspecialchars($w['first_name'].' '.$w['last_name'])?></td><td><?=htmlspecialchars($w['trade']??'')?></td><td style="text-align:right;"><?=$w['hours_worked']?></td></tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><td colspan="2"><strong>Total</strong></td><td style="text-align:right;"><?=number_format(array_sum(array_column($crew,'hours_worked')),1)?></td></tr></tfoot>
  </table>
</div>
<?php endif; ?>

<?php if($equip): ?>
<div class="section">
  <div class="section-title">Equipment (<?=count($equip)?>)</div>
  <table>
    <thead><tr><th>Equipment</th><th>Type</th><th style="text-align:right;">Hours</th></tr></thead>
    <tbody>
    <?php foreach($equip as $e): ?>
    <tr><td><?=htmlspecialchars($e['equipment_name'])?></td><td><?=htmlspecialchars($e['equipment_type']??'')?></td><td style="text-align:right;"><?=$e['hours_used']?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?php if($photos): ?>
<div class="section">
  <div class="section-title">Site photos (<?=count($photos)?>)</div>
  <div class="photos-grid">
    <?php foreach($photos as $ph): ?><img src="/dailylogapp/<?=htmlspecialchars($ph['file_path'])?>" alt="Site photo"><?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<div style="margin-top:28px;display:flex;gap:40px;">
  <div style="flex:1;border-top:1px solid #374151;padding-top:6px;font-size:9.5pt;color:#555;">Superintendent signature &amp; date</div>
  <div style="flex:1;border-top:1px solid #374151;padding-top:6px;font-size:9.5pt;color:#555;">Reviewed by &amp; date</div>
</div>

<?php else: ?>
<!-- ===== REPORT ===== -->
<div class="meta-bar" style="margin-bottom:14px;">
  <div class="meta-cell"><div class="meta-label">Date range</div><div class="meta-val"><?=date('M j, Y',strtotime($dateFrom))?> – <?=date('M j, Y',strtotime($dateTo))?></div></div>
  <div class="meta-cell"><div class="meta-label">Records</div><div class="meta-val"><?=count($reportData??[])?></div></div>
  <?php if(!empty($grandTotal)): ?><div class="meta-cell"><div class="meta-label">Total hours</div><div class="meta-val"><?=$grandTotal?></div></div><?php endif; ?>
</div>
<table>
  <thead><tr><?php foreach($reportCols??[] as $col): ?><th><?=$col?></th><?php endforeach; ?></tr></thead>
  <tbody>
  <?php foreach($reportData??[] as $row): ?>
  <tr><?php foreach($row as $cell): ?><td><?=htmlspecialchars((string)$cell)?></td><?php endforeach; ?></tr>
  <?php endforeach; ?>
  </tbody>
  <?php if(!empty($grandTotal)): ?>
  <tfoot><tr><td colspan="<?=count($reportCols??[])-1?>"><strong>Total</strong></td><td><?=$grandTotal?></td></tr></tfoot>
  <?php endif; ?>
</table>
<?php endif; ?>

<div class="footer">
  <span><?=htmlspecialchars($companyName)?> &nbsp;&middot;&nbsp; Confidential field document</span>
  <span>DailyLog &nbsp;&middot;&nbsp; <?=date('M j, Y')?></span>
</div>

</body>
</html>
