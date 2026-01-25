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






$sql = "SELECT * FROM `images` WHERE `admin_id` = '".$uid."'";
$result = mysqli_query($con,$sql);
//$files = "";

/*
$array = array();
 while($row = mysqli_fetch_assoc($result))
{

  // add each row returned into an array
  $array[] = $row;

  // OR just echo the data:
  //echo $row['url']; // etc

}
//print_r($array); 
//echo json_encode($array);
*/

if (isset($_POST['mediaPath'])) {
    $path = "../data_image";
	define('UPLOAD_PATH', $path);
} else {
	define('UPLOAD_PATH', '../data_image');
}

$scandir = '/' . UPLOAD_PATH;



while($info = mysqli_fetch_array($result))
{
//$files .= '{"name":"'.$info['url'].'","type":"file","path":"../data_image/'.$info['url'].'","size":"55555",},';
//echo $files;
$f = $info['url'];
$dir = "../data_image";
$files[] = [
					'name' => $f,
					'type' => 'file',
					'path' => str_replace($scandir, '', $dir) . '/' . $f,
					'size' => filesize($dir . '/' . $f), // Gets the size of this file
                    'imgid' => $info['id'],
				];




}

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

//scan media folder for all files to display in media modal




/*
$scandir = __DIR__ . '/' . UPLOAD_PATH;

// Run the recursive function
// This function scans the files folder recursively, and builds a large array

$scan = function ($dir) use ($scandir, &$scan) {
	$files = [];

	// Is there actually such a folder/file?

	if (file_exists($dir)) {
		foreach (scandir($dir) as $f) {
			if (! $f || $f[0] == '.') {
				continue; // Ignore hidden files
			}

			if (is_dir($dir . '/' . $f)) {
				// The path is a folder
            
            } else {
                
				// It is a file


				$files[] = [
					'name' => $f,
					'type' => 'file',
					'path' => str_replace($scandir, '', $dir) . '/' . $f,
					'size' => filesize($dir . '/' . $f), // Gets the size of this file
				];




			}
		}
	}

	return $files;
};

$response = $scan($scandir);
*/



// Output the directory listing as JSON

header('Content-type: application/json');

echo json_encode([
	'name'  => '',
	'type'  => 'folder',
	'path'  => '',
	'items' => $files,
]);
?>