<?php
require 'config.php';
if(is_logged_in()) log_event($conn,'LOGOUT','User logged out');
$_SESSION=[];
session_destroy();
header('Location: '.BASE_URL.'/login.php');
exit;
?>
