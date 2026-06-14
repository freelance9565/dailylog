<?php
session_start();
if($_SERVER['REQUEST_METHOD']=='POST'){
 $_SESSION['user_id']=1;
 header('Location: ../dashboard/index.php');
 exit;
}
?><form method="post"><input name="username"><input type="password" name="password"><button>Login</button></form>