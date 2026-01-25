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



if(isset($_POST['submit']))
{
$email = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['email'])))));
$oldpass = strip_tags(htmlentities(trim(stripslashes($_POST['oldpass']))));    
$pass1 = strip_tags(htmlentities(trim(stripslashes($_POST['pass1']))));
$pass2 = strip_tags(htmlentities(trim(stripslashes($_POST['pass2']))));

if($email == "" || $pass1 == "" || $pass2 == "" || $oldpass == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Fill in All Fields.</div>";
}
else
{
if(!filter_var($email, FILTER_VALIDATE_EMAIL))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'  class='error' align='center'>Invalid Email.</div>";
}
else
{
if(strlen($pass1) <6 || strlen($pass2) <6)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Password Must Have at least 6 Characters.</div>";
}
else
{    
if($pass1 != $pass2)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Both New Password must be same.</div>";
}
else
{

//echo "Db email: ".$data['email']."";

//echo "posted email: ".$email."";


if($data['email'] != $email)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Email Request</div>";
}
else
{

$auth = password_verify($oldpass, $data['password']);

if($auth != true)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Old Password is wrong.</div>";
}
else
{
$password = password_hash($pass1,PASSWORD_DEFAULT);
$sql = "UPDATE `web_admin` SET `password`='".$password."' WHERE `id`='".$uid."'";
if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid green;margin:5px;padding:10px;' class='OK' align='center'>
Password Changed Successfully.</div>";
}
else
{
$msg = "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request.</div>";
}
}
}
}
}
}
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

  <title>Change Password - <?=$var['app_name']; ?></title>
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
      <h1>Change Password</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">My Dashboard</a></li>
          <li class="breadcrumb-item active">Change Password</li>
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
              <h5 class="card-title">Change Password</h5>

              <!-- General Form Elements -->
              <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Enter Your Email:</label>
                  <div class="col-sm-8">
                    <input required="true" placeholder="abc@example.com" class="form-control" type="text" name="email" value=""/> 
                    <input type="hidden" name="uhash" value="<?=session_id();?>" />
                
                  </div>
                </div>
                  <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Old Password:</label>
                  <div class="col-sm-8">
                    <input required="" class="form-control" type="password" name="oldpass" value=""/> 
                    
                  </div>
                </div>
                    <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Enter New Password:</label>
                  <div class="col-sm-8">
                    <input required="" class="form-control" type="password" name="pass1" value=""/> 
                    
                  </div>
                </div>
                    <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Confirm New Password:</label>
                  <div class="col-sm-8">
                    <input required="" class="form-control" type="password" name="pass2" value=""/> 
                    
                  </div>
                </div>
               
                 
                <div class="row mb-3">
                  <label class="col-sm-4 col-form-label"></label>
                  <div class="col-sm-8">
                    <button name="submit" type="submit" class="btn btn-primary">Change Password</button>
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