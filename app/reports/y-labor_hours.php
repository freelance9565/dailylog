<?php

$sql="
SELECT
DATE(work_date) work_day,
SUM(hours_worked) total_hours
FROM timesheets
GROUP BY DATE(work_date)
ORDER BY work_day DESC
";

$stmt=$pdo->query($sql);
?>

<table class="table table-bordered">

<thead>
<tr>
<th>Date</th>
<th>Hours</th>
</tr>
</thead>

<tbody>

<?php while($row=$stmt->fetch(PDO::FETCH_ASSOC)): ?>

<tr>
<td><?= $row['work_day'] ?></td>
<td><?= number_format($row['total_hours'],2) ?></td>
</tr>

<?php endwhile; ?>

</tbody>

</table>
