<?php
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



$msg = isset($msg) ? $msg : '';




if(isset($_POST['submit']))
{
$uid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['uid'])))));
$aname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['aname'])))));
$uname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['uname'])))));
$mobile = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['mobile'])))));
$email = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['email'])))));
//$password = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['password'])))));
$disabled = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['disabled'])))));


if($uid == "" || $aname == "" || $mobile == "" || $email == "" || $disabled == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Fill in important fields.</div>";
}
else
{
$sql = "UPDATE `web_admin` SET `admin_name`='".$aname."', `user_name`='".$uname."', `mobile`='".$mobile."', `email`='".$email."', `is_disabled`='".$disabled."' WHERE `id`='".$uid."'";


if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Updated</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Update Request</div>";}
}
}







if(isset($_POST['submit1']))
{
$uid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['uid'])))));
$password = $con -> real_escape_string(strip_tags($_POST['password']));



if($uid == "" || $password == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter New Password.</div>";
}
else
{
$sql = "UPDATE `web_admin` SET `password`='".md5($password)."' WHERE `id`='".$uid."'";


if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Password Updated</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Update Request</div>";}
}
}










if(isset($_REQUEST['uid']) && isset($_REQUEST['do']) && $_REQUEST['do'] == "delete")
{
$uid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_REQUEST['uid'])))));

$sitesql = "SELECT * FROM `sdomain` WHERE `admin_id` = '".$uid."'";



$db->query($sitesql);

$sites = $db->num_rows();

if($sites >0)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
First Delete Associated Website.
</div>";
}
else
{

$dlsql = "DELETE FROM `web_admin` WHERE `id`='".$uid."'";
if(mysqli_query($con,$dlsql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Deleted</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Delete Request</div>";
}
}
}




$sql = "SELECT * FROM `web_admin` order by `id` DESC";

?>



<!DOCTYPE html>
<html lang="en">

<head>

<script src="assets/js/jquery-1.9.1.js"></script>
<link rel="stylesheet" href="assets/bootstrap.min.css"/>
<script src="assets/bootstrap.min.js"></script>
<script src="assets/jquery-3.3.1.slim.min.js"></script>
<script src="assets/popper.min.js"></script>
<link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">

  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Registered Users</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin - v2.2.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->


  
  
  
  <main id="main" class="main">


    <div class="pagetitle">
      <h1>Users Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin.php?hash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item active">Users Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->    


         
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>  

    <section class="section">
   
                      
      
  <?php

$db->query($sql);

$rows = $db->num_rows();

