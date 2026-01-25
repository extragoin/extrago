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



$sql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$data = mysqli_fetch_array(mysqli_query($con,$sql));


$msg = isset($msg) ? $msg : '';


if(isset($_POST['submit']))
{

$message = htmlentities($_REQUEST['message']);
$date = date("l jS \of F Y h:i:s A") . "<br>";
$toemail = "joinldwap@gmail.com";

if($message == "" || strlen($message) < 15)
{
$msg = "<div class='error' align='center'>Please Add at least 15 charcaters in message.</div>";
}
else
{
    
    
$message = "<b>Website Enquiry</b><table style'border:5px solid green;margin:10px;padding:30px;background:lightblue;'>
<tr><td></td></tr>
<tr><td><b>Message:</b></td><td> ".$message." </td></tr>
<tr><td><b>Registered Name:</b></td><td> ".$data['admin_name']." </td></tr>
<tr><td><b>Registered Email:</b></td><td> ".$data['email']." </td></tr>
<tr><td><b>Registered Mobile:</b></td><td> ".$data['mobile']." </td></tr>
<tr><td><b>Submission Date:</b></td><td> ".$date." </td></tr>
</table>";

$subject = "Enquiry From Website";
$from = "admin@extrago.in";
$headers  = "From: " . strip_tags($from) . "\r\n";
$headers .= "Reply-To: " . strip_tags($email) . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

mail($toemail,$subject,$message,$headers);

$msg = "<div align='center' style='border: 3px solid green;padding:10px;' class='OK'>
 <b>Support Request Sent Successfully. You will recieve a reply soon.</b></div></br>";


}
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

  <title>Contact Support - <?=$var['app_name']; ?></title>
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
      <h1>Contact Support</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">My Dashboard</a></li>
          <li class="breadcrumb-item active">Contact Support</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->    





         
  <section class="section">
      
   
    <?=$msg;?>
    

 
      
      </section>                











    <section style="background-color: #d4f2fc;" class="section">




      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Contact Support</h5>

              <!-- General Form Elements -->
              <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">


                <div class="row mb-3">
                  <label for="inputPassword" class="col-sm-2 col-form-label">Enter Your Query/Message:</label>
                  <div class="col-sm-10">
                    <textarea maxlength="4000" name="message" class="form-control" style="height: 200px"></textarea>
                  <input type="hidden" name="uhash" value="<?=session_id();?>" />
                  </div>
                </div>
                
                
                 
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label"></label>
                  <div class="col-sm-10">
                    <button name="submit" type="submit" class="btn btn-primary">Submit</button>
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