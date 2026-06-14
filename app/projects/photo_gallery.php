<?php
require_once '../../config/database.php';
$project_id=(int)($_GET['id'] ?? 0);

$sql="SELECT p.file_path
      FROM daily_log_photos p
      JOIN daily_logs d ON d.id=p.daily_log_id
      WHERE d.project_id=?
      ORDER BY p.id DESC";

$stmt=$pdo->prepare($sql);
$stmt->execute([$project_id]);

echo '<h3>Project Photo Gallery</h3>';
foreach($stmt as $row){
 echo '<img src="/dailylogapp/'.$row['file_path'].'" style="max-width:200px;margin:5px;">';
}
