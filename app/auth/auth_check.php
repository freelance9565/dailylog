<?php
session_start();
if(!isset($_SESSION['user_id'])){
 header('Location: /dailylogapp/app/auth/login.php');
 exit;
}
