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


$msg = isset($msg) ? $msg : '';
if(isset($_POST['submit']))
{
$pid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pid'])))));
$cid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['cid'])))));
$scid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['scid'])))));
$title = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['title'])))));
$description = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['description'])))));
$vlink = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['vlink'])))));
$img = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['img'])))));
$dir = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['dir'])))));
$tag = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tag'])))));
$visits = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['visits'])))));
$visible = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['visible'])))));
$deleted = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['deleted'])))));


if($title == "" || $description == "" || $cid == "" || $pid == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter some data in important fields.</div>";
}
else
{
$sql = "UPDATE `posts` SET `cat_id`='".$cid."', `subcat_id`='".$scid."', `title`='".$title."', `description`='".$description."', `video_link`='".$vlink."', `img`='".$img."', `root_dir`='".$dir."', `tag`='".$tag."', `visits`='".$visits."', `is_visible`='".$visible."', `is_deleted`='".$deleted."' WHERE `id`='".$pid."'";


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
$psql = "SELECT * FROM `posts` WHERE `id`='".$pid."'";
$pdata = mysqli_fetch_array(mysqli_query($con,$psql));

    $dlsql = "DELETE FROM `posts` WHERE `id`='".$pid."'";
    if(mysqli_query($con,$dlsql))
{
if($pdata['img'] != "no-image.png")
    {
    unlink("../post_images/".$pdata['img']."");
    }
    
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Deleted</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Delete Request</div>";
}
}




$sql = "SELECT * FROM `posts`  WHERE `site_id`='".$sid."' order by `id` DESC";

?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Users Post</title>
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
      <h1>Posts Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin.php?hash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item active">Posts Dashboard</li>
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

$page_rows = 50;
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
$catsql = "SELECT * FROM `cat` WHERE `id` = '".$info['cat_id']."'";
$catdata = mysqli_fetch_array(mysqli_query($con,$catsql));
?>
    
           
          
          <div style="border: 1px solid black;" class="col-lg-6">

          
          <div class="card">
            <div style="border: 2px blue;" class="card-body">
              <h5 class="card-title"><b>(SN.<?=$i;?>): </b> <?=$info['title'];?></h5>

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                Post ID : <?=$info['id'];?> <br />
                 Post Category : <?=$catdata['cat_name'];?> <br />
                 User Name : <?=$userdata['admin_name'];?> <br />
                 User Mobile : +<?=$userdata['country_code'];?>-<?=$userdata['mobile'];?> <br />
                 Website : <?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?><br />
                 Post Date: <?=date('d-m-Y', $info['time_added']);?> - <?=date('G:i:s', $info['time_added']);?> <br />
                  <br />
                 <div align="center">
               
               <button type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data1Modal<?=$info['id'];?>">
              <i class='fa fa-edit'></i> Edit Post</button>
                 
                 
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
                    
        
                 
                  Post Title :   
                  <input style="min-width: 100px;" class="form-control" type="text" name="title" value="<?=$info['title'];?>"/>
                    <input type="hidden" name="pid" value="<?=$info['id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$info['site_id'];?>"/>
                    
                    <hr />
                    
                    Details of Posts :   
                   <textarea name="description" class="form-control" style="height: 150px;min-width: 100px;"><?=$info['description'];?></textarea>
                                     <hr />
                   
                   Youtube Video Link :   
                   <input style="min-width: 100px;" class="form-control" type="text" name="vlink" value="<?=$info['video_link'];?>"/> 
                   <hr />
                   
                   
                   
                   Category : <select name="cid" class="form-select">
                   <option value="<?=$info['cat_id'];?>"><?=$catdata['cat_name'];?></option>
                   </select>  
                    <hr />
                   
                   Sub Category : <select name="scid" class="form-select">
                   <option value="<?=$info['subcat_id'];?>"><?=$info['subcat_id'];?></option>
                   </select>  
                    <hr />
                   
                   Image Directory :   
                   <input style="min-width: 100px;" class="form-control" type="text" name="dir" value="<?=$info['root_dir'];?>"/> 
                   <hr />
                   
                   Image :   
                   <input style="min-width: 100px;" class="form-control" type="text" name="img" value="<?=$info['img'];?>"/> 
                   <hr />
                   
                   
                   Post Tags :   
                   <input style="min-width: 100px;" class="form-control" type="text" name="tag" value="<?=$info['tag'];?>"/> 
                   <hr />
                   
                   Visits Count :   
                   <input style="min-width: 100px;" class="form-control" type="text" name="visits" value="<?=$info['visits'];?>"/> 
                   <hr />
                   
                  
                   Visibility : <select name="visible" class="form-select">
                   <option><?=$info['is_visible'];?></option>
                   <option>yes</option>
                   <option>no</option>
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
        <h5 class="modal-title" id="exampleModalLabel">Delete Post</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="get" name="delete" action="<?=$_SERVER['PHP_SELF'];?>">
                    
        
                 <p align="center">Are you sure to Delete this post?</p>
                   <h2 align="center" style="color: green;"><?=$info['id'];?> - <?=$info['title'];?></h2>
                   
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
echo "<a href='".$_SERVER['PHP_SELF']."?hash=".session_id()."&sid=".$sid."&seepage=".$prev."'><<-Previous Page</a> -";
}
if($page == $last)
{
}
else
{
$next = $page+1;
echo "- <a href='".$_SERVER['PHP_SELF']."?hash=".session_id()."&sid=".$sid."&seepage=".$next."'>Next Page->></a>";
}
}
else
{
   echo "<div class='error' align='center'><b>No Posts Available</b></div>";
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