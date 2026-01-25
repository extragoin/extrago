<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'config.php';
include_once 'modules/db_module.php';
require('razorpay-php/Razorpay.php');
include_once 'modules/session1.php';
session_start();

use Razorpay\Api\Api;
$api = new Api($keyId, $keySecret);



$ammount = $_SESSION['ammount'];
$price = $_POST['price'];



if(!isset($_SESSION['uid']) || $_REQUEST['uhash'] != session_id())
{
header("location: cpanel.php?uhash=".session_id()."");
exit;
}
else
{ 
    $uid = htmlentities(trim(addslashes($_SESSION['uid'])));
}

if(!isset($_SESSION['ammount']) || $_SESSION['ammount'] != $_POST['price'])
{
header("location: cpanel.php?uhash=".session_id()."");
exit;
}





$sql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$userdata = mysqli_fetch_array(mysqli_query($con,$sql));
$planid = $userdata['plan_id'];
$plansql = "SELECT * FROM `user_plan` WHERE `id` = '".$planid."'";
$plandata = mysqli_fetch_array(mysqli_query($con,$plansql));







$_SESSION['price'] = $price;


$customername = $_POST['customername'];


$email = $_POST['email'];
$_SESSION['email'] = $email;


$contactno = $_POST['contactno'];


$orderData = [
    'receipt'         => 'user-'.$uid.'',
    'amount'          => $price * 100, // 2000 rupees in paise
    'currency'        => 'INR',
    'payment_capture' => 1 // auto capture
];

$razorpayOrder = $api->order->create($orderData);

$razorpayOrderId = $razorpayOrder['id'];

$_SESSION['razorpay_order_id'] = $razorpayOrderId;

$displayAmount = $amount = $orderData['amount'];

if ($displayCurrency !== 'INR')
{
    $url = "https://api.fixer.io/latest?symbols=$displayCurrency&base=INR";
    $exchange = json_decode(file_get_contents($url), true);

    $displayAmount = $exchange['rates'][$displayCurrency] * $amount / 100;
}

$data = [
    "key"               => $keyId,
    "amount"            => $amount,
    "name"              => "ExtraGo.iN - ".$plandata['plan_name']." Plan",
    "description"       => "Plan-".$plandata['plan_name']."",
    "image"             => "https://extrago.in/img/logo.png",
    "prefill"           => [
    "name"              => $customername,
    "email"             => $email,
    "contact"           => $contactno,
    ],
    "notes"             => [
    "address"           => "",
    "merchant_order_id" => "Plan-".$plandata['id']."",
    ],
    "theme"             => [
    "color"             => "#F37254"
    ],
    "order_id"          => $razorpayOrderId,
];

if ($displayCurrency !== 'INR')
{
    $data['display_currency']  = $displayCurrency;
    $data['display_amount']    = $displayAmount;
}

$json = json_encode($data);
?>



<!DOCTYPE html>
<html lang="en">

<head>
<script src="assets/js/jquery-1.9.1.js"></script>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Pay Now - <?=$var['app_name']; ?></title>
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
      <h1>Pay Now</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item active">Pay Now</li>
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

               
<h5><b><span style="color: black;">


          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Plan and Account Details</h5>
                <!-- Table Variants -->
              <table class="table">
             
                <tbody>
                  
                  <tr class="table-primary">
                    <th scope="row">Name</th>
                    <td><?=$userdata['admin_name'];?></td>
                   
                  </tr>
                  <tr class="table-secondary">
                    <th scope="row">Email</th>
                    <td><?=$userdata['email'];?></td>
                  
                  </tr>
                  <tr class="table-success">
                    <th scope="row">Mobile</th>
                    <td><?=$userdata['mobile'];?></td>
                 
                  </tr>
                  <tr class="table-secondary">
                    <th scope="row">Amount</th>
                    <td><?=$plandata['ammount'];?> INR</td>
                  
                  </tr>
                  <tr class="table-warning">
                    <th scope="row">Plan Valid For</th>
                    <td>1 Year</td>
                    
                  </tr>
                 
                </tbody>
              </table>
              <!-- End Table Variants -->



<form action="verify.php" method="POST">
  <script
    src="https://checkout.razorpay.com/v1/checkout.js"
    data-key="<?php echo $data['key']?>"
    data-amount="<?php echo $data['amount']?>"
    data-currency="INR"
    data-name="<?php echo $data['name']?>"
    data-image="<?php echo $data['image']?>"
    data-description="<?php echo $data['description']?>"
    data-prefill.name="<?php echo $data['prefill']['name']?>"
    data-prefill.email="<?php echo $data['prefill']['email']?>"
    data-prefill.contact="<?php echo $data['prefill']['contact']?>"
    data-notes.shopping_order_id="Plan-<?=$plandata['id'];?>"
    data-order_id="<?php echo $data['order_id']?>"
    <?php if ($displayCurrency !== 'INR') { ?> data-display_amount="<?php echo $data['display_amount']?>" <?php } ?>
    <?php if ($displayCurrency !== 'INR') { ?> data-display_currency="<?php echo $data['display_currency']?>" <?php } ?>
  >
  </script>
  <!-- Any extra fields to be submitted with the form but not sent to Razorpay -->
  <input type="hidden" name="uhash" value="<?=session_id();?>">
</form>




            </div>
          </div>

</span> 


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








