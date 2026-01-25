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





$code = '';

if(isset($_POST['submit2']))
{
$pid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pid'])))));
$sid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['sid'])))));
$uid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['uid'])))));
$code = $con -> real_escape_string(htmlspecialchars($_POST['code']));


if($code == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter some code.</div>";
}
else
{
$vsql = "SELECT * FROM `site_data` WHERE `admin_id` = '".$uid."' AND `site_id`='".$sid."' AND `page_id`='".$pid."'";
$db->query($vsql);
$taken = $db->num_rows();
if($taken < 1)
{
$serial = 1;
$sql = "INSERT INTO site_data(admin_id,site_id,page_id,css_name,serial,data_title,data_code,data_type,time_added,visible_for,join_back,is_deleted)
 VALUES('".$uid."','".$sid."','".$pid."','','".$serial."','code','".$code."','code','".time()."','all','','no')";
$db->query($sql);

$msg = "<div style='border: 3px solid blue;margin:10px;padding:10px;color:white;background:green;' class='ok' align='center'>
New Data Saved to File.</div>";
}
else
{
if($taken ==1)
{
$sql = "UPDATE `site_data` SET `data_code`='".$code."' WHERE `admin_id`='".$uid."' AND `site_id`='".$sid."' AND `page_id`='".$pid."'";
if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid blue;margin:10px;padding:10px;color:white;background:green;' class='ok' align='center'>
Data Updated.</div>";
}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
Error Saving File.</div>";
}
}
else
{
$dsql = "SELECT `id` FROM `site_data` WHERE `admin_id` = '".$uid."' AND `site_id`='".$sid."' AND `page_id`='".$pid."' order by `id` DESC limit 1";
$ddata = mysqli_fetch_array(mysqli_query($con,$dsql));
   
$sql = "UPDATE `site_data` SET `data_code`='".$code."' WHERE `id` = '".$ddata['id']."' AND `admin_id`='".$uid."' AND `site_id`='".$sid."' AND `page_id`='".$pid."'";
if(mysqli_query($con,$sql))
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;color:white;background:green;' class='ok' align='center'>
Data Saved to last id.</div>";
}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
Error Saving File.</div>";
}
}
}
}
}






$msg = isset($msg) ? $msg : '';
if(isset($_POST['submit']))
{
$pid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pid'])))));
$pname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pname'])))));
$ptype = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['ptype'])))));
$header = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['header'])))));
$footer = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['footer'])))));
$delete = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['delete'])))));


if($pname == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Page Title.</div>";
}
else
{
$sql = "UPDATE `pages` SET `page_title`='".$pname."', `page_type`='".$ptype."', `allow_header`='".$header."', `allow_footer`='".$footer."', `is_deleted`='".$delete."' WHERE `id`='".$pid."'";


if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Updated</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Update Request</div>";}
}
}








if(isset($_REQUEST['sid']) && isset($_REQUEST['pid']) && isset($_REQUEST['do']) && $_REQUEST['do'] == "delete")
{
$pid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_REQUEST['pid'])))));

    $dlsql = "DELETE FROM `pages` WHERE `id`='".$pid."'";
    if(mysqli_query($con,$dlsql))
    {
$sql = "DELETE FROM `site_data` WHERE `page_id` = '".$pid."'";
mysqli_query($con,$sql);
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Deleted</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Delete Request</div>";
}
}



$sql = "SELECT * FROM `pages` order by `id` DESC";

?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Web Pages</title>
  <meta content="" name="description">
  <meta content="" name="keywords">




<script src="assets/js/jquery-1.9.1.js"></script>
<link rel="stylesheet" href="assets/bootstrap.min.css"/>
<script src="assets/bootstrap.min.js"></script>
<script src="assets/jquery-3.3.1.slim.min.js"></script>
<script src="assets/popper.min.js"></script>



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
      <h1>Pages Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin.php?hash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item active">Pages Dashboard</li>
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
$usersql = "SELECT * FROM `web_admin` WHERE `id` = '".$info['admin_id']."'";
$userdata = mysqli_fetch_array(mysqli_query($con,$usersql));
$sitesql = "SELECT * FROM `sdomain` WHERE `id` = '".$info['site_id']."'";
$sitedata = mysqli_fetch_array(mysqli_query($con,$sitesql));

