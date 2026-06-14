<?php
require_once '../../config/database.php';

$daily_log_id=intval($_GET['id'] ?? 0);

$stmt=$pdo->prepare("
SELECT *
FROM daily_logs
WHERE id=?
");

$stmt->execute([$daily_log_id]);

$log=$stmt->fetch(PDO::FETCH_ASSOC);

if(!$log){
    die('Log not found');
}

$to=$_POST['email'] ?? '';

if($_SERVER['REQUEST_METHOD']=='POST'){

    $subject="Daily Report";

    $message="Work Completed:\n\n";
    $message.=$log['work_completed'];

    mail(
        $to,
        $subject,
        $message
    );

    echo "<div class='alert alert-success'>
    Report Sent
    </div>";
}
?>

<form method="post">

<div class="card">

<div class="card-header">
Email Daily Report
</div>

<div class="card-body">

<input
name="email"
class="form-control"
placeholder="recipient@email.com"
required
>

</div>

<div class="card-footer">

<button class="btn btn-primary">
Send Report
</button>

</div>

</div>

</form>
