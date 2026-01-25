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



if(isset($_REQUEST['sid']) && is_numeric($_REQUEST['sid']))
{
    $sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));
}
else
{
header("location: index.php");
exit;
}



if(isset($_REQUEST['pid']) && is_numeric($_REQUEST['pid']))
{
    $pid =  htmlentities(trim(addslashes($_REQUEST['pid'])));
}
else
{
header("location: index.php");
exit;
}


$msg = isset($msg) ? $msg : '';
if(isset($_POST['submit']))
{
$pid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pid'])))));
$sid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['sid'])))));
$cid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['cid'])))));
$serial = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['serial'])))));
$description = base64_encode(strip_tags(htmlspecialchars(stripslashes($_POST['description']))));
$visible = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['visible'])))));
$deleted = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['deleted'])))));


if($serial == "" || $description == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter some data in important fields.</div>";
}
else
{
$sql = "UPDATE `site_data` SET `serial`='".$serial."', `data_code`='".$description."', `visible_for`='".$visible."',`is_deleted`='".$deleted."' WHERE `id`='".$cid."'";


if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>HTML Data Updated</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Update Request</div>";}
}
}








if(isset($_REQUEST['cid']) && isset($_REQUEST['pid']) && isset($_REQUEST['do']) && $_REQUEST['do'] == "delete")
{
$cid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_REQUEST['cid'])))));

    $dlsql = "DELETE FROM `site_data` WHERE `id`='".$cid."'";
    if(mysqli_query($con,$dlsql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Deleted</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Delete Request</div>";
}
}




$sql = "SELECT * FROM `site_data` WHERE `site_id` = '".$sid."' AND `page_id` = '".$pid."' order by `id` ASC";
$result = mysqli_query($con,$sql);

?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>HTML of Page</title>
  <meta content="" name="description">
  <meta content="" name="keywords">






<script src="assets/js/jquery-1.9.1.js"></script>
<link rel="stylesheet" href="assets/bootstrap.min.css"/>
<script src="assets/bootstrap.min.js"></script>
<script src="assets/jquery-3.3.1.slim.min.js"></script>
<script src="assets/popper.min.js"></script>
<link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">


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
<link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">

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
      <h1>Edit HTML of Page</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin.php?hash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item active">HTML of Page - </li>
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

$page_rows = 10;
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
$usersql = "SELECT * FROM `web_admin` WHERE `id` = '".$info['admin_id']."'";
$userdata = mysqli_fetch_array(mysqli_query($con,$usersql));
$sitesql = "SELECT * FROM `sdomain` WHERE `id` = '".$info['site_id']."'";
$sitedata = mysqli_fetch_array(mysqli_query($con,$sitesql));
$pagesql = "SELECT * FROM `pages` WHERE `id` = '".$info['page_id']."'";
$pagedata = mysqli_fetch_array(mysqli_query($con,$pagesql));
?>
    
           
          
          <div style="border: 1px solid black;" class="col-lg-12">

          
          <div class="card">
            <div style="border: 2px blue;" class="card-body">
              <h5 class="card-title"><b>(SN.<?=$i;?>): </b> HTML Code ID: <?=$info['id'];?></h5>

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                <b> 
                Page : <?=$pagedata['page_title'];?><br />
                Page ID : <?=$pagedata['id'];?><br />
                Website : <?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?><br />
                 User Mobile : +<?=$userdata['country_code'];?>-<?=$userdata['mobile'];?> <br />
                  </b>
                  
                 <span style="color: red;"><b> Code : </b></span><br />
                   <span style="color: green;">
                  <?=$info['data_code'];?>
                  </span>
                  <br />
                
                 <div align="center">
               
               <button type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data1Modal<?=$info['id'];?>">
              <i class='fa fa-edit'></i> Edit Code</button>
                 
                 
                     <button type="button" class='btn btn-danger btn-sm delete btn-flat delete' data-toggle="modal" data-target="#dataModal<?=$info['id'];?>">
                     <i class='fa fa-trash'></i> Delete</button>
                 
               
               </div>
              
                </div>
              </div><!-- End Slides only carousel-->

            </div>
          </div>


        </div>


<!-- Modal -->
<div class="modal fade" id="data1Modal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                   
                   
                   Code Serial :   
                   <input style="min-width: 100px;" class="form-control" type="number" name="serial" value="<?=$info['serial'];?>"/> 
                   <hr />
                    
        
                 <input type="hidden" name="pid" value="<?=$info['page_id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$info['site_id'];?>"/>
                    <input type="hidden" name="cid" value="<?=$info['id'];?>"/>
                    
                    <hr />
                    
                    Full Code :   
                   <textarea name="description" class="form-control" style="height: 150px;min-width: 100px;"><?=$info['data_code'];?></textarea>
                                     <hr />
                   
                   
                   
                   Visibility of code for : <select name="visible" class="form-select">
                   <option><?=$info['visible_for'];?></option>
                   <option>all</option>
                   <option>admin</option>
                   </select>  
                    <hr />
                   Deleted :   
                   <select name="deleted" class="form-select">
                   <option><?=$info['is_deleted'];?></option>
                   <option>yes</option>
                   <option>no</option>
                   </select> 
                     <hr />
                    
                    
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
<div class="modal fade" id="dataModal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delete Code</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="get" name="delete" action="<?=$_SERVER['PHP_SELF'];?>">
                    
        
                 <p align="center">Are you sure to Delete this Code?</p>
                   <h2 align="center" style="color: green;">
                   ID: <?=$info['id'];?> - <?=$info['data_title'];?><br />
                   Page: <?=$pagedata['page_title'];?>
                   
                   </h2>
                   
                   <p align='center'>(<?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?>)</p>
                  
                 <input type="hidden" name="pid" value="<?=$info['page_id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$info['site_id'];?>"/>
                    <input type="hidden" name="cid" value="<?=$info['id'];?>"/>
                    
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
echo "<a href='".$_SERVER['PHP_SELF']."?hash=".session_id()."&sid=".$sid."&pid=".$pid."&seepage=".$prev."'><<-Previous Page</a> -";
}
if($page == $last)
{
}
else
{
$next = $page+1;
echo "- <a href='".$_SERVER['PHP_SELF']."?hash=".session_id()."&sid=".$sid."&pid=".$pid."&seepage=".$next."'>Next Page->></a>";
}
}
else
{
   echo "<div class='error' align='center'><b>No Code Available</b></div>";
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