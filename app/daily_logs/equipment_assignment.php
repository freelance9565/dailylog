<?php
require_once '../../config/database.php';

$daily_log_id = intval($_GET['daily_log_id'] ?? 0);

if($_SERVER['REQUEST_METHOD']=='POST'){

    $pdo->prepare("
        DELETE FROM daily_log_equipment
        WHERE daily_log_id=?
    ")->execute([$daily_log_id]);

    foreach($_POST['equipment'] ?? [] as $equipment_id){

        $stmt=$pdo->prepare("
            INSERT INTO daily_log_equipment
            (daily_log_id,equipment_id)
            VALUES (?,?)
        ");

        $stmt->execute([
            $daily_log_id,
            $equipment_id
        ]);
    }

    header("Location:view.php?id=".$daily_log_id);
    exit;
}

$equipment=$pdo->query("
    SELECT *
    FROM equipment
    ORDER BY equipment_name
")->fetchAll(PDO::FETCH_ASSOC);
?>

<form method="post">

<div class="card">
<div class="card-header">
Equipment On Site
</div>

<div class="card-body">

<?php foreach($equipment as $item): ?>

<div class="form-check">
<input
class="form-check-input"
type="checkbox"
name="equipment[]"
value="<?= $item['id'] ?>"
>

<label class="form-check-label">
<?= htmlspecialchars($item['equipment_name']) ?>
</label>
</div>

<?php endforeach; ?>

</div>

<div class="card-footer">
<button class="btn btn-primary">
Save Equipment
</button>
</div>

</div>

</form>
