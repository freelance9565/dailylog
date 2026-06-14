<?php
require_once '../../config/database.php';

$daily_log_id = intval($_GET['daily_log_id'] ?? 0);

if($_SERVER['REQUEST_METHOD']=='POST'){

    $signature=$_POST['signature'];

    $stmt=$pdo->prepare("
        INSERT INTO daily_log_signatures
        (daily_log_id,signature_data)
        VALUES (?,?)
    ");

    $stmt->execute([
        $daily_log_id,
        $signature
    ]);

    exit('saved');
}
?>

<div class="card">

<div class="card-header">
Supervisor Signature
</div>

<div class="card-body">

<canvas
id="signature-pad"
width="700"
height="250"
style="border:1px solid #ccc"
></canvas>

<input
type="hidden"
id="signature"
name="signature"
>

</div>

<div class="card-footer">

<button
type="button"
class="btn btn-success"
onclick="saveSignature()"
>
Save Signature
</button>

</div>

</div>

<script>
function saveSignature(){

let canvas=document.getElementById('signature-pad');

document.getElementById('signature').value=
canvas.toDataURL();

fetch('',{
method:'POST',
headers:{
'Content-Type':
'application/x-www-form-urlencoded'
},
body:'signature='+
encodeURIComponent(
document.getElementById('signature').value
)
})
.then(()=>alert('Saved'));
}
</script>
