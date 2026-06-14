<?php
require_once '../../config/database.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo->prepare("DELETE FROM daily_log_equipment WHERE equipment_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM equipment WHERE id=?")->execute([$id]);
}
header('Location: index.php'); exit;