if($rows >=1)
{
if(isset($_GET['seepage']) && is_numeric($_GET['seepage']))
{
$page = strip_tags(htmlentities(trim(addslashes($_GET['seepage']))));
}
else
{
$page =1;
}

$sqldata = "".$sql."";

$db->query($sqldata);
$sqlrows = $db->num_rows();

$page_rows = 30;
$last = ceil($sqlrows/$page_rows);

if($page < 1)
{
$page = 1;
}
elseif($page > $last)
{
$page = $last;
}
$max = 'limit ' . ($page-1) * $page_rows. ',' .$page_rows;
?>
      
      
      
      <div class="row">
        
          
          
          

<?php
$sqldata = mysqli_query($con,("".$sql." ".$max.""));


$i = (($page-1) * $page_rows) +1;

while($info = mysqli_fetch_array($sqldata))
{
$date = date('d-m-Y', $info['reg_time']);
$time = date('G:i:s', $info['reg_time']);

if($info['user_name'] =="")
{
$uname = "Not Set";
} else
{
    $uname = $info['user_name'];
}



$sitesql = "SELECT * FROM `sdomain` WHERE `admin_id` = '".$info['id']."'";
$sitedata = mysqli_fetch_array(mysqli_query($con,$sitesql));

?>
    
           
          
          <div class="col-lg-6">

          
          <div class="card">
            <div style="border: 2px blue;" class="card-body">
              <h5 class="card-title"><b>(<?=$i;?>): </b> <?=$info['admin_name'];?> </h5>

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                 
                
                 User Mobile : +<?=$info['country_code'];?>-<?=$info['mobile'];?> <br />
                 Email : <?=$info['email'];?><br />
                 Reg Date: <?=$date;?> - <?=$time;?><br />
                 Hash : <?=$info['password'];?><br />
                  Username : <?=$uname;?> <br />
                
                Website : <b><a style="color: green;" href="edit_sitename.php?sid=<?=$sitedata['id'];?>&hash=<?=session_id();?>">
                <?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?> </a></b><br /><br />
                
                 <div align="center">
                 
                 
                    <button type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data2Modal<?=$info['id'];?>"><i class='fa fa-edit'></i> Change Password</button>
                   
                
                    <button type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal" data-target="#dataModal<?=$info['id'];?>"><i class='fa fa-edit'></i> Edit</button>
                   
                     <button type="button" class='btn btn-danger btn-sm delete btn-flat delete' data-toggle="modal" data-target="#data1Modal<?=$info['id'];?>"><i class='fa fa-trash'></i> Delete</button>
                    
               </div>
              
                
                
                
                
                </div>
              </div><!-- End Slides only carousel-->

            </div>
          </div>


        </div>



         
          
<!-- Modal -->
<div class="modal fade" id="dataModal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=$_SERVER['PHP_SELF'];?>?hash=<?=session_id();?>">
                    
        
                    Admin Name :   <input style="min-width: 100px;" class="form-control" type="text" name="aname" value="<?=$info['admin_name'];?>"/>
                   <hr />
                  <input type="hidden" name="uid" value="<?=$info['id'];?>" />
                    User Name :   <input style="min-width: 100px;" class="form-control" type="text" name="uname" value="<?=$info['user_name'];?>"/>
                   <hr />
                   Mobile :   <input style="min-width: 100px;" class="form-control" type="text" name="mobile" value="<?=$info['mobile'];?>"/>
                   <hr />
                  Email :   <input style="min-width: 100px;" class="form-control" type="text" name="email" value="<?=$info['email'];?>"/>
                   <hr />
                 
                   Disabled :   
                   <select name="disabled" class="form-select">
                   <option><?=$info['is_disabled'];?></option>
                   <option>yes</option>
                   <option>no</option>
                   </select> 
                    
                    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Update</button>
         </form>
      </div>
      
      
       
       
    </div>
  </div>
</div>







          
          
<!-- Modal -->
<div class="modal fade" id="data1Modal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delete Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="get" name="delete" action="<?=$_SERVER['PHP_SELF'];?>">
                    
        
                 <p align="center">Are you sure to Delete this user? First delete associated website.</p>
                   <h2 align="center" style="color: green;"><?=$info['admin_name'];?></h2>
                   
                   <p align='center'>
                   <?=$info['email'];?> <br />
                   </p>
                    <input type="hidden" name="uid" value="<?=$info['id'];?>"/>
                  
                     <input type="hidden" name="do" value="delete"/>
                      <input type="hidden" name="hash" value="<?=session_id();?>"/>
                                       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Delete</button>
         </form>
      </div>
       
    </div>
  </div>
</div>

  



          
<!-- Modal -->
<div class="modal fade" id="data2Modal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Change Password</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="delete" action="<?=$_SERVER['PHP_SELF'];?>?hash=<?=session_id();?>">
                    
          New Password :   <input style="min-width: 100px;" class="form-control" type="text" name="password" value=""/>
                                     <input type="hidden" name="uid" value="<?=$info['id'];?>"/>
                  
                      <input type="hidden" name="hash" value="<?=session_id();?>"/>
                                       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit1" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Update</button>
         </form>
      </div>
       
    </div>
  </div>
</div>

  


        
<?php
++$i;    
}
?>
                 
 
 
      </div>
      
      
      
                  

<div align="center">

<?php


if($page ==1)
{
}
else
{
$prev = $page-1;
echo "<a href='".$_SERVER['PHP_SELF']."?hash=".session_id()."&seepage=".$prev."'><<-Previous Page</a> -";
}
if($page == $last)
{
}
else
{
$next = $page+1;
echo "- <a href='".$_SERVER['PHP_SELF']."?hash=".session_id()."&seepage=".$next."'>Next Page->></a>";
}
}
else
{
   echo "<div class='error' align='center'><b>No Users Available</b></div>";
}
?>
<br />



<div style="color: black;">(Page <?=$page;?> of <?=$last;?>)</div> 
    
  
</div>
    
            
 
    </section>

  </main><!-- End #main -->


  <!-- ======= Footer ======= -->
<?php include("footer.php");?>



</body>

</html>