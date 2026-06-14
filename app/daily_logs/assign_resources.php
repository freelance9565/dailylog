<?php
require_once '../../config/database.php';

$log_id = isset($_GET['log_id']) ? (int)$_GET['log_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['employee'])) {

        foreach ($_POST['employee'] as $employee_id) {

            $hours = isset($_POST['employee_hours'][$employee_id])
                ? $_POST['employee_hours'][$employee_id]
                : 0;

            $stmt = $pdo->prepare("
                INSERT INTO daily_log_employees
                (daily_log_id, employee_id, hours_worked)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE
                hours_worked = VALUES(hours_worked)
            ");

            $stmt->execute([
                $log_id,
                $employee_id,
                $hours
            ]);
        }
    }

    if (!empty($_POST['equipment'])) {

        foreach ($_POST['equipment'] as $equipment_id) {

            $hours = isset($_POST['equipment_hours'][$equipment_id])
                ? $_POST['equipment_hours'][$equipment_id]
                : 0;

            $stmt = $pdo->prepare("
                INSERT INTO daily_log_equipment
                (daily_log_id, equipment_id, hours_used)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE
                hours_used = VALUES(hours_used)
            ");

            $stmt->execute([
                $log_id,
                $equipment_id,
                $hours
            ]);
        }
    }

    $success = true;
}

$employees = $pdo->query("
    SELECT *
    FROM employees
    ORDER BY last_name
")->fetchAll(PDO::FETCH_ASSOC);

$equipment = $pdo->query("
    SELECT *
    FROM equipment
    ORDER BY equipment_name
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html>
<head>
<title>Assign Resources</title>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Assign Crew & Equipment</h2>

<?php if(!empty($success)): ?>
<div class="alert alert-success">
Assignments Saved
</div>
<?php endif; ?>

<form method="post">

<div class="row">

<div class="col-md-6">

<h4>Crew</h4>

<?php foreach($employees as $employee): ?>

<div class="card mb-2">
<div class="card-body">

<label>

<input
type="checkbox"
name="employee[]"
value="<?= $employee['id'] ?>">

<?= htmlspecialchars(
$employee['first_name'].' '.$employee['last_name']
) ?>

</label>

<input
class="form-control mt-2"
type="number"
step="0.25"
name="employee_hours[<?= $employee['id'] ?>]"
value="8">

</div>
</div>

<?php endforeach; ?>

</div>

<div class="col-md-6">

<h4>Equipment</h4>

<?php foreach($equipment as $item): ?>

<div class="card mb-2">
<div class="card-body">

<label>

<input
type="checkbox"
name="equipment[]"
value="<?= $item['id'] ?>">

<?= htmlspecialchars(
$item['equipment_name']
) ?>

</label>

<input
class="form-control mt-2"
type="number"
step="0.25"
name="equipment_hours[<?= $item['id'] ?>]"
value="8">

</div>
</div>

<?php endforeach; ?>

</div>

</div>

<button class="btn btn-primary mt-3">
Save Assignments
</button>

</form>

</body>
</html>
