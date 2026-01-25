<?php

include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'config.php';
include_once 'modules/db_module.php';
require('razorpay-php/Razorpay.php');
include_once 'modules/session1.php';
session_start();
$msg = isset($msg) ? $msg : '';
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;


if(!isset($_SESSION['uid']))
{
header("location: cpanel.php?uhash=".session_id()."");
exit;
}
else
{ 
    $uid = htmlentities(trim(addslashes($_SESSION['uid'])));
}



$sql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$userdata = mysqli_fetch_array(mysqli_query($con,$sql));
$planid = $userdata['plan_id'];
$plansql = "SELECT * FROM `user_plan` WHERE `id` = '".$planid."'";
$plandata = mysqli_fetch_array(mysqli_query($con,$plansql));







$success = true;

$error = "Payment Failed";

if (empty($_POST['razorpay_payment_id']) === false)
{
    $api = new Api($keyId, $keySecret);

    try
    {
        // Please note that the razorpay order ID must
        // come from a trusted source (session here, but
        // could be database or something else)
        $attributes = array(
            'razorpay_order_id' => $_SESSION['razorpay_order_id'],
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_signature' => $_POST['razorpay_signature']
        );

        $api->utility->verifyPaymentSignature($attributes);
    }
    catch(SignatureVerificationError $e)
    {
        $success = false;
        $error = 'Razorpay Error : ' . $e->getMessage();
    }
}

if ($success === true)
{
    $date = time();
    $year = strtotime('+1 years', $date);
    $razorpay_order_id = $_SESSION['razorpay_order_id'];
    $razorpay_payment_id = $_POST['razorpay_payment_id'];
    $email = $_SESSION['email'];
    $price = $_SESSION['price'];
    
    
    
$sql = "SELECT `razorpay_payment_id` FROM `orders` WHERE `razorpay_payment_id` = '".$razorpay_payment_id."'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken >0)
{
$msg = "This Payment Record is already saved.";
}
else
{
    
    $sql = "INSERT INTO `orders` (`admin_id`, `site_id`, `order_id`, `razorpay_payment_id`, `status`, `email`, `price`, `buy_date`, `exp_date`) 
    VALUES ('5', '1', '$razorpay_order_id', '$razorpay_payment_id', 'success', '$email', '$price', '".time()."', '$year')";
    if(mysqli_query($con, $sql)){
        
        
        $sql = "UPDATE `web_admin` SET `plan_id`='".$planid."', `ammount_paid`='".$price."', `buy_date`='".$date."', `expiry_date`='".$year."' WHERE `id`='".$uid."'";
        mysqli_query($con, $sql);
     $msg = "Payment Record saved.";
    }
    
    
    
    
}    
    
    

    $html = "
    <div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
<p>Your payment was successful</p>
    
    
             <p>Payment ID: {$_POST['razorpay_payment_id']}</p>
             
             <p>
             {$msg}
             </p>
             
             </div>";

    
}
else
{
    $html = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>

<p>Your payment failed</p>
             <p>{$error}</p></div>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
<script src="assets/js/jquery-1.9.1.js"></script>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Payment Details - <?=$var['app_name']; ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">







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
</head>

<body>

    <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->


  
  
  
  <main id="main" class="main">



    <div class="pagetitle">
      <h1>Payment details</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item active">Payment status</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

            
  <section class="section">
      
   

      
      </section>                
      
        <section style="background-color: #d4f2fc;" class="section">
     
<div align="center" class="col-lg-12">
<div class="row">

<!-- Sales Card -->
            <div class="col-xxl-12 col-md-12">
              <div style="margin: 0px; padding: 30px; border: 2px solid black; background: lightyellow;color: green;font-weight: bold;" class="card info-card sales-card">

               
<h5><b><span style="color: black;"><?=$html;?></span> 


<hr />

<h4><a href="cpanel.php?uhash=<?=session_id();?>">Go To Dashboard</a></h4>

<hr />


</div></div>





</div>
<br />
</div>


    </section>

  </main><!-- End #main -->


  <!-- ======= Footer ======= -->
<?php include("footer.php");?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous"></script>
  

</body>

</html>
