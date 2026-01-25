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
    $next = "cpanel.php?uhash=".session_id()."";
}



if(isset($_SESSION['uid']))
{
header("location: ".$next."");
exit;
}
else
{

}




function getBrowser()
{
    $u_agent = $_SERVER['HTTP_USER_AGENT'];
    $bname = 'Unknown';
    $platform = 'Unknown';
    $version= "";

    //First get the platform?
    if (preg_match('/linux/i', $u_agent)) {
        $platform = 'linux';
    }
    elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
        $platform = 'mac';
    }
    elseif (preg_match('/windows|win32/i', $u_agent)) {
        $platform = 'windows';
    }

    // Next get the name of the useragent yes seperately and for good reason
    if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent))
    {
        $bname = 'Internet Explorer';
        $ub = "MSIE";
    }
    elseif(preg_match('/Firefox/i',$u_agent))
    {
        $bname = 'Mozilla Firefox';
        $ub = "Firefox";
    }
    elseif(preg_match('/Chrome/i',$u_agent))
    {
        $bname = 'Google Chrome';
        $ub = "Chrome";
    }
    elseif(preg_match('/Safari/i',$u_agent))
    {
        $bname = 'Apple Safari';
        $ub = "Safari";
    }
    elseif(preg_match('/Opera/i',$u_agent))
    {
        $bname = 'Opera';
        $ub = "Opera";
    }
    elseif(preg_match('/Netscape/i',$u_agent))
    {
        $bname = 'Netscape';
        $ub = "Netscape";
    }

    // finally get the correct version number
    $known = array('Version', $ub, 'other');
    $pattern = '#(?<browser>' . join('|', $known) .
    ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
    if (!preg_match_all($pattern, $u_agent, $matches)) {
        // we have no matching number just continue
    }

    // see how many we have
    $i = count($matches['browser']);
    if ($i != 1) {
        //we will have two since we are not using 'other' argument yet
        //see if version is before or after the name
        if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
            $version= $matches['version'][0];
        }
        else {
            $version= $matches['version'][1];
        }
    }
    else {
        $version= $matches['version'][0];
    }

    // check if we have a number
    if ($version==null || $version=="") {$version="?";}

    return array(
        'userAgent' => $u_agent,
        'name'      => $bname,
        'version'   => $version,
        'platform'  => $platform,
        'pattern'    => $pattern
    );
}

// now try it
$ua=getBrowser();
$yourbrowser= " " . $ua['name'] . " on " .$ua['platform']."";

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Login to manage your website - <?=$var['app_name']; ?> </title>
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

    <style>
  

    .login-card {
      max-width: 420px;
      width: 100%;
      border-radius: 12px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    }
  </style>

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
              <h1>Login</h1>
              <p class="mb-0">Login to manage your website.</p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Login</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->



    <?php
if(isset($_GET['info']) && is_numeric($_GET['info']) && $_GET['info']==5)
{
?>

 <br />
 <div align='center' style='border: 1px solid green;padding:10px;' class="OK">
 Password changed successfully. Kindly login with the new password.
 Still having problem kindly contact us from top menu.</div>
 <br />

<?php
}

if(isset($_POST['submit']))
{

$email = strip_tags(htmlentities(trim(stripslashes($_POST['email']))));
$password = strip_tags(htmlentities(trim(stripslashes($_POST['password']))));
$captcha = $_POST['captcha'];


if($email == "" || $password == "")
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Enter Email and password.</div>";
}
else
{
if($captcha != $_SESSION["captcha"])
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Captcha.</div>";
}
else
{
if(!filter_var($email, FILTER_VALIDATE_EMAIL))
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;'  class='error' align='center'>Invalid Email.</div>";
}
else
{
$sql = "SELECT * FROM `web_admin` WHERE `email` = '".$email."'";
$data = mysqli_fetch_array(mysqli_query($con,$sql));
$auth = password_verify($password, $data['password']);

if($auth == true)
{

$_SESSION['uid'] = $data['id'];
$_SESSION['timestamp'] = time();

$user_agent = explode(" ", $_SERVER['HTTP_USER_AGENT']);

$ip = $_SERVER['REMOTE_ADDR'];
$tsp = time();




$sql = "INSERT INTO security(admin_id,site_id,ip,log_time,out_time,browser,location,is_active,is_current)
VALUES('".$data['id']."','','".$ip."','".$tsp."','','".$yourbrowser."','','','yes')";
$db->query($sql);
header("location: ".$next."");
$db->close();
ob_end_flush();
}
else
{
echo "<div align='center' style='border: 3px solid red;margin:10px;padding:10px;'  class='error'>Invalid Login Details.</div>";
}
}
}
}

}
?>


    <section id="contact" class="contact section">











  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-5">

        <div class="card login-card p-4">
          <h3 class="text-center mb-4 fw-bold">User Login</h3>

          <form action="login.php" method="post">

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <!-- Captcha -->
            <div class="mb-3">
              <label class="form-label">Captcha</label>
              <div class="mb-2">
                <img src="captcha.php" alt="Captcha Image" class="img-fluid border rounded">
              </div>
              <input type="text" name="captcha" class="form-control" placeholder="Enter captcha text" required>
            </div>

            <!-- Button -->
            <div class="d-grid mb-3">
              <button name="submit" type="submit" class="btn btn-primary btn-lg">
                Login
              </button>
            </div>

          </form>

          <!-- Links -->
          <div class="text-center">
            <p class="mb-1">
              New User?
              <a href="signup.php" class="text-decoration-none fw-semibold">Register Now</a>
            </p>
            <p class="mb-0">
              <a href="lost.php" class="text-decoration-none">Forgot Password?</a>
            </p>
          </div>

        </div>

      </div>
    </div>
  </div>







    </section>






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