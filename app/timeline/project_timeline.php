<?php
require_once __DIR__ . '/../../config/database.php';

$project_id = intval($_GET['project_id'] ?? 0);

$stmt = $pdo->prepare("
SELECT
    activity_type,
    description,
    created_at
FROM project_activity
WHERE project_id = ?
ORDER BY created_at DESC
");

$stmt->execute([$project_id]);
?>

<div class="card">

    <div class="card-header">
        Project Timeline
    </div>

    <div class="card-body">

        <ul class="timeline list-group">

        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>

            <li class="list-group-item">

                <strong>
                    <?= htmlspecialchars(
                        $row['activity_type']
                    ) ?>
                </strong>

                <br>

                <?= nl2br(
                    htmlspecialchars(
                        $row['description']
                    )
                ) ?>

                <br>

                <small class="text-muted">
                    <?= $row['created_at'] ?>
                </small>

            </li>

        <?php endwhile; ?>

        </ul>

    </div>

</div>
