<?php
require_once '../../config/database.php';

$daily_log_id = intval($_GET['daily_log_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $employee_ids = $_POST['employee_ids'] ?? [];

    $pdo->prepare("
        DELETE FROM daily_log_employees
        WHERE daily_log_id=?
    ")->execute([$daily_log_id]);

    foreach($employee_ids as $employee_id){

        $stmt = $pdo->prepare("
            INSERT INTO daily_log_employees
            (daily_log_id, employee_id)
            VALUES (?,?)
        ");

        $stmt->execute([
            $daily_log_id,
            $employee_id
        ]);
    }

    header("Location:view.php?id=".$daily_log_id);
    exit;
}

$employees = $pdo->query("
    SELECT *
    FROM employees
    ORDER BY last_name
")->fetchAll(PDO::FETCH_ASSOC);
?>

<form method="post">

<div class="card">
<div class="card-header">
Crew Assignment
</div>

<div class="card-body">

<?php foreach($employees as $emp): ?>

<div class="form-check">
<input
class="form-check-input"
type="checkbox"
name="employee_ids[]"
value="<?= $emp['id'] ?>"
>

<label class="form-check-label">
<?= htmlspecialchars($emp['first_name'].' '.$emp['last_name']) ?>
</label>
</div>

<?php endforeach; ?>

</div>

<div class="card-footer">
<button class="btn btn-primary">
Save Crew
</button>
</div>

</div>

</form>
