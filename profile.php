<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';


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


$sql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$data = mysqli_fetch_array(mysqli_query($con,$sql));



$ssql = "SELECT * FROM `security` WHERE `admin_id` = '".$uid."' order by `log_time` DESC limit 1";
$sdata = mysqli_fetch_array(mysqli_query($con,$ssql));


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

  <title>My Profile - <?=$data['admin_name'];?></title>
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
      <h1>My Profile</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">My Dashboard</a></li>
          <li class="breadcrumb-item active">My Profile - <?=$data['admin_name'];?></li>
        </ol>
      </nav>
    </div><!-- End Page Title -->    





         
  <section class="section">
      
   
    <?=$msg;?>
    
              
        <?php   
if(isset($_REQUEST['added']) && is_numeric($_REQUEST['added']))
{
   echo "<br/><div class='OK' align='center'>Username Added Successfully</div>"; 
}
else
{
}
?>
 
 

      
      </section>                











    <section style="background-color: #d4f2fc;" class="section">







      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">My Profile</h5>

              <!-- General Form Elements -->
              <form enctype="multipart/form-data" method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Name:</label>
                  <div class="col-sm-10">
                    <input disabled="true" class="form-control" type="text" name="aname" value="<?=$data['admin_name'];?>"/> 
                  </div>
                </div>
               
                 
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Email:</label>
                  <div class="col-sm-10">
                    <input disabled="true" class="form-control" type="text" name="email" value="<?=$data['email'];?>"/> 
                  </div>
                </div>
               
                  
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Mobile:</label>
                  <div class="col-sm-10">
                    <input disabled="true" class="form-control" type="text" name="mobile" value="<?=$data['mobile'];?>"/> 
                  </div>
                </div>
               
                   
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Registration Date:</label>
                  <div class="col-sm-10">
                  <input disabled="true" class="form-control" type="text" value=" <?=date('d/m/Y H:i:s', $data['reg_time']);?>"/>             
                <input type="hidden" name="uhash" value="<?=session_id();?>" />
                  </div>
                </div>
                
                   
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Username:</label>
                  <div class="col-sm-10">
                  <input disabled="true" class="form-control" type="text" name="uname" 
                  value="<?php if(empty($data['user_name']))
          {
            echo "Not Set";
          }
          else
          {
            echo $data['user_name'];
          }
          ?>"/>             
                
                  </div>
                </div>
                
               
                   
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Last Login Time:</label>
                  <div class="col-sm-10">
                  <input disabled="true" class="form-control" type="text" value="<?php 
     echo date('d/m/Y H:i:s', $sdata['log_time']);
     ?>"/>             
                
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