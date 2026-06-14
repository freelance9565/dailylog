<?php

$sql="
SELECT
p.project_name,
SUM(t.hours_worked * lr.hourly_rate)
AS labor_cost
FROM projects p

LEFT JOIN timesheets t
ON p.id=t.project_id

LEFT JOIN labor_rates lr
ON t.employee_id=lr.employee_id

GROUP BY p.id
ORDER BY labor_cost DESC
";

$stmt=$pdo->query($sql);
?>

<div class="card">

<div class="card-header">
Project Labor Costs
</div>

<div class="card-body">

<table class="table table-striped">

<thead>
<tr>
<th>Project</th>
<th>Labor Cost</th>
</tr>
</thead>

<tbody>

<?php while($row=$stmt->fetch(PDO::FETCH_ASSOC)): ?>

<tr>

<td>
<?= htmlspecialchars($row['project_name']) ?>
</td>

<td>
$<?= number_format(
$row['labor_cost'] ?? 0,
2
) ?>
</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>
