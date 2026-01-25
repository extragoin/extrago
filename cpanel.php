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


if (!empty($_SESSION['sid'])) {
    $sid = (int) $_SESSION['sid'];
} else {
    
}



$sql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$data = mysqli_fetch_array(mysqli_query($con,$sql));
$planid = $data['plan_id'];
$plansql = "SELECT * FROM `user_plan` WHERE `id` = '".$planid."'";
$plandata = mysqli_fetch_array(mysqli_query($con,$plansql));



if($data['plan_id'] !=1 && $data['plan_id'] !=2 && $data['plan_id'] !=3 && $data['plan_id'] !=4)
{
header("location: logout.php");
exit;    
}



$ssql = "SELECT * FROM `security` WHERE `admin_id` = '".$uid."' order by `log_time` DESC limit 1";
$sdata = mysqli_fetch_array(mysqli_query($con,$ssql));

$dsql = "SELECT * FROM `sdomain` WHERE `admin_id` = '".$uid."' order by `id` ASC limit 10";
$ddata = mysqli_fetch_array(mysqli_query($con,$dsql));

$session    = session_id();
$time       = time();
$time_check = $time-300;     //We Have Set Time 5 Minutes
$tbl_name   = "total_visitors";


$visql    = "SELECT * FROM $tbl_name WHERE  admin_id= '$uid'";
$result3 = mysqli_query($con, $visql);
$total_visitors = mysqli_num_rows($result3);


$day1 = time()-86400;// 1 day
$visql    = "SELECT * FROM $tbl_name WHERE  admin_id= '$uid' AND time>=$day1";
$result3 = mysqli_query($con, $visql);
$today_visitors = mysqli_num_rows($result3);



$sql3              = "SELECT * FROM $tbl_name WHERE admin_id= '$uid' AND time>=$time_check";
$result3           = mysqli_query($con, $sql3); 
$count_user_online = mysqli_num_rows($result3);


$sql4              = "SELECT * FROM $tbl_name WHERE admin_id= '$uid' order by `id` DESC";

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <script src="assets/js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function(){

    $("#sdomain").keyup(function(){

         var sdomain = $(this).val();
         var usernameRegex = /^[a-zA-Z0-9]+$/;

         if(usernameRegex.test(sdomain) && sdomain != ''){

              $.ajax({
                   url: 'dcheck.php',
                   type: 'post',
                   data: {sdomain: sdomain},
                   success: function(response){

                        $('#uname_response').html(response);

                   }
              });
         }else{
              $("#uname_response").html("<span style='color: red;'>Enter valid Domain Name.</span>");
         }

    });

 });
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-ZQ7CJ7ZF0R"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-ZQ7CJ7ZF0R');
</script>

  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>My Dashboard - ExtraGo.in</title>
  <meta content="" name="description">
  <meta content="" name="keywords">


<link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">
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


<style>
  .step {
    display: none;
  }
  .step.active {
    display: block;
  }
  .stepper-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
  }
  .stepper-header .step-indicator {
    flex: 1;
    text-align: center;
    position: relative;
  }
  .stepper-header .step-indicator::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 2px;
    background-color: #dee2e6;
    z-index: 0;
  }
  .stepper-header .step-number {
    display: inline-block;
    background-color: #dee2e6;
    color: #000;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    line-height: 35px;
    z-index: 1;
    position: relative;
  }
  .stepper-header .active .step-number {
    background-color: #0d6efd;
    color: #fff;
  }
</style>

</head>

<body>

  <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1><h3>Welcome <?=$data['admin_name'];?></h3></h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">My Dashboard</a></li>
             
     
    <li class="breadcrumb-item active">Last Login time  :  <?php 
     echo date('d/m/Y H:i:s', $sdata['log_time']);
     ?></li>
        </ol>
      </nav>
    </div><!-- End Page Title -->






<!-- Button -->
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#siteWizardModal">
  Create New Website
</button>

