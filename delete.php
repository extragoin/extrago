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



if(isset($_REQUEST['sid']) && is_numeric($_REQUEST['sid']))
{
    $sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));
}
else
{
header("location: logout.php");
exit;
}


$subdomain_sql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";
$subdomain_data = mysqli_fetch_array(mysqli_query($con,$subdomain_sql));
$db->query($subdomain_sql);
if($db->num_rows() != 1)
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
}

$msg = isset($msg) ? $msg : '';




if(isset($_POST['submit']))
{
$password = strip_tags(htmlentities(trim(stripslashes($_POST['password']))));


$sql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$data = mysqli_fetch_array(mysqli_query($con,$sql));
$auth = password_verify($password, $data['password']);

if($auth == true)
{

$sql = "SELECT * FROM `pages` WHERE `site_id` = '".$sid."'";
$num = mysqli_num_rows(mysqli_query($con,$sql));
if($num >=1)
{
$sql = "DELETE FROM `pages` WHERE `site_id` = '".$sid."'";
mysqli_query($con,$sql);
}



$sql = "SELECT * FROM `site_data` WHERE `site_id` = '".$sid."'";
$num = mysqli_num_rows(mysqli_query($con,$sql));
if($num >=1)
{
$sql = "DELETE FROM `site_data` WHERE `site_id` = '".$sid."'";
mysqli_query($con,$sql);
}




$zsql = "SELECT `var_value` FROM `vstore` WHERE `site_id` = '".$sid."' AND `var_type` = 'image' AND `is_locked` = 'no'";
$zresult = mysqli_query($con,$zsql);

$num = mysqli_num_rows($zresult);
if($num >=1)
{
while($zdata = mysqli_fetch_array($zresult))
{
    if($zdata['is_locked'] == "no")
    {
    unlink("logo/".$zdata['var_value']."");
    }
      
    

      
}



$sql = "DELETE FROM `vstore` WHERE `site_id` = '".$sid."'";
mysqli_query($con,$sql);

}








$sql = "DELETE FROM `sdomain` WHERE `id` = '".$sid."'";
mysqli_query($con,$sql);


if(mysqli_query($con,$sql))
{
header("location: sites.php?added=2&uhash=".session_id()."");
$db->close();
ob_end_flush();

}
else
{
$msg = "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>Problem Occurred. Try again Later.</div>";
}


}
else
{
  $msg = "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>Invalid Password.</div>";
  
}



}
else
{
 $msg = "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>Invalid Request.</div>";
    
}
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

  <title>Delete Website - <?=$var['app_name']; ?></title>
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
      <h1>Delete Website</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item active">Delete Website</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->    





         
  <section class="section">
      
   
    <?=$msg;?>
 
<?php

      
echo '<div style="border: 3px solid green;margin:10px;padding:10px;" class="OK" align="center"><b>
      <a style="alignment-adjust: central;" class="text-blue-600 visited:text-purple-600 hover:text-red-600" 
      href="sites.php?sid='.$sid.'&uhash='.session_id().'"> Go to Website Panel</a></b></div>';
      


 
?>    


               
      
                   
      </section>                
      

    <section style="background-color: #d4f2fc;" class="section">
 
 
 
 
 
 
    </section>






  </main><!-- End #main -->


  <!-- ======= Footer ======= -->
<?php include("footer.php");?>



</body>

</html>