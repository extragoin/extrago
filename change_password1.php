<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';

if(isset($_REQUEST['id']) && isset($_REQUEST['pin']) && isset($_REQUEST['t']))
{
$email = base64_decode(strip_tags(htmlentities(trim(stripslashes($_REQUEST['id'])))));
$pin = base64_decode(strip_tags(htmlentities(trim(stripslashes($_REQUEST['pin'])))));
$time = base64_decode($_REQUEST['t']);
}
else
{
header("location: logout.php");
exit;
}
$msg = isset($msg) ? $msg : '';

$ten_minutes = $time + (10 * 60);

if(time() > $ten_minutes)
{
    $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Password Reset Link Expired.</div>";
$go = 0;
}
else
{
    $go = 1;
}



$sql = "SELECT * FROM `web_admin` WHERE `email` = '".mysqli_real_escape_string($con,$email)."' AND `spin` = '".$pin."'";
$data = mysqli_fetch_array(mysqli_query($con,$sql));

$rows = mysqli_num_rows(mysqli_query($con,$sql));



if(isset($_POST['submit']))
{

$pass1 = strip_tags(htmlentities(trim(stripslashes($_POST['pass1']))));
$pass2 = strip_tags(htmlentities(trim(stripslashes($_POST['pass2']))));

if($pass1 == "" || $pass2 == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Fill in All Fields.</div>";
}
else
{
if(time() > $ten_minutes)
{
    $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Password Reset Link Expired.</div>";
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


if($rows !=1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Email Request</div>";
}
else
{

$password = password_hash($pass1,PASSWORD_DEFAULT);
$sql = "UPDATE `web_admin` SET `password`='".$password."' WHERE `email`='".$email."'";
if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid green;margin:5px;padding:10px;' class='OK' align='center'>
Password Changed Successfully.
</div>";
header("location: login.php?info=5");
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
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Change Password - <?=$var['app_name']; ?></title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assetsfront/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assetsfront/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assetsfront/vendor/aos/aos.css" rel="stylesheet">
  <link href="assetsfront/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assetsfront/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assetsfront/css/main.css" rel="stylesheet">

</head>

<body class="starter-page-page">

<?php
include('header1.php');
?>


  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Change Password</h1>
              <p class="mb-0">Reset Password</p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Reset Password</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->



        <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">

        <div style="padding-top:15px; background: white;border: 0px solid green;color: black;a color:blue;" class="container px-5 py-24 mx-auto">

    <div class="flex flex-col text-left w-full mb-20">

       <!-- Add Bootstrap CSS (Make sure this is in your <head> or before this block) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <div class="text-center">
        <?= $msg; ?>
    </div>

    <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <div class="row mb-3">
            <label for="pass1" class="col-sm-4 col-form-label">Enter New Password:</label>
            <div class="col-sm-8">
                <input id="pass1" placeholder="New Password" required class="form-control" type="password" name="pass1" value=""/>
            </div>
        </div>

        <div class="row mb-3">
            <label for="pass2" class="col-sm-4 col-form-label">Confirm New Password:</label>
            <div class="col-sm-8">
                <input id="pass2" placeholder="Confirm New Password" required class="form-control" type="password" name="pass2" value=""/>
                <input type="hidden" name="id" value="<?= base64_encode($email); ?>" />
                <input type="hidden" name="pin" value="<?= base64_encode($pin); ?>" />
                <input type="hidden" name="t" value="<?= base64_encode($time); ?>" />
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
                <button name="submit" type="submit" class="btn btn-primary">Change Password</button>
            </div>
        </div>
    </form>
</div>





    </div>



    </div>


        </div>

    </section><!-- /Starter Section Section -->







  </main>



<?php
include('footer1.php');
?>



  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assetsfront/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assetsfront/vendor/php-email-form/validate.js"></script>
  <script src="assetsfront/vendor/aos/aos.js"></script>
  <script src="assetsfront/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assetsfront/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assetsfront/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assetsfront/js/main.js"></script>

</body>

</html>