<!-- Modal -->
<div class="modal fade" id="siteWizardModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title">Create Your Website</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <!-- Step Indicators -->
        <div class="stepper-header mb-4 d-flex justify-content-between text-center">
          <div class="step-indicator active" id="stepIndicator1"><span class="step-number">1</span><br><small>Subdomain</small></div>
          <div class="step-indicator" id="stepIndicator2"><span class="step-number">2</span><br><small>Theme</small></div>
          <div class="step-indicator" id="stepIndicator3"><span class="step-number">3</span><br><small>Editor</small></div>
        </div>

        <!-- Step 1 -->
        <div class="step active" id="step1">
          <h5 class="mb-3">Choose Your Subdomain</h5>
          

          
          <div class="input-group mb-3">
            <input required="true" min="3" maxlength="40" id="sdomain" type="text" class="form-control" name="sdomain" placeholder="Enter Subdomain Name Here" aria-label="Subdomain Name" aria-describedby="basic-addon2">
            <span class="input-group-text" id="basic-addon2">.<?=$var['app_url'];?></span>
          </div>
          <div id="uname_response" class="mb-3"></div>
          <input type="hidden" name="fdomain" id="fdomain" value="<?=$var['app_url'];?>">
          <input type="hidden" name="uhash" id="uhash" value="<?=session_id();?>">
          <input type="hidden" name="domain" id="domain" value="<?=$var['app_url'];?>">
        </div>

        <!-- Step 2 -->
        <div class="step" id="step2">
          <h5 class="mb-3">Select a Theme</h5>
               

          <ul class="nav nav-tabs" id="themeTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="tab-all" data-cat="0" type="button" role="tab">All</button>
  </li>
  <?php
  $tabs = mysqli_query($con, "SELECT * FROM site_cat ORDER BY id ASC");
  while ($tab = mysqli_fetch_assoc($tabs)) {
    echo '<li class="nav-item" role="presentation">
      <button class="nav-link" id="tab-' . $tab['id'] . '" data-cat="' . $tab['id'] . '" type="button" role="tab">'
      . htmlspecialchars($tab['cat_name']) .
      '</button></li>';
  }
  ?>
</ul>

<div class="tab-content mt-3" id="tabContent">
  
   
            
        
         
  
  
  <div id="themeContainer">
    <!-- Themes will be loaded here dynamically -->
  </div>
</div>

          
       
        </div>

        <!-- Step 3 -->
        <div class="step" id="step3">
          <div class="text-center py-4">
            <h5>Ready to Launch Your Editor?</h5>
            <p class="text-muted">Subdomain: <strong id="finalSubdomain"></strong><br>Theme: <strong id="finalTheme"></strong></p>
            <button class="btn btn-success" id="launchEditorBtn">Launch Editor</button>
          </div>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
        <button class="btn btn-primary" id="nextBtn" onclick="nextPrev(1)">Next</button>
      </div>

    </div>
  </div>
</div>


<style>
.step { display: none; }
.step.active { display: block; }
.stepper-header .step-indicator {
  flex: 1;
  padding: 10px;
  border-bottom: 3px solid #ccc;
}
.stepper-header .active {
  border-color: #0d6efd;
  color: #0d6efd;
}
.theme-card {
  cursor: pointer;
  transition: all 0.3s ease;
}
.theme-card:hover {
  transform: scale(1.03);
}
</style>






<hr/>
    <section style="background-color: #d4f2fc;" class="section dashboard">
      <div class="row">
          
          
    <div class="container-fluid my-4">
  <div class="row">

    <div class="col-12">
      <div style="margin:15px;" class="card shadow-sm border-1">

        <!-- Card Header -->
        <div class="card-header bg-light border-bottom">
          <h5 class="mb-0 fw-bold text-danger">
            My Active Plan
          </h5>
        </div>

        <!-- Card Body -->
        <div class="card-body">

          <div class="row g-4 align-items-start">

            <!-- Column 1 : Plan Info -->
            <div style="padding-top:10px;" class="col-md-4">
              <h5 class="fw-bold text-success">
                <?=$plandata['plan_name'];?>
              </h5>
              <p class="mb-0 text-muted">
                ₹ <?=$plandata['ammount'];?> / year
              </p>
            </div>

            <!-- Column 2 : Status -->
            <div style="padding-top:10px;" class="col-md-4">

