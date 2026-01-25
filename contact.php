<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';
session_start();
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Contact Us - <?=$var['app_name']; ?></title>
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
              <h1>Contact</h1>
              <p class="mb-0">Contact Us - <?=$var['app_name']; ?></p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Contact Us - <?=$var['app_name']; ?></li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->



        <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">

        <div style="padding-top:15px; background: white;border: 0px solid green;color: black;a color:blue;" class="container px-5 py-24 mx-auto">

    <div class="flex flex-col text-left w-full mb-20">

       <p class="lg:w-2/3 mx-auto leading-relaxed text-base">

      Contact Us for Business Enquiries and Send your Feedbacdk.
      <hr />

      </p>


       <?php


if(isset($_POST['submit']))
{
$name = htmlentities($_REQUEST['fname']);
$email = htmlentities($_REQUEST['email']);
$message = htmlentities($_REQUEST['message']);
$date = date("l jS \of F Y h:i:s A") . "<br>";
$toemail = "joinldwap@gmail.com";

if(!filter_var($email, FILTER_VALIDATE_EMAIL) && !is_numeric($_POST['email']))
{
echo "<div class='error' align='center'>Please enter a Valid email address.</div>";
}
else
{


$message = "<b>Website Enquiry</b><table style'border:5px solid green;margin:10px;padding:30px;background:lightblue;'>
<tr><td></td></tr>
<tr><td><b>Name:</b></td><td> ".$name." </td></tr>
<tr><td><b>email:</b></td><td> ".$email." </td></tr>
<tr><td><b>Message:</b></td><td> ".$message." </td></tr>
<tr><td><b>Submission Date:</b></td><td> ".$date." </td></tr>
</table>";

$subject = "Enquiry From Website";
$from = "admin@extrago.in";
$headers  = "From: " . strip_tags($from) . "\r\n";
$headers .= "Reply-To: " . strip_tags($email) . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

mail($toemail,$subject,$message,$headers);

echo "<div align='center' style='border: 3px solid green;padding:10px;' class='OK'>
 <h2><b>Enquiry Sent Successfully</b></h2></div></br>";

echo "<script>alert('Enquiry Sent Successfully');</script>";


}
}

?>


     <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>">
  <div class="row g-3">

    <div class="col-md-6">
      <div class="mb-3">
        <label for="fname" class="form-label">Name</label>
        <input type="text" class="form-control" id="fname" name="fname" placeholder="Name" required>
      </div>
    </div>

    <div class="col-md-6">
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
      </div>
    </div>

    <div class="col-12">
      <div class="mb-3">
        <label for="message" class="form-label">Message</label>
        <textarea class="form-control" id="message" name="message" rows="5" placeholder="Message" required></textarea>
      </div>
    </div>

    <div class="col-12 text-center">
      <input type="submit" name="submit" value="Submit" class="btn btn-primary px-4">
    </div>
  </div>

  <hr class="my-4" />

  <div class="text-center mt-4">
    <a href="mailto:info@extrago.in" class="text-decoration-none text-primary">info@extrago.in</a>
    <p class="mt-2 mb-0">
      Uttarakhand, India
    </p>
  </div>
</form>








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