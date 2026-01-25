<?php
include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session1.php';
include_once '../modules/db_module.php';
session_start();


if(!isset($_SESSION['uid']))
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
    $_SESSION['sid'] = $sid;
}
else if(isset($_SESSION['sid']) && is_numeric($_SESSION['sid']))
{
  $sid =  htmlentities(trim(addslashes($_SESSION['sid'])));  
}
else
{
header("location: ../logout.php");
exit;
}


$vsql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";

$db->query($vsql);
$taken = $db->num_rows();
if($taken != 1)
{
header("location: ../logout.php");
exit;
}
else
{
    $_SESSION['sid'] = $sid;
}

$msg = isset($msg) ? $msg : '';



$img_sql = "SELECT `id` FROM `data_manager` WHERE `admin_id` = '".$uid."' AND `manager_type` = 'image' AND `tag` = 'default' order by `id` DESC limit 1";
$img_data = mysqli_fetch_array(mysqli_query($con,$img_sql));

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

/*
This script is used by image upload input to save the image on the server and return the image url to be set as image src attribute.
*/ 

$uploadDenyExtensions  = ['php','js','htm','html','pl','py','sql','cgi','cgl','asp','aspx','net','csv','phtml','php5','PHP','PHP5','PHTML'];
$uploadAllowExtensions = ['ico','jpg','jpeg','png','gif','webp','3gp','mp4','avi','mkv'];

function showError($error) {
	header($_SERVER['SERVER_PROTOCOL'] . ' 500 Internal Server Error', true, 500);
	die($error);
}

function sanitizeFileName($file)
{
	//sanitize, remove double dot .. and remove get parameters if any
	$file = preg_replace('@\?.*$@' , '', preg_replace('@\.{2,}@' , '', preg_replace('@[^\/\\a-zA-Z0-9\-\._]@', '', $file)));
	return $file;
}

$folder = "data_image";
define('UPLOAD_FOLDER', $folder);

if (isset($_POST['mediaPath'])) {
    $path = "../data_image";
	define('UPLOAD_PATH', $path);
} else {
	define('UPLOAD_PATH', '../data_image');
}


$fileName  = $_FILES['file']['name'];
$extension = strtolower(substr($fileName, strrpos($fileName, '.') + 1));

//check if extension is on deny list
if (in_array($extension, $uploadDenyExtensions) || !getimagesize($_FILES['file']['tmp_name']))
 {
	showError("Invalid File!");
}

/*
//comment deny code above and uncomment this code to change to a more restrictive allowed list
// check if extension is on allow list
if (!in_array($extension, $uploadAllowExtensions)) {
	showError("File type $extension not allowed!");
}
*/


    
$sql = "SELECT `subdomain` FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";

$db->query($sql);

$ok_taken = $db->num_rows();

if($ok_taken != 1)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request.</div>";
}
else
{
$title = "Image File";
$intFile=time().uniqid(rand());
$fileName =     $intFile.$fileName;

$sql = "INSERT INTO images(admin_id,site_id,img_manager_id,title,url,root_dir,tag,html_code,dl_key,time_added,uploaded_by,is_locked,is_visible,is_deleted)
 VALUES('".$uid."','".$sid."','','".$title."','".$fileName."','data_image','Image File','','','".time()."','".$uid."','no','yes','no')";




if(mysqli_query($con,$sql))
{

$destination = UPLOAD_PATH . '/' . $fileName;
move_uploaded_file($_FILES['file']['tmp_name'], $destination);

echo $destination;

}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>Problem Occurred. Try again Later.</div>";
}
}