<?php 
$tsp = time();
if($data['ammount_paid']=="" || $tsp >= $data['expiry_date'])
{
    if($data['ammount_paid']=="")
    {
        $_SESSION['ammount'] = $plandata['ammount'];
?>
              <span class="badge bg-danger mb-2">
                Amount Not Paid
              </span>

<?php
    }
    elseif($tsp >= $data['expiry_date'])
    {
        $_SESSION['ammount'] = $plandata['ammount'];
?>
              <span class="badge bg-warning text-dark mb-2">
                Plan Expired
              </span>

<?php
    }
}
else
{
?>
              <span class="badge bg-success mb-2">
                Amount Paid
              </span>

              <p class="text-muted mt-2">
                Expiry:
                <strong><?=date('d F Y', $data['expiry_date']);?></strong>
              </p>
<?php } ?>

            </div>

            <!-- Column 3 : Action -->
            <div style="padding-top:10px;" class="col-md-4">

<?php 
if($data['ammount_paid']=="" || $tsp >= $data['expiry_date'])
{
?>
              <form action="pay.php" method="post">
                <input type="hidden" name="price" value="<?=$plandata['ammount'];?>">
                <input type="hidden" name="customername" value="<?=$data['admin_name'];?>">
                <input type="hidden" name="email" value="<?=$data['email'];?>">
                <input type="hidden" name="contactno" value="<?=$data['mobile'];?>">
                <input type="hidden" name="uhash" value="<?=session_id();?>">

                <button type="submit" name="submit" class="btn btn-primary w-100">
                  <?= ($data['ammount_paid']=="") ? 'Activate Plan' : 'Renew Plan'; ?>
                </button>
              </form>
<?php } ?>

            </div>

          </div>

          <hr>

<?php 
if(!empty($data['expiry_date']) && $tsp >= $data['expiry_date'])
{
?>
          <div class="alert alert-danger mt-3">
            Plan expired on <?=date('d F Y', $data['expiry_date']);?>.
            Please renew your plan.
          </div>
<?php } ?>

<?php 
if($data['plan_id']==1 && $data['ammount_paid']=="" && isset($data['trail_date']) && $tsp <= $data['expiry_date'] && $data['trail_date'] <= $data['expiry_date'])
{
?>
          <div class="alert alert-info mt-3">
            Trial Mode active until
            <strong><?=date('d F Y, H:i:s', $data['expiry_date']);?></strong>
          </div>
<?php } ?>

<?php 
if(isset($_REQUEST['info']) && is_numeric($_REQUEST['info']) && $_REQUEST['info']==10)
{
?>
<script>
  alert('Please Buy/Renew your plan to use all services.');
</script>

<div class="alert alert-warning text-center fw-semibold">
  Please Buy/Renew your plan to use all services.
</div>
<?php } ?>

        </div>
      </div>
    </div>

  </div>
