<?php
require_once __DIR__ . '/../../config/database.php';

$stats = [];

/* Projects */
$stats['projects_total'] = $pdo->query("
    SELECT COUNT(*) FROM projects
")->fetchColumn();

/* Active Projects */
$stats['projects_active'] = $pdo->query("
    SELECT COUNT(*) FROM projects
    WHERE status='Active'
")->fetchColumn();

/* Daily Logs */
$stats['daily_logs'] = $pdo->query("
    SELECT COUNT(*) FROM daily_logs
")->fetchColumn();

/* Employees */
$stats['employees'] = $pdo->query("
    SELECT COUNT(*) FROM employees
")->fetchColumn();

/* Equipment */
$stats['equipment'] = $pdo->query("
    SELECT COUNT(*) FROM equipment
")->fetchColumn();

/* Open Issues */
$stats['issues'] = $pdo->query("
    SELECT COUNT(*) FROM issues
    WHERE status <> 'Closed'
")->fetchColumn();
?>

<div class="row">

    <div class="col-md-2">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Projects</h5>
                <h2><?= $stats['projects_total'] ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Active</h5>
                <h2><?= $stats['projects_active'] ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Daily Logs</h5>
                <h2><?= $stats['daily_logs'] ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Employees</h5>
                <h2><?= $stats['employees'] ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Equipment</h5>
                <h2><?= $stats['equipment'] ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Issues</h5>
                <h2><?= $stats['issues'] ?></h2>
            </div>
        </div>
    </div>

</div>
