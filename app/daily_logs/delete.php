<?php
require_once '../../config/database.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo->prepare("DELETE FROM daily_log_employees WHERE daily_log_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM daily_log_equipment  WHERE daily_log_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM daily_log_photos     WHERE daily_log_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM daily_logs WHERE id=?")->execute([$id]);
}
header('Location: index.php'); exit;