</div>

          
          
          




        <!-- Left side columns -->
        <div class="col-lg-12">
          <div class="row">

            <!-- Sales Card -->
            <div class="col-xxl-4 col-md-4">
              <div class="card info-card sales-card">

               
                <div class="card-body">
                                <h5 class="card-title"></h5>
 
                  <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-display-fill"></i>
                    </div> 
                    <div class="ps-6">
                    
                      <div style="font-size: 20px;font-weight: bold;"><a href="sites.php?uhash=<?=session_id();?>">My Websites (<?=$sites;?>)</a></div>
                    

                    </div>
                  </div>
                </div>

              </div>
            </div><!-- End Sales Card -->





            <!-- Sales Card -->
            <div class="col-xxl-4 col-md-4">
              <div class="card info-card sales-card">

               
                <div class="card-body">
                                <h5 class="card-title"></h5>
 
                  <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="ri-chat-private-line"></i>
                    </div> 
                    <div class="ps-6">
                    
                      <div style="font-size: 20px;font-weight: bold;"><a href="post_manager.php?uhash=<?=session_id();?>">Blog/Post Manager (<?=$pm_num;?>)</a></div>
                    

                    </div>
                  </div>
                </div>

              </div>
            </div><!-- End Sales Card -->



            <!-- Sales Card -->
            <div class="col-xxl-4 col-md-4">
              <div class="card info-card sales-card">

               
                <div class="card-body">
                                <h5 class="card-title"></h5>
 
                  <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-card-image"></i>
                    </div> 
                    <div class="ps-6">
                    
                      <div style="font-size: 20px;font-weight: bold;"><a href="image_manager.php?uhash=<?=session_id();?>">Image Manager (<?=$im_num;?>)</a></div>
                    

                    </div>
                  </div>
                </div>

              </div>
            </div><!-- End Sales Card -->


 <div class="col-xxl-4 col-md-4">
              <div class="card info-card sales-card">

               
                <div class="card-body">
                                <h5 class="card-title"></h5>
 
                  <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-messenger"></i>
                    </div> 
                    <div class="ps-6">
                    
                      <div style="font-size: 20px;font-weight: bold;"><a href="show_message.php?type=inbox&uhash=<?=session_id();?>">My Inbox (<?=$inbox_num;?>)</a></div>
                    

                    </div>
                  </div>
                </div>

              </div>
            </div><!-- End Sales Card -->



 <div class="col-xxl-4 col-md-4">
              <div class="card info-card sales-card">

               
                <div class="card-body">
                                <h5 class="card-title"></h5>
 
                  <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-people"></i>
                    </div> 
                    <div class="ps-6">
                    
                      <div style="font-size: 20px;font-weight: bold;">
                      <a href="visits.php?uhash=<?=session_id();?>">
                    
                      Visitors Today (<?=$today_visitors;?>)
                      
                      </a></div>
                    

                    </div>
                  </div>
                </div>

              </div>
            </div><!-- End Sales Card -->






 <div class="col-xxl-4 col-md-4">
              <div class="card info-card sales-card">

               
                <div class="card-body">
                                <h5 class="card-title"></h5>
 
                  <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                  <i class="bi bi-people-fill"></i>
                    </div> 
                    <div class="ps-6">
                    
                      <div style="font-size: 20px;font-weight: bold;">
                      <a href="visits.php?type=total&uhash=<?=session_id();?>">
                    
                      Visitors Total (<?=$total_visitors;?>)
                      
                      </a></div>
                    

                    </div>
                  </div>
                </div>

              </div>
            </div><!-- End Sales Card -->


            <!-- Recent Sales -->
            <div class="col-12">
              <div class="card recent-sales overflow-auto">


                <div class="card-body">
                  <h5 class="card-title">Online Visitors in My Sites (<?=mysqli_num_rows(mysqli_query($con,$sql3));?>)</h5>
 
      
  <?php

$db->query($sql3);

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

$sqldata = "".$sql3."";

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
      
 
                     
   
                  <table class="table table-borderless datatable">
                    <thead>
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">IP</th>
                        <th scope="col">Browser</th>
                        <th scope="col">Site and Page</th>
                        <th scope="col">Status</th>
                      </tr>
                    </thead>
                    <tbody>
                     
                                      
                     
 
<?php
$sqldata = mysqli_query($con,("".$sql3." ".$max.""));


$i = (($page-1) * $page_rows) +1;

while($info = mysqli_fetch_array($sqldata))
{
 
$stsql = "SELECT * FROM `sdomain` WHERE `id` = '".$info['site_id']."'";
$stdata = mysqli_fetch_array(mysqli_query($con,$stsql));

   
    
?>
    
           
                     
                      <tr>
                        <th scope="row"><a href="#"><?=$i;?></a></th>
                        <td><?=$info['ip'];?> (<?=ago($info['visit_time']);?>)</td>
                        <td><a href="#" class="text-primary"><?=$info['browser'];?>,<?=$info['os'];?></a></td>
                        <td>https://<?=$stdata['subdomain'];?>.<?=$stdata['domain'];?> (On Page ID: <?=$info['page_id'];?>)</td>
                        <td><span class="badge bg-success">Online</span></td>
                      </tr>
                      
                      
                      
                      
                      
  
<?php
++$i;    
}
?>
                 
                     
                      
                      
                      
                      
                      
                    </tbody>
                  </table>
<?php
}
?>

                </div>

              </div>
            </div><!-- End Recent Sales -->



            <!-- Recent Sales -->
            <div class="col-12">
              <div class="card recent-sales overflow-auto">


                <div class="card-body">
                  <h5 class="card-title">Last Visitors in all My Sites (<?=mysqli_num_rows(mysqli_query($con,$sql4));?>)</h5>
 
      
  <?php

