<?php

$activity=$pdo->query("
SELECT *
FROM activity_log
ORDER BY created_at DESC
LIMIT 15
");
?>

<div class="card">

<div class="card-header">
Recent Activity
</div>

<div class="card-body">

<ul class="list-group">

<?php while($row=$activity->fetch(PDO::FETCH_ASSOC)): ?>

<li class="list-group-item">

<?= htmlspecialchars($row['description']) ?>

<br>

<small class="text-muted">
<?= $row['created_at'] ?>
</small>

</li>

<?php endwhile; ?>

</ul>

</div>

</div>
