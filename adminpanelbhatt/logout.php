<?php
include '../modules/session.php';
session_start();
ob_start();
if(!isset($_SESSION['admin']))
{
header("location: index.php");
exit;
}
session_destroy();
$_SESSION = Array();
header("location: index.php");
?>