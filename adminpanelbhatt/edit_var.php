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
$vid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['vid'])))));
$vtitle = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['vtitle'])))));
$vname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['vname'])))));
$vvalue = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['vvalue'])))));
$vtype = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['vtype'])))));
$locked = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['locked'])))));
$delete = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['delete'])))));


if($vid == "" || $vtitle == "" || $vname == "" || $vvalue == "" || $vtype == "" || $locked == "" || $delete == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Variable Data, Fill in all fields.</div>";
}
else
{
$sql = "UPDATE `vstore` SET `var_title`='".$vtitle."', `var_name`='".$vname."', `var_value`='".$vvalue."', `var_type`='".$vtype."', `is_locked`='".$locked."', `is_deleted`='".$delete."' WHERE `id`='".$vid."'";


if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Updated</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Update Request</div>";}
}
}








if(isset($_REQUEST['sid']) && isset($_REQUEST['vid']) && isset($_REQUEST['do']) && $_REQUEST['do'] == "delete")
{
$vid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_REQUEST['vid'])))));

$dlsql = "DELETE FROM `vstore` WHERE `id`='".$vid."'";
if(mysqli_query($con,$dlsql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Deleted</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Delete Request</div>";
}
}


$sql = "SELECT * FROM `vstore`  WHERE `site_id` = '".$sid."'";
$sitesql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."'";
$sitedata = mysqli_fetch_array(mysqli_query($con,$sitesql));

?>



<!DOCTYPE html>
<html lang="en">

<head>
<script src="assets/js/jquery-1.9.1.js"></script>
<link rel="stylesheet" href="assets/bootstrap.min.css"/>
<script src="assets/bootstrap.min.js"></script>
<script src="assets/jquery-3.3.1.slim.min.js"></script>
<script src="assets/popper.min.js"></script>



  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Variable of <?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?></title>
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
      <h1>Variable of <?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?></h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin.php?hash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item"><a href="sites.php?hash=<?=session_id();?>">Websites</a></li>
          <li class="breadcrumb-item active">Variable of <?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?></li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <!-- Button trigger modal -->
      
         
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
      
      
          <table class="table datatable">
                <thead>
                  <tr>
                    <th scope="col">VID</th>
                    <th scope="col">Title</th>
                    <th scope="col">Name</th>
                  
                    <th scope="col">Type</th>
                    <th scope="col">Locked</th>
                    <th scope="col">Option</th>
                  </tr>
                </thead>
                <tbody>

<?php
$sqldata = mysqli_query($con,("".$sql." ".$max.""));


$i = (($page-1) * $page_rows) +1;

while($info = mysqli_fetch_array($sqldata))
{
?>
    
           
                  <tr>
                    <th scope="row"><?=$info['id'];?></th>
                    <td style="word-break:break-all;"><?=$info['var_title'];?></td>
                    <td style="word-break:break-all;"><?=$info['var_name'];?></td>
                    <!--<td style="word-break:break-all;"><div style="word-wrap: break-word;"></div></td>-->
                    <td><?=$info['var_type'];?></td>
                    <td><?=$info['is_locked'];?></td>

                    <td>
                    
                     <button type="button" class='btn btn-danger btn-sm delete btn-flat delete' data-toggle="modal" data-target="#data1Modal<?=$info['id'];?>"><i class='fa fa-trash'></i> Delete</button>
                    
                    <button type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal" data-target="#dataModal<?=$info['id'];?>"><i class='fa fa-edit'></i> Edit</button>
                    </td>
                   
                  </tr>
                  
          
          
          
          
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
                    
        
                 
                   Title :   <input style="min-width: 100px;" class="form-control" type="text" name="vtitle" value="<?=$info['var_title'];?>"/>
                    <input type="hidden" name="vid" value="<?=$info['id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$sid;?>"/>
                    <hr />
                    Name :   <input style="min-width: 100px;" class="form-control" type="text" name="vname" value="<?=$info['var_name'];?>"/>
                   <hr />
                   Value :   
                   <textarea name="vvalue" class="form-control" style="height: 200px;min-width: 100px;"><?=$info['var_value'];?></textarea>
                                     <hr />

                   Variable Type : <select name="vtype" class="form-select">
                   <option><?=$info['var_type'];?></option>
                   <option>default</option>
                   <option>image</option>
                   <option>page</option>
                   <option>custom</option>
                   </select>  
                    <hr />
                   Locked :   
                   <select name="locked" class="form-select">
                   <option><?=$info['is_locked'];?></option>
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
                    
        
                 <p align="center">Are you sure to Delete this variable?</p>
                   <h2 align="center" style="color: green;"><?=$info['var_title'];?> - <?=$info['var_name'];?></h2>
                   
                   <p align='center'>
                   <?=$info['var_value'];?> <br />
                   (<?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?>)</p>
                    <input type="hidden" name="vid" value="<?=$info['id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$sid;?>"/>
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
                 
       </tbody>
              </table>
              <!-- End Table with stripped rows -->
                  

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