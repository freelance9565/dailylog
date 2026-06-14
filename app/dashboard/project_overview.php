<?php

$projects=$pdo->query("
SELECT
id,
project_name,
status
FROM projects
ORDER BY created_at DESC
LIMIT 10
");
?>

<div class="card">

<div class="card-header">
Recent Projects
</div>

<div class="card-body">

<table class="table table-striped">

<thead>
<tr>
<th>Project</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php while($p=$projects->fetch(PDO::FETCH_ASSOC)): ?>

<tr>

<td>
<a href="../projects/view.php?id=<?= $p['id'] ?>">
<?= htmlspecialchars($p['project_name']) ?>
</a>
</td>

<td>
<?= htmlspecialchars($p['status']) ?>
</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>