$db->query($sql4);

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

$sqldata = "".$sql4."";

$db->query($sqldata);
$sqlrows = $db->num_rows();

$page_rows = 20;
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
      
 
                     
   
                  <table class="table table-borderless datatable">
                    <thead>
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">IP</th>
                        <th scope="col">Browser</th>
                        <th scope="col">Site and Page</th>
                        <th scope="col">Visited</th>
                      </tr>
                    </thead>
                    <tbody>
                     
                                      
                     
 
<?php
$sqldata = mysqli_query($con,("".$sql4." ".$max.""));

$i = (($page-1) * $page_rows) +1;

while($info = mysqli_fetch_array($sqldata))
{
 
$stsql = "SELECT * FROM `sdomain` WHERE `id` = '".$info['site_id']."'";
$stdata = mysqli_fetch_array(mysqli_query($con,$stsql));

   
    
?>
    
           
                     
                      <tr>
                        <th scope="row"><a href="#"><?=$i;?></a></th>
                        <td><?=$info['ip'];?></td>
                        <td><a href="#" class="text-primary"><?=$info['browser'];?>,<?=$info['os'];?></a></td>
                        <td>https://<?=$stdata['subdomain'];?>.<?=$stdata['domain'];?> (On Page ID: <?=$info['page_id'];?>)</td>
                        <td><span class="badge bg-success"><?=ago($info['visit_time']);?></span></td>
                      </tr>
                      
                      
                      
                      
                      
  
<?php
++$i;    
}
?>
                 
                   
                      
                      
                      
                      
                      
                    </tbody>
                  </table>
<?php
}
?>

                </div>

              </div>
            </div><!-- End Recent Sales -->




            <!-- Recent Sales -->
            <div class="col-12">
              <div class="card recent-sales overflow-auto">


                <div class="card-body">
                  <h5 class="card-title">Visits in my sites in last 24 hours (<?=mysqli_num_rows(mysqli_query($con,$visql));?>)</h5>
 
      
  <?php

$db->query($visql);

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

$sqldata = "".$visql."";

$db->query($sqldata);
$sqlrows = $db->num_rows();

$page_rows = 20;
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
      
 
                     
   
                  <table class="table table-borderless datatable">
                    <thead>
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">IP</th>
                        <th scope="col">Browser</th>
                        <th scope="col">Site and Page</th>
                        <th scope="col">Visited</th>
                      </tr>
                    </thead>
                    <tbody>
                     
                                      
                     
 
<?php
$sqldata = mysqli_query($con,("".$visql." ".$max.""));

$i = (($page-1) * $page_rows) +1;

while($info = mysqli_fetch_array($sqldata))
{
 
$stsql = "SELECT * FROM `sdomain` WHERE `id` = '".$info['site_id']."'";
$stdata = mysqli_fetch_array(mysqli_query($con,$stsql));

   
    
?>
    
           
                     
                      <tr>
                        <th scope="row"><a href="#"><?=$i;?></a></th>
                        <td><?=$info['ip'];?></td>
                        <td><a href="#" class="text-primary"><?=$info['browser'];?>,<?=$info['os'];?></a></td>
                        <td>https://<?=$stdata['subdomain'];?>.<?=$stdata['domain'];?> (On Page ID: <?=$info['page_id'];?>)</td>
                        <td><span class="badge bg-success"><?=ago($info['visit_time']);?></span></td>
                      </tr>
                      
                      
                      
                      
                      
  
<?php
++$i;    
}
?>
                 
                   
                      
                      
                      
                      
                      
                    </tbody>
                  </table>
<?php
}
?>

                </div>

              </div>
            </div><!-- End Recent Sales -->



          </div>
        </div><!-- End Left side columns -->










      </div>
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
<?php include("footer.php");?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous"></script>


<!-- JQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let currentStep = 1;
let selectedTheme = '';
let registeredSubdomain = '';
let registeredSid = ''; // store sid from JSON
let currentCat = 0; // current category
let currentPage = 1; // pagination

