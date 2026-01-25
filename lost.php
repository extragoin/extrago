<?php
ob_start();
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';


session_start();

if(isset($_REQUEST['next']))
{
    $next = mysqli_real_escape_string($con,trim(addslashes($_REQUEST['next'])));
}
else
{
    $next = "cpanel.php";
}



if(isset($_SESSION['uid']))
{
header("location: ".$next."");
exit;
}


?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Recover Your Password - <?=$var['app_name']; ?></title>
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
              <h1>Lost Password</h1>
              <p class="mb-0">Recover Your Password</p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Recover Your Password</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->



        <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">

        <div style="padding-top:15px; background: white;border: 0px solid green;color: black;a color:blue;" class="container px-5 py-24 mx-auto">

    <div class="flex flex-col text-left w-full mb-20">





<?php
if (!isset($email)) {
    $email = '';
}

if (isset($_POST['submit'])) {
    // Database connection assumed in $con
    $email = strtolower(htmlentities(trim(stripslashes($_POST['email']))));

    // Validate email
    if (empty($email)) {
        echo "<div class='error'>Please enter your Email</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='error' align='center'>Invalid email!</div>";
    } else {
        // Escape email for SQL query
        $safe_email = mysqli_real_escape_string($con, $email);
        $sql = "SELECT * FROM `web_admin` WHERE `email` = '$safe_email'";
        $result = mysqli_query($con, $sql);

        if (!$result) {
            echo "<div class='error'>Database error: " . mysqli_error($con) . "</div>";
        } elseif (mysqli_num_rows($result) <= 0) {
            echo "<div class='error' align='center'>Email address is not registered! Please create a new account.</div>";
        } else {
            $data = mysqli_fetch_assoc($result);
            $pin = $data['spin'];

            $encoded_email = base64_encode($email);
            $encoded_pin = base64_encode($pin);
            $encoded_time = base64_encode(time());

            $link = "<a href='https://extrago.in/change_password1.php?id=$encoded_email&pin=$encoded_pin&t=$encoded_time'>Click here to Change Your Password</a>";
            $link1 = "https://extrago.in/change_password1.php?id=$encoded_email&pin=$encoded_pin&t=$encoded_time";

            $message = "
                <div align='center'><b>{$var['app_name']} Password Change Request</b></div><br/>
                <table style='border:5px solid green;margin:10px;padding:30px;background:lightblue;'>
                    <tr><td><b>Password reset link:</b></td><td>$link</td></tr>
                    <tr><td><b>You can also open this link in browser:</b></td><td>$link1</td></tr>
                    <tr><td colspan='2'>This link is valid for the next 10 minutes.</td></tr>
                    <tr><td><b>Email:</b></td><td>$email</td></tr>
                </table>
                <br/><b>Regards,<br>{$var['app_name']} Admin</b>
            ";

            $from = "admin@extrago.in";
            $reply = "joinldwap@gmail.com";
            $headers  = "From: " . filter_var($from, FILTER_SANITIZE_EMAIL) . "\r\n";
            $headers .= "Reply-To: " . filter_var($reply, FILTER_SANITIZE_EMAIL) . "\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

            $subject = "Password Change Request";

            if (mail($email, $subject, $message, $headers)) {
                echo "<h3><div style='padding:10px;background:lightgreen;' class='success'>Password reset link has been sent to your email. Please check your inbox and spam folder.</div></h3>";
                ob_end_flush();
            } else {
                echo "<div class='error' align='center'>There was a problem sending the email. Please try again later.</div>";
            }
        }
    }
}
?>

<form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <div class="row g-3 align-items-end">

          <div class="col-md-9">
            <label for="email" class="form-label">Enter Your Email to get a reset link:</label>
            <input required placeholder="Enter Your Email" type="email" id="email" name="email" class="form-control">
          </div>

          <div class="col-md-3">
            <input type="submit" name="submit" value="Get Reset Link" class="btn btn-primary w-100">
          </div>

        </div>

      </div>
    </div>
  </div>
</form>

<br><hr>

<div class="container mt-3 text-center">
  <h5>
    Registered User -
    <b><a class="text-primary text-decoration-none" href="login.php">Login Now</a></b>
  </h5>
  <br>
  <h5>
    New User -
    <b><a class="text-primary text-decoration-none" href="signup.php">Join Now</a></b>
  </h5>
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