<?php
require_once '../../config/database.php';
$project_id=(int)($_GET['id'] ?? 0);

echo "<h2>Project Activity</h2>";

$q=$pdo->prepare("SELECT log_date, weather, work_completed
                  FROM daily_logs
                  WHERE project_id=?
                  ORDER BY log_date DESC");
$q->execute([$project_id]);

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Date</th><th>Weather</th><th>Work Completed</th></tr>";

foreach($q as $row){
 echo "<tr>";
 echo "<td>".$row['log_date']."</td>";
 echo "<td>".htmlspecialchars($row['weather'])."</td>";
 echo "<td>".htmlspecialchars(substr($row['work_completed'],0,100))."</td>";
 echo "</tr>";
}
echo "</table>";
?>