function showStep(step) {
  $('.step').removeClass('active').hide();
  $('#step' + step).addClass('active').fadeIn();
  $('.step-indicator').removeClass('active');
  $('#stepIndicator' + step).addClass('active');
  $('#prevBtn').toggle(step > 1);
  $('#nextBtn').text(step === 3 ? 'Finish' : 'Next');
}

function nextPrev(n) {
  if (n === 1 && currentStep === 1) {
    registerSubdomain();
  } 
  else if (n === 1 && currentStep === 2) {
    if (!selectedTheme) {
      alert('Please select a theme.');
      return;
    }
    currentStep++;
    showStep(currentStep);
    $('#finalSubdomain').text(registeredSubdomain);
    $('#finalTheme').text(selectedTheme);
  } 
  else if (n === -1) {
    currentStep--;
    showStep(currentStep);
  } 
  else if (n === 1 && currentStep === 3) {
    launchEditor();
  }
}

function registerSubdomain() {
  const sdomain = $('#sdomain').val().trim();
  const domain = $('#domain').val().trim();

  if (sdomain.length < 3) {
    $('#uname_response').html("<span style='color:red;'>Subdomain must have at least 3 characters.</span>");
    return;
  }

  $('#uname_response').html("<span style='color:blue;'>Registering subdomain...</span>");


//


  $.ajax({
    url: 'register_subdomain.php',
    type: 'POST',
    data: { sdomain: sdomain, domain: domain },
    dataType: 'json',
    timeout: 10000,
    success: function(res) {
      if (res.status === 'success') {
        registeredSubdomain = `${sdomain}.${domain}`;
        registeredSid = res.sid;
        $('#uname_response').html(`<span style='color:green;'>${res.message}</span>`);
        setTimeout(() => {
          currentStep++;
          showStep(currentStep);
          loadThemes(registeredSid, 0, 1); // Load first page of all themes
        }, 800);
      } else {
        $('#uname_response').html(`<span style='color:red;'>${res.message}</span>`);
      }
    },
    error: function(xhr, status, error) {
      console.error("AJAX Error:", status, xhr.responseText);
      $('#uname_response').html("<span style='color:red;'>Server error. Please try again.</span>");
    }
  });
}


//



function loadThemes(sid, catId = 0, page = 1) {
  $('#themeContainer').html('<div class="text-center text-muted py-5">Loading themes...</div>');

  currentCat = catId;
  currentPage = page;

  $.ajax({
    url: 'fetch_themes.php',
    type: 'GET',
    data: { sid: sid, cat: catId, seepage: page },
    success: function(data) {
      $('#themeContainer').html(data);
    },
    error: function() {
      $('#themeContainer').html('<div class="alert alert-danger">Failed to load themes. Try again.</div>');
    }
  });
}

// Tab click handler
$(document).on('click', '.nav-link', function() {
  $('.nav-link').removeClass('active');
  $(this).addClass('active');
  const catId = $(this).data('cat') || 0;
  loadThemes(registeredSid, catId, 1);
});

// Pagination click handler
$(document).on('click', '.page-link', function(e) {
  e.preventDefault();
  const page = $(this).data('page');
  if (page) {
    loadThemes(registeredSid, currentCat, page);
  }
});

// Theme selection
$(document).on('click', '.theme-card', function() {
  $('.theme-card').removeClass('border-primary shadow');
  $(this).addClass('border-primary shadow');
  selectedTheme = $(this).data('theme');
});

// Launch editor
function launchEditor() {
  const sub = registeredSubdomain.replace(/\s/g, '');
  if (sub && selectedTheme && registeredSid) {
    window.location.href = 'editor.php?sid=' + encodeURIComponent(registeredSid) +
      '&subdomain=' + encodeURIComponent(sub) +
      '&theme=' + encodeURIComponent(selectedTheme);
  } else {
    alert('Please complete all steps first.');
  }
}

// Reset modal
$('#siteWizardModal').on('shown.bs.modal', function() {
  currentStep = 1;
  showStep(1);
  $('#uname_response').html('');
  registeredSid = '';
  registeredSubdomain = '';
  selectedTheme = '';
});
</script>

</body>

</html>