$dsql = "SELECT `data_code` FROM `site_data` WHERE `admin_id` = '".$info['admin_id']."' AND `site_id`='".$info['site_id']."' AND `page_id`='".$info['id']."' order by `id` DESC limit 1";
$ddata = mysqli_fetch_array(mysqli_query($con,$dsql));
$codenew = $ddata['data_code'];
?>
    
           
          
          <div style="border: 1px solid black;" class="col-lg-6">

          
          <div class="card">
            <div style="border: 2px blue;" class="card-body">
              <h5 class="card-title"><b>(SN.<?=$i;?>):</b> <?=$info['page_title'];?> - <b>(Page ID: <?=$info['id'];?>)</b></h5>

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                 
                 User Name : <?=$userdata['admin_name'];?> <br />
                 User Mobile : +<?=$userdata['country_code'];?>-<?=$userdata['mobile'];?> <br />
                 Website : <?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?><br />
                 Page Type: <?=$info['page_type'];?> - URL: <?=$info['visible_url'];?> <br />
                 
                 <div align="center">
                 
                 <button type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data2Modal<?=$info['id'];?>">
              <i class='fa fa-edit'></i> Edit Code</button>
                 
                 
                 <button type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data1Modal<?=$info['id'];?>">
              <i class='fa fa-edit'></i> Edit Settings</button>
                 
                 
                     <button type="button" class='btn btn-danger btn-sm delete btn-flat delete' data-toggle="modal" data-target="#dataModal<?=$info['id'];?>">
                     <i class='fa fa-trash'></i> Delete</button>
                     
        </div>
              
                </div>
              </div><!-- End Slides only carousel-->

            </div>
          </div>


        </div>



 
 
 <!-- Modal -->
<div class="modal fade" id="data2Modal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit HTML</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=$_SERVER['PHP_SELF'];?>?hash=<?=session_id();?>">
                    
        
                 
                   Html Code :   
<textarea name="code" class="form-control" style="height: 200px;min-width: 100px;"><?=$codenew;?></textarea>
                                      
                    <input type="hidden" name="uid" value="<?=$info['admin_id'];?>"/>                 
                   <input type="hidden" name="pid" value="<?=$info['id'];?>"/>
                   <input type="hidden" name="sid" value="<?=$info['site_id'];?>"/>
                   
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit2" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Add/Update</button>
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
        <h5 class="modal-title" id="exampleModalLabel">Edit Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=$_SERVER['PHP_SELF'];?>?hash=<?=session_id();?>">
                    
        
                 
                   Title :   <input style="min-width: 100px;" class="form-control" type="text" name="pname" value="<?=$info['page_title'];?>"/>
                    <input type="hidden" name="pid" value="<?=$info['id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$info['site_id'];?>"/>
                    
                    <hr />
                   Page Type :   <input style="min-width: 100px;" class="form-control" type="text" name="ptype" value="<?=$info['page_type'];?>"/> 
                   <hr />
                   Allow Header : <select name="header" class="form-select">
                   <option><?=$info['allow_header'];?></option>
                   <option>yes</option>
                   <option>no</option>
                   </select>  
                    <hr />
                   Allow Footer :   
                   <select name="footer" class="form-select">
                   <option><?=$info['allow_footer'];?></option>
                   <option>yes</option>
                   <option>no</option>
                   </select> 
                     <hr />
                   Deleted :   
                   <select name="delete" class="form-select">
                   <option><?=$info['is_deleted'];?></option>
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
<div class="modal fade" id="dataModal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delete Page</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="get" name="delete" action="<?=$_SERVER['PHP_SELF'];?>">
                    
        
                 <p align="center">Are you sure to Delete this page? All page data will be deleted.</p>
                   <h2 align="center" style="color: green;"><?=$info['id'];?> - <?=$info['page_title'];?></h2>
                   
                   <p align='center'>(<?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?>)</p>
                    <input type="hidden" name="pid" value="<?=$info['id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$info['site_id'];?>"/>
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
   echo "<div class='error' align='center'><b>No pages Available</b></div>";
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