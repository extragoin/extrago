<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';
include_once 'modules/time_ago.php';

session_start();

if(!isset($_SESSION['uid']) || $_REQUEST['uhash'] != session_id())
{
header("location: logout.php");
exit;
}
else
{ 
    $uid = htmlentities(trim(addslashes($_SESSION['uid'])));
}
$msg = isset($msg) ? $msg : '';

if(isset($_REQUEST['type']))
{
$type = htmlentities(trim(addslashes($_REQUEST['type'])));
}
else
{
$type = "inbox";
}

if(isset($_REQUEST['type']) && $_REQUEST['type'] == "inbox")
{
    $title = "Inbox";
    $table_title = "Sender ID";
$sql = "SELECT * FROM `message` WHERE `reciever_id` = '".$uid."' AND `inbox_deleted` = 'no' order by `id` DESC";
$result = mysqli_query($con,$sql);

}
elseif(isset($_REQUEST['type']) && $_REQUEST['type'] == "sent")
{
    $title = "Sent";
    $table_title = "Reciever ID";
$sql = "SELECT * FROM `message` WHERE `sender_id` = '".$uid."' AND `sent_deleted` = 'no' order by `id` DESC";
$result = mysqli_query($con,$sql);
}
else
{
    header("location: cpanel.php?uhash=".session_id()."");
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






if(isset($_REQUEST['smsid']) && $_REQUEST['do'] == "delete" && $_REQUEST['type'] == "inbox")
{
    $smsid = htmlentities(trim(addslashes($_REQUEST['smsid'])));
    $dlsql = "UPDATE `message` SET `inbox_deleted`='yes' WHERE `id`='".$smsid."' AND `reciever_id` = '".$uid."'";
    if(mysqli_query($con,$dlsql))
    {
    $msg = "<br/><div class='OK' align='center'>Message Deleted Successfully</div>";
    }
    else
    {
    $msg = "<br/><div class='error' align='center'>Invalid Request</div>";
    }
}

if(isset($_REQUEST['smsid']) && $_REQUEST['do'] == "delete" && $_REQUEST['type'] == "sent")
{
    $smsid = htmlentities(trim(addslashes($_REQUEST['smsid'])));
    $dlsql = "UPDATE `message` SET `sent_deleted`='yes' WHERE `id`='".$smsid."' AND `sender_id` = '".$uid."'";
    if(mysqli_query($con,$dlsql))
    {
    $msg = "<br/><div class='OK' align='center'>Message Deleted Successfully</div>";
    }
    else
    {
    $msg = "<br/><div class='error' align='center'>Invalid Request</div>";
    }
}


$inbox_sql = "SELECT * FROM `message` WHERE `reciever_id` = '".$uid."' AND `inbox_deleted` = 'no'";
$db->query($inbox_sql);
$inbox_num = $db->num_rows();


$sent_sql = "SELECT * FROM `message` WHERE `sender_id` = '".$uid."' AND `sent_deleted` = 'no'";
$db->query($sent_sql);
$sent_num = $db->num_rows();


?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?=$title;?> Messages - <?=$var['app_name']; ?></title>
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
      <h1><?=$title;?> Messages</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="message.php?uhash=<?=session_id();?>">Messages</a></li>
          <li class="breadcrumb-item active"><?=$title;?> Messages</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

            
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                
      
    

    <section style="background-color: #d4f2fc;" class="section">
  
  
      
<div align="center" class="col-lg-12">
<div class="row">

<!-- Sales Card -->
            <div class="col-xxl-12 col-md-12">
              <div style="margin: 0px; padding: 30px; border: 2px solid black; background: lightyellow;color: green;font-weight: bold;" class="card info-card sales-card">

               
<h5><b><span style="color: green;">Info: With the help of message feature you can send and recieve messages to other users
of extrago. You need username or user ID to send a message. 
</span> </b></h5>

</div></div>
</div>
<br />
</div>
<hr />
                                
    
 
<button type="button" class="btn btn-primary">
<a style="color: white;" href="message.php?uhash=<?=session_id();?>">+ Compose Message</a>
</button>



<button type="button" class="btn btn-primary">
<a style="color: white;" href="show_message.php?type=inbox&uhash=<?=session_id();?>">Inbox (<?=$inbox_num;?>)</a>
</button>


<button type="button" class="btn btn-primary">
<a style="color: white;" href="show_message.php?type=sent&uhash=<?=session_id();?>">Sent (<?=$sent_num;?>)</a>
</button>

<hr />



     
     <hr /> 
                      
      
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


if(isset($_REQUEST['type']) && $_REQUEST['type'] == "inbox")
{
    $id = $info['sender_id'];
    

}
elseif(isset($_REQUEST['type']) && $_REQUEST['type'] == "sent")
{
    $id = $info['reciever_id'];
}
else
{
    $id = 0;
}

?>
    
           
          
          <div class="col-lg-6">

          
          <div class="card">
            <div style="border: 2px blue;" class="card-body">
              <h5 class="card-title"><b>(<?=$i;?>): </b> 
              <?=$info['message_text'];?></h5>

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                Sent Time: <?php
     echo ago($info['sent_time']);
     ?>
        <br />
       <?=$table_title;?>: <?=$id;?>
       <br />
                 <div align="center">
               
                     <button type="button" class='btn btn-danger btn-sm delete btn-flat delete' data-toggle="modal" data-target="#dataModal<?=$info['id'];?>">
                     <i class='fa fa-trash'></i> Delete</button>
                 
               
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
        <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="get" name="delete" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 <p align="center">Are you sure to Delete this message?</p>
                   <h2 align="center" style="color: green;"><?=$info['message_text'];?></h2>
                   
                   
                    <input type="hidden" name="smsid" value="<?=$info['id'];?>"/>
                     <input type="hidden" name="do" value="delete"/>
                       <input type="hidden" name="type" value="<?=$type;?>"/>
                      <input type="hidden" name="uhash" value="<?=session_id();?>"/>
                                       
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
echo "<button type='button' class='btn btn-primary'>
<a style='color:white;' href='".$_SERVER['PHP_SELF']."?uhash=".session_id()."&seepage=".$prev."&type=".$type."'><< Previous</a>
</button> -";
}
if($page == $last)
{
}
else
{
$next = $page+1;
echo "- <button type='button' class='btn btn-primary'>
<a style='color:white;' href='".$_SERVER['PHP_SELF']."?uhash=".session_id()."&seepage=".$next."&type=".$type."'>Next >></a>
</button>";  
}
}
else
{
   echo "<div class='error' align='center'><b>No Messages Available</b></div>";
}
?>
<br />





<div align="center" style="color: black;"> (Page <?=$page;?> of <?=$last;?>) </div> 
    
  
</div>
    
            
 
    </section>

  </main><!-- End #main -->


  <!-- ======= Footer ======= -->
<?php include("footer.php");?>



</body>

</html>