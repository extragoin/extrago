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
$sid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['sid'])))));
$sdomain = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['sdomain'])))));


if($sdomain == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Sub Domain Name.</div>";
}
else
{
if(strlen($sdomain) <3)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Subdomain Name Must Have at least 3 Characters.</div>";
}
else
{
if(preg_match("/\\s/", $sdomain))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Blank Space in Subdomain Name is not allowed. Use a-z,1-9 and -,</div>";
}
else
{
if(!preg_match("/^[a-z0-9-]+$/", $sdomain) == 1) 
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Characters in Subdomain Name. Use a-z,1-9 and -, </div>";
}
else
{
$sql = "SELECT `subdomain` FROM `sdomain` WHERE `subdomain` = '".$sdomain."'";

$db->query($sql);

$sdomain_taken = $db->num_rows();

if($sdomain_taken >0)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
This Subdomain Name <b> ".$sdomain."</b> is already registerd. 
Please Enter another name.</div>";
}
else
{

$sql = "UPDATE `sdomain` SET `subdomain`='".strtolower($sdomain)."' WHERE `id`='".$sid."'";


if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Sub Domain name changed Success</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Update Request</div>";}
}
}
}
}
}
}


$sql = "SELECT * FROM `sdomain`  WHERE `id` = '".$sid."'";
$data = mysqli_fetch_array(mysqli_query($con,$sql));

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

  <title><?=$data['subdomain'];?>.<?=$data['domain'];?></title>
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
      <h1>Change Subdomain Name- <?=$data['subdomain'];?>.<?=$data['domain'];?></h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin.php?hash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item"><a href="sites.php?hash=<?=session_id();?>">Websites</a></li>
          <li class="breadcrumb-item active">Change Subdomain Name- <?=$data['subdomain'];?></li>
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
                    <th scope="col">ID</th>
                    <th scope="col">Subdomain</th>
                    <th scope="col">Main Domain</th>
                    <th scope="col">Reg Date</th>
                    <th scope="col">Option</th>
                  </tr>
                </thead>
                <tbody>

<?php
$sqldata = mysqli_query($con,("".$sql." ".$max.""));


$i = (($page-1) * $page_rows) +1;

while($info = mysqli_fetch_array($sqldata))
{
    
$date = date('d-m-Y', $info['reg_time']);
$time = date('G:i:s', $info['reg_time']);
?>
    
           
                  <tr>
                    <th scope="row"><?=$info['id'];?></th>
                    <td><?=$info['subdomain'];?></td>
                    <td><?=$info['domain'];?></td>
                    <td><?=$date;?></td>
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
                    
        
                 
                   Subdomain Name :   <input style="min-width: 100px;" class="form-control" type="text" name="sdomain" value="<?=$info['subdomain'];?>"/>
                    
                    <input type="hidden" name="sid" value="<?=$sid;?>"/>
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
       <form method="get" name="delete" action="delete.php">
                    
        
                 <p align="center">Are you sure to Delete this Website from Server?</p>
                   <h2 align="center" style="color: green;"><?=$data['subdomain'];?>.<?=$data['domain'];?></h2>
                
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