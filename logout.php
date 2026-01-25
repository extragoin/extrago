<?php
ob_start();
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include 'modules/session1.php';

session_start();



$sql1 = "SELECT * FROM `security` WHERE `admin_id` = '".$_SESSION['uid']."' order by `id` DESC limit 1";
$data1 = mysqli_fetch_array(mysqli_query($con,$sql1));
$results1 = mysqli_query($con,$sql1);


$data_id = $data1['id'];


$num = $data_id-10;

if($num >1)
{
  
 
  
$sql = "DELETE FROM `security` WHERE `id` <= '".$num."' AND `admin_id` = '".$_SESSION['uid']."'";

$db->query($sql);

}


if(!isset($_SESSION['uid']))
{
header("location: index.php");
exit;
}
session_destroy();
$_SESSION = Array();
unset($_SESSION['uid'], $_SESSION['timestamp']);
header("location: index.php");

?>