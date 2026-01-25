<?php
ob_start();
include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session.php';
include_once '../modules/db_module.php';
include_once '../modules/time_ago.php';
session_start();

if(!isset($_SESSION['admin']) || $_GET['hash'] != session_id())
{
header("location: index.php");
exit;
}

if(!isset($page))
{
    $page = 1;
}
if(!isset($last))
{
    $last = 1;
}


if(isset($_REQUEST['sid']) && is_numeric($_REQUEST['sid']))
{
    $sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));
}
else
{
header("location: index.php");
exit;
}


//$sql = "DELETE FROM `cat` WHERE `site_id` = '".$sid."'";
//mysqli_query($con,$sql);

$sql = "SELECT * FROM `pages` WHERE `site_id` = '".$sid."'";
$num = mysqli_num_rows(mysqli_query($con,$sql));
if($num >=1)
{
$sql = "DELETE FROM `pages` WHERE `site_id` = '".$sid."'";
mysqli_query($con,$sql);
}



$sql = "SELECT * FROM `site_data` WHERE `site_id` = '".$sid."'";
$num = mysqli_num_rows(mysqli_query($con,$sql));
if($num >=1)
{
$sql = "DELETE FROM `site_data` WHERE `site_id` = '".$sid."'";
mysqli_query($con,$sql);
}


$zsql = "SELECT `var_value` FROM `vstore` WHERE `site_id` = '".$sid."' AND `var_type` = 'image' AND `is_locked` = 'no'";
$zresult = mysqli_query($con,$zsql);

$num = mysqli_num_rows($zresult);
if($num >=1)
{
while($zdata = mysqli_fetch_array($zresult))
{
    
    unlink("logo/".$zdata['var_value']."");
      
}

$sql = "DELETE FROM `vstore` WHERE `site_id` = '".$sid."'";
mysqli_query($con,$sql);
}



$sql = "DELETE FROM `sdomain` WHERE `id` = '".$sid."'";
mysqli_query($con,$sql);



$sql = "SELECT * FROM `security` WHERE `site_id` = '".$sid."'";
$num = mysqli_num_rows(mysqli_query($con,$sql));
if($num >=1)
{
$sql = "DELETE FROM `security` WHERE `site_id` = '".$sid."'";
mysqli_query($con,$sql);
}







$sql = "DELETE FROM `sdomain` WHERE `id` = '".$sid."'";
mysqli_query($con,$sql);


if(mysqli_query($con,$sql))
{
header("location: sites.php?added=1&hash=".session_id()."");
$db->close();
ob_end_flush();

}
else
{
header("location: sites.php?added=2&hash=".session_id()."");
$db->close();
ob_end_flush();
}

?>


