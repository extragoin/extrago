<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';

session_start();

if(!isset($_SESSION['uid']))
{
header("location: logout.php");
exit;
}
else
{ 
    $uid = htmlentities(trim(addslashes($_SESSION['uid'])));
}




if(isset($_POST['sdomain'])){

$sdomain = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes(strtolower($_POST['sdomain']))))));


    $query = "SELECT count(*) as cntUser FROM `sdomain` WHERE `subdomain` = '".$sdomain."'";

    $result = mysqli_query($con,$query);
    $response = "<span style='color: green;'>Available.</span>";
    if(mysqli_num_rows($result)){
         $row = mysqli_fetch_array($result);

         $count = $row['cntUser'];
    
         if($count > 0){
              $response = "<span style='color: red;'>Not Available.</span>";
         }
   
    }

    echo $response;
    die;
} ?>