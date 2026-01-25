<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';

ob_start();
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



$sql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$data = mysqli_fetch_array(mysqli_query($con,$sql));



$inbox_sql = "SELECT * FROM `message` WHERE `reciever_id` = '".$uid."' AND `inbox_deleted` = 'no'";
$db->query($inbox_sql);
$inbox_num = $db->num_rows();


$sent_sql = "SELECT * FROM `message` WHERE `sender_id` = '".$uid."' AND `sent_deleted` = 'no'";
$db->query($sent_sql);
$sent_num = $db->num_rows();


if(isset($_POST['rid']) && is_numeric($_POST['rid']))
{
    $rid =  htmlentities(trim(addslashes($_POST['rid'])));
   
}
elseif(isset($_POST['rid']))
{
$uname = strip_tags(htmlspecialchars(trim(stripslashes($_POST['rid']))));
$rid_sql = "SELECT `id` FROM `web_admin` WHERE `user_name` = '".$uname."'";
$rid_data = mysqli_fetch_array(mysqli_query($con,$rid_sql));
$rid = $rid_data['id'];
}
else
{
    $rid = 0;
}
$msg = isset($msg) ? $msg : '';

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

  <title>Messages - <?=$var['app_name']; ?></title>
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
 
</head>

<body>

    <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->


  
  
  
  <main id="main" class="main">


    <div class="pagetitle">
      <h1>Messages</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">My Dashboard</a></li>
          <li class="breadcrumb-item active">Messages -  <?=$data['admin_name'];?></li>
        </ol>
      </nav>
    </div><!-- End Page Title -->    





         
  <section class="section">
      
   
    <?=$msg;?>
    
          
        <?php   
if(isset($_REQUEST['added']) && is_numeric($_REQUEST['added']))
{
   echo "<br/><div class='OK' align='center'>Message Sent Successfully</div>"; 
}
else
{
}
?>


<?php

if(isset($_POST['submit']))
{
    
    
    
$message = strip_tags(htmlspecialchars(trim(stripslashes($_POST['message']))));


if($rid == "" || $message == "")
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Username and Message.</div>";
}
else
{
$admin_sql = "SELECT `id` FROM `web_admin` WHERE `id` = '".$rid."'";
$db->query($admin_sql);
if($db->num_rows() != 1)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
User Not Found.</div>";
}
else
{

 
$sql = "INSERT INTO message(admin_id,sender_id,reciever_id,message_title,message_text,message_type,sent_time,
sent_from,readed,inbox_deleted,sent_deleted)
 VALUES('".$uid."','".$uid."','".$rid."','','".$message."','','".time()."','Admin Panel','no','no','no')";




if(mysqli_query($con,$sql))
{
header("location: message.php?added=0&uhash=".session_id()."");
$db->close();
ob_end_flush();
exit;
}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>Problem Occurred. Try again Later.</div>";
}
}
}
}
?>


 
 
      
      </section>                











    <section style="background-color: #d4f2fc;" class="section">

 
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




      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Compose Message</h5>

              <!-- General Form Elements -->
              <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Enter Username/User ID:</label>
                  <div class="col-sm-8">
                    <input class="form-control" type="text" name="rid" value=""/> 
                    <input type="hidden" name="uhash" value="<?=session_id();?>" />
                
                  </div>
                </div>
               
                <div class="row mb-3">
                  <label for="inputPassword" class="col-sm-4 col-form-label">Enter Message:</label>
                  <div class="col-sm-8">
                    <textarea name="message" class="form-control" style="height: 100px"></textarea>
                  </div>
                </div>
                
                
                 
                <div class="row mb-3">
                  <label class="col-sm-4 col-form-label"></label>
                  <div class="col-sm-8">
                    <button name="submit" type="submit" class="btn btn-primary">Send Now</button>
                  </div>
                </div>
                
                
                
                 
      
           </form><!-- End General Form Elements -->

            </div>
          </div>

        </div>

        
     </div>
</section>


  </main><!-- End #main -->


  <!-- ======= Footer ======= -->
<?php include("footer.php");?>



</body>

</html>