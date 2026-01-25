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

$action = '';
$imgid = '';

if (isset($_REQUEST['file']) && is_numeric($_REQUEST['file'])) 
{
	$imgid = $_REQUEST['file'];
    echo $imgid;




$page_sql = "SELECT * FROM `images` WHERE `id` = '".$imgid."' AND `admin_id` = '".$uid."' AND `site_id` = '".$sid."'";
$page_data = mysqli_fetch_array(mysqli_query($con,$page_sql));
$db->query($page_sql);
if($db->num_rows() != 1)
{
    echo "no record";
//header("location: ../logout.php");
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
			if ($imgid && $newfile) 
            {
            $sql = "UPDATE `images` SET `title`='".$newfile."' WHERE `id`='".$imgid."'";

if(mysqli_query($con,$sql))
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;color:white;background:green;' class='ok' align='center'>
File Rename Successfull.</div>";
}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
Error Renaming File.</div>";
}
				} 
                else 
                {
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
Error Renaming File.</div>";

				}
		break;
		case 'delete':
			if ($imgid) 
            {
$sql = "UPDATE `images` SET `is_deleted`='yes' WHERE `id`='".$imgid."'";

if(mysqli_query($con,$sql))
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;color:white;background:green;' class='ok' align='center'>
Image Moved to Recycle Bin.</div>";
}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
Error Deleting Image.</div>";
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