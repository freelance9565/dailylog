<?php
require_once '../../config/database.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo->prepare("DELETE FROM daily_log_employees WHERE employee_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM employees WHERE id=?")->execute([$id]);
}
header('Location: index.php'); exit;
