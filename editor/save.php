<?php
include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session1.php';
include_once '../modules/db_module.php';
session_start();


if(!isset($_SESSION['uid']) || !isset($_SESSION['sid']))
{
header("location: ../logout.php");
exit;
}
else
{ 
    $uid = htmlentities(trim(addslashes($_SESSION['uid'])));
    $sid = htmlentities(trim(addslashes($_SESSION['sid'])));
}

$vsql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";

$db->query($vsql);
$taken = $db->num_rows();
if($taken != 1)
{
header("location: ../logout.php");
exit;
}


$max_sql = "SELECT MAX(page_custom_id) AS max FROM `pages` WHERE `admin_id` = '".$uid."' AND `site_id` = '".$sid."'";
$max_data = mysqli_fetch_array(mysqli_query($con,$max_sql));
$max_id = $max_data['max'];
if(empty($max_id))
{
    $max_id = 1;
}

$maxid1 = $max_id+1;



$msg = isset($msg) ? $msg : '';
$pid = isset($pid) ? $pid : '';


//$sql = "SELECT * FROM `pages` WHERE `admin_id` = '".$uid."' AND `site_id` = '".$sid."' order by `id` ASC";
//$result = mysqli_query($con,$sql);

/*
Copyright 2017 Ziadin Givan

Licensed under the Apache License, Version 2.0 (the "License");
you may not use this file except in compliance with the License.
You may obtain a copy of the License at

   http://www.apache.org/licenses/LICENSE-2.0

Unless required by applicable law or agreed to in writing, software
distributed under the License is distributed on an "AS IS" BASIS,
WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
See the License for the specific language governing permissions and
limitations under the License.

https://github.com/givanz/VvvebJs
*/

function showError($error) {
	header($_SERVER['SERVER_PROTOCOL'] . ' 500 Internal Server Error', true, 500);
	die($error);
}

$ptitle = isset($ptitle) ? $ptitle : '';
$ptype = isset($ptype) ? $ptype : '';
$hallow = isset($hallow) ? $hallow : '';
$fallow = isset($fallow) ? $fallow : '';


if(isset($_POST['submit']))
{
$ptitle = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['ptitle'])))));
$ptype = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['ptype'])))));
$hallow = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['hallow'])))));
$fallow = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['fallow'])))));


if($ptitle == "" || $ptype == "" || $hallow == "" || $fallow == "")
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Page Title and other details.</div>";
}
else
{
if (preg_match('/[\'^£$%&*()}{#~?><>,|=_+¬-]/', $_POST['ptitle']))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Invalid Page Name.</div>";
}
else
{  
if($ptype == "header" || $ptype == "footer"  || $ptype == "index")
{
    
$typesql = "SELECT `page_type` FROM `pages` WHERE `admin_id` = '".$uid."' AND `site_id` = '".$sid."' AND `page_type` = '".$ptype."'";
$db->query($typesql);
$taken = $db->num_rows();
if($taken ==1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Page ".$ptype." already exists.Please Create Normal Page As much as You Want.</div>";
header("location: editor.php?sid=".$sid."&uhash=".session_id()."&added=1");
exit;
}
else
{
$ptypenew = $ptype;    
$tsql = "INSERT INTO pages(admin_id,site_id,page_title,page_type,html,visible_url,page_custom_id,allow_header,allow_footer,locked,is_published,is_deleted)
 VALUES('".$uid."','".$sid."','".$ptitle."','".$ptypenew."','','linked_".$maxid1."','".$maxid1."','".$hallow."','".$fallow."','no','yes','no')";
mysqli_query($con,$tsql);
$last_id = mysqli_insert_id($con);
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Page Added</div>";
header("location: editor.php?sid=".$sid."&uhash=".session_id()."&added=0");
exit;
}
}
else
{
$ptypenew = "".$ptype."-".uniqid()."";
$tsql = "INSERT INTO pages(admin_id,site_id,page_title,page_type,html,visible_url,page_custom_id,allow_header,allow_footer,locked,is_published,is_deleted)
 VALUES('".$uid."','".$sid."','".$ptitle."','".$ptypenew."','','linked_".$maxid1."','".$maxid1."','".$hallow."','".$fallow."','no','yes','no')";
if(mysqli_query($con,$tsql))
{
$last_id = mysqli_insert_id($con);
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Page Added</div>";
header("location: editor.php?sid=".$sid."&uhash=".session_id()."&added=0");
exit;
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Page Creation</div>";}
}
}
}
}
$action = '';


if (isset($_REQUEST['file']) && is_numeric($_REQUEST['file'])) {
	$pid = $_REQUEST['file'];




$page_sql = "SELECT * FROM `pages` WHERE `id` = '".$pid."' AND `admin_id` = '".$uid."' AND `site_id` = '".$sid."'";
$page_data = mysqli_fetch_array(mysqli_query($con,$page_sql));
$db->query($page_sql);
if($db->num_rows() != 1)
{
header("location: ../logout.php");
exit;
}
}


if (isset($_REQUEST['action'])) {
	$action = $_REQUEST['action'];
}

if ($action) {
	//file manager actions, delete and rename
	switch ($action) {
		case 'rename':
			$newfile = strip_tags(htmlentities(trim(stripslashes($_POST['newfile']))));

           
            if ($pid && $newfile) 
            {
                
            
if (preg_match('/[\'^£$%&*()}{#~?><>,|=_+¬-]/', $_POST['newfile']))
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Invalid Page Name.</div>";
}
else
{ 
            
$sql = "UPDATE `pages` SET `page_title`='".$newfile."' WHERE `id`='".$pid."'";

if(mysqli_query($con,$sql))
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;color:white;background:green;' class='ok' align='center'>
File Rename Successfull.</div>";
}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>Error Renaming File.</div>";
}
				} 
                }
                else 
                {
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>Error Renaming File.</div>";

				}
		break;
		case 'delete':
			if ($pid) 
            {
$sql = "UPDATE `pages` SET `is_deleted`='yes' WHERE `id`='".$pid."'";

if(mysqli_query($con,$sql))
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;color:white;background:green;' class='ok' align='center'>
File Moved to Recycle Bin.</div>";

$sql = "UPDATE `site_data` SET `is_deleted`='yes' WHERE `admin_id`='".$uid."' AND `site_id`='".$sid."' AND `page_id`='".$pid."'";
if(mysqli_query($con,$sql))
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;color:white;background:green;' class='ok' align='center'>
Data of Page Moved to Recycle Bin.</div>";
}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
Error Deleting data of file.</div>";
}


}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
Error Deleting File.</div>";
}
		
			}
		break;
		default:
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request.</div>";
	}
} else 
{
}
?>