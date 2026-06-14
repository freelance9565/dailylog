<?php
require_once __DIR__ . '/../../config/database.php';

$sql = "
SELECT
    e.first_name,
    e.last_name,
    SUM(t.hours_worked) total_hours
FROM timesheets t
LEFT JOIN employees e
ON e.id = t.employee_id
GROUP BY e.id
ORDER BY total_hours DESC
";

$stmt = $pdo->query($sql);
?>

<div class="card">
    <div class="card-header">
        Employee Timesheet Summary
    </div>

    <div class="card-body">

        <table class="table table-striped">

            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Total Hours</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars(
                            $row['first_name'].' '.$row['last_name']
                        ) ?>
                    </td>

                    <td>
                        <?= number_format(
                            $row['total_hours'],2
                        ) ?>
                    </td>
                </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>
</div>
