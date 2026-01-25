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


$sql = "SELECT * FROM `sdomain` order by `id` DESC";

?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Registered Websites</title>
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







<script src="assets/js/jquery-1.9.1.js"></script>
<link rel="stylesheet" href="assets/bootstrap.min.css"/>
<script src="assets/bootstrap.min.js"></script>
<script src="assets/jquery-3.3.1.slim.min.js"></script>
<script src="assets/popper.min.js"></script>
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
      <h1>Sites Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin.php?hash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item active">Sites Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

             
  <section class="section">
      
   
     
          
        <?php   
if(isset($_REQUEST['added']) && is_numeric($_REQUEST['added']) && $_REQUEST['added'] ==1)
{
   echo "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Website Deleted Successfully</div>"; 
}
else
{
}
?>
 
 
        <?php   
if(isset($_REQUEST['added']) && is_numeric($_REQUEST['added']) && $_REQUEST['added'] ==2)
{
   echo "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Problem Occurred</div>"; 
}
else
{
}
?>
 
  
      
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
$date = date('d-m-Y', $userdata['reg_time']);
$time = date('G:i:s', $userdata['reg_time']);
?>
    
           
          
          <div class="col-lg-6">

          
          <div class="card">
            <div style="border: 2px blue;" class="card-body">
              <h5 class="card-title"><b>(<?=$i;?>): </b> <?=$info['subdomain'];?>.<?=$info['domain'];?></h5>

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                 
                 User Name : <?=$userdata['admin_name'];?> <br />
                 User Mobile : +<?=$userdata['country_code'];?>-<?=$userdata['mobile'];?> <br />
                 Email : <?=$userdata['email'];?><br />
                 Reg Date: <?=$date;?> - <?=$time;?> <br />
                  <br />
                 <div align="center">
                       
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              <a style="color: white;" href="edit_pages.php?sid=<?=$info['id'];?>&hash=<?=session_id();?>">
               Edit Pages </a>
              </button>
                 
                       
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              <a style="color: white;" href="edit_sitename.php?sid=<?=$info['id'];?>&hash=<?=session_id();?>">
               Edit Sitename </a>
              </button>
              
                       
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              <a style="color: white;" href="edit_var.php?sid=<?=$info['id'];?>&hash=<?=session_id();?>">
               Edit Variable </a>
              </button>
              <br />   
              
                       
              <button style="margin-top: 5px;" type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              <a style="color: white;" href="edit_post.php?sid=<?=$info['id'];?>&hash=<?=session_id();?>">
               Edit Posts </a>
              </button>
              
                       
              <button style="margin-top: 5px;" type="button" class='btn btn-danger btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              <a style="color: white;" href="edit_sitename.php?sid=<?=$info['id'];?>&hash=<?=session_id();?>">
              Delete Site </a>
              </button>
              
                   
              <button style="margin-top: 5px;" type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              <a target="_blank" style="color: white;" href="https://<?=$info['subdomain'];?>.<?=$info['domain'];?>"> Visit  </a>
              </button>
               </div>
              
                </div>
              </div><!-- End Slides only carousel-->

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
   echo "<div class='error' align='center'><b>No sites Available</b></div>";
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