<?php
include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session1.php';
include_once '../modules/db_module.php';
session_start();

if(!isset($_SESSION['uid']) || $_REQUEST['uhash'] != session_id())
{
header("location: ../logout.php");
exit;
}
else
{ 
    $uid = htmlentities(trim(addslashes($_SESSION['uid'])));
}

if(isset($_REQUEST['sid']) && is_numeric($_REQUEST['sid']))
{
    $sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));
}
else
{
header("location: ../logout.php");
exit;
}


if (isset($_GET['pid']) && is_numeric($_GET['pid'])) {
    $pid = (int) $_GET['pid'];
} else {
    header("location: ../logout.php");
    exit;
}

if (isset($_GET['newpid']) && is_numeric($_GET['newpid'])) {
    $newpid = (int) $_GET['newpid'];
} else {

}




$vsql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";

$db->query($vsql);
$taken = $db->num_rows();
if($taken != 1)
{
header("location: ../logout.php");
exit;
}


$page_sql = "SELECT * FROM `pages` WHERE `id` = '".$pid."' AND `admin_id` = '".$uid."' AND `site_id` = '".$sid."'";
$page_data = mysqli_fetch_array(mysqli_query($con,$page_sql));
$db->query($page_sql);
if($db->num_rows() != 1)
{
header("location: ../logout.php");
exit;
}


$vdata = mysqli_fetch_array(mysqli_query($con,$vsql));

$psql = "SELECT * FROM `pages` WHERE `id` = '".$pid."' AND `admin_id` = '".$uid."' AND `site_id` = '".$sid."' order by `id` ASC";
$pdata = mysqli_fetch_array(mysqli_query($con,$psql));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    
<?php
//custom head data
$html_sql = "SELECT `custom_head_code` FROM `pages` WHERE `id` = '".$pid."'";
$html_result = mysqli_query($con,$html_sql);
while($html_data = mysqli_fetch_array($html_result))
{
$data = htmlspecialchars_decode($html_data['custom_head_code']);
echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data);
}
?>


    
    
    
<?php
$head_ssql = "SELECT `data_code` FROM `head_data` WHERE `theme_id` = '".$vdata['theme_id']."'";
$head_sresult = mysqli_query($con,$head_ssql);
while($head_sdata = mysqli_fetch_array($head_sresult))
{
echo htmlspecialchars_decode($head_sdata['data_code']);
}

?>
<title>
<?=$pdata['page_title'];?>
</title>
</head>
<!--start-->
<body>
<?php
//html data main




   $html_sql = "SELECT `data_code` FROM `site_data` WHERE `page_id` = '".$pid."' order by `serial` ASC"; 




$html_result = mysqli_query($con,$html_sql);
while($html_data = mysqli_fetch_array($html_result))
{
$data = htmlspecialchars_decode($html_data['data_code']);
echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data);
}
?>


<?php
$head_ssql = "SELECT `data_code_footer` FROM `head_data` WHERE `theme_id` = '".$vdata['theme_id']."'";
$head_sresult = mysqli_query($con,$head_ssql);
while($head_sdata = mysqli_fetch_array($head_sresult))
{
echo htmlspecialchars_decode($head_sdata['data_code_footer']);
}

?>

    
<?php
//custom head data
$html_sql = "SELECT `custom_foot_code` FROM `pages` WHERE `id` = '".$pid."'";
$html_result = mysqli_query($con,$html_sql);
while($html_data = mysqli_fetch_array($html_result))
{
$data = htmlspecialchars_decode($html_data['custom_foot_code']);
echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data);
}
?>


    

</body>
<!--end-->
</html>

