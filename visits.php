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


$session    = session_id();
$time       = time();
$time_check = $time-300;     //We Have Set Time 5 Minutes
$tbl_name   = "total_visitors";


$visql    = "SELECT * FROM $tbl_name WHERE  admin_id= '$uid' order by `id` DESC";
$result3 = mysqli_query($con, $visql);
$total_visitors = mysqli_num_rows($result3);


$day1 = time()-86400;// 1 day
$visql    = "SELECT * FROM $tbl_name WHERE  admin_id= '$uid' AND time>=$day1 order by `id` DESC";
$result3 = mysqli_query($con, $visql);
$today_visitors = mysqli_num_rows($result3);



$sql3              = "SELECT * FROM $tbl_name WHERE admin_id= '$uid' AND time>=$time_check order by `id` DESC";
$result3           = mysqli_query($con, $sql3); 
$count_user_online = mysqli_num_rows($result3);


$sql4              = "SELECT * FROM $tbl_name WHERE admin_id= '$uid' order by `id` DESC";

?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Traffic Stastics - ExtraGo.in</title>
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

</head>

<body>

  <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1><h3>Traffic Stastics</h3></h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">My Dashboard</a></li>
          <li class="breadcrumb-item active">Traffic Stastics</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    




    <section style="background-color: #d4f2fc;" class="section dashboard">
      <div class="row">


 <div class="card">
            <div class="card-body">
              
              <!-- Pills Tabs -->
              <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Total Visitors (<?=mysqli_num_rows(mysqli_query($con,$sql4));?>)</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Today Visitors (<?=mysqli_num_rows(mysqli_query($con,$visql));?>)</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Online (<?=mysqli_num_rows(mysqli_query($con,$sql3));?>)</button>
                </li>
              </ul>
              
              
              
              
              
              <div class="tab-content pt-2" id="myTabContent">
               
               
               
               
               
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                  
                   
      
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

$page_rows = 100;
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
                  
                  
                  
      

<div align="center" class="card">
            <div style="margin-top: 30px;text-align: center;alignment-adjust: central;" align="center" class="card-body">
             <!-- Basic Pagination -->
              <nav aria-label="Page navigation example">
                <ul style="text-align: center;" align="center" class="pagination justify-content-center">

<?php
echo "<li class='page-item disabled'><a class='page-link' href=''>Pages: </a></li>";

if($page ==1)
{
}
else
{
$prev = $page-1;

echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$prev."'>
&laquo; Previous</a></li>";

}
if($page >=2)
{
    $pback = $page-1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pback."'>".$pback."</a></li>";

}
echo "<li class='page-item active' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$page."'>".$page."</a></li>";


if($page < $last)
{
    $pnext = $page+1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pnext."'>".$pnext."</a></li>";

}


echo "<li class='page-item disabled'><a class='page-link' href=''>of</a></li>";
echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$last."'>".$last."</a></li>";

if($page == $last)
{
}
else
{
$next = $page+1;
echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$next."'>
Next &raquo;</a></li>";
}
}
else
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
No Record Found
</div>";
}
?>

 
                </ul>
              </nav>






            </div>
          </div>


    
            
                 
                  
                  
                      </div>
               
               
               
               
               
               
               
               
               
               
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="profile-tab">
                
                 
      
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

$page_rows = 100;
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
}else
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
No Record Found
</div>";
}
?>

                
                </div>
                
                
                
                
                
                
                
                <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="contact-tab">
                  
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

$page_rows = 100;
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
else
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
No Record Found
</div>";
}
?>

                 </div>
              </div><!-- End Pills Tabs -->

            </div>
          </div>










      </div>
    </section>




  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
<?php include("footer.php");?>

</body>

</html>