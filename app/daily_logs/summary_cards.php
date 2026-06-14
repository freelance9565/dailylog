<?php

$crew_count = $pdo->prepare("
SELECT COUNT(*)
FROM daily_log_employees
WHERE daily_log_id=?
");

$crew_count->execute([$daily_log_id]);

$equipment_count = $pdo->prepare("
SELECT COUNT(*)
FROM daily_log_equipment
WHERE daily_log_id=?
");

$equipment_count->execute([$daily_log_id]);
?>

<div class="row">

<div class="col-md-3">
<div class="card">
<div class="card-body text-center">
<h4><?= $crew_count->fetchColumn() ?></h4>
Crew Members
</div>
</div>
</div>

<div class="col-md-3">
<div class="card">
<div class="card-body text-center">
<h4><?= $equipment_count->fetchColumn() ?></h4>
Equipment
</div>
</div>
</div>

<div class="col-md-3">
<div class="card">
<div class="card-body text-center">
<h4><?= count($photos ?? []) ?></h4>
Photos
</div>
</div>
</div>

<div class="col-md-3">
<div class="card">
<div class="card-body text-center">
<?= htmlspecialchars($daily_log['weather'] ?? '') ?>
</div>
</div>
</div>

</div>
