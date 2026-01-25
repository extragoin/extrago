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



if(isset($_REQUEST['plan']) && is_numeric($_REQUEST['pid']))
{
    $plan = strip_tags(htmlentities(trim(stripslashes($_REQUEST['pid']))));
}
else
{
    $plan = '1';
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
$yourbrowser= " " . $ua['name'] . " " . $ua['version'] . " on " .$ua['platform']."";


?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Register Now to create your website - <?=$var['app_name']; ?> </title>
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
    .register-card {
      max-width: 520px;
      width: 100%;
      border-radius: 14px;
      box-shadow: 0 20px 45px rgba(0,0,0,0.35);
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
              <h1>Signup</h1>
              <p class="mb-0">Sign Up - <?=$var['app_name']; ?></p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Sign Up - <?=$var['app_name']; ?></li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->



        <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">



      <?php

if(isset($_POST['submit']))
{
$country = "91";

$mobile = strip_tags(htmlentities(trim(stripslashes($_POST['mobile']))));
$email = strip_tags(htmlentities(trim(stripslashes($_POST['email']))));
$fname = strip_tags(htmlentities(trim(stripslashes($_POST['fname']))));
$password_1 = strip_tags(htmlentities(trim(stripslashes($_POST['password']))));
$password_2 = strip_tags(htmlentities(trim(stripslashes($_POST['password1']))));
$captcha = $_POST['captcha'];

if($mobile == "" || $password_1 == "" || $password_2 == "" || $fname == "" || $country == "" || $email == "")
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>Please Fill in all Fields.</div>";
}
else
{
if(!filter_var($email, FILTER_VALIDATE_EMAIL))
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>Please enter a Valid email address.</div>";
}
else
{
if(strlen($fname) <3 || strlen($mobile) <10  || strlen($country) <2 || strlen($password_1) <5 || strlen($password_2) <5)
{
if(strlen($fname) <3)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Full Name Must Have at least 3 Characters.</div>";
}
if(strlen($mobile) <10)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Please Enter 10 digit mobile number.</div>";
}


if(strlen($country) <2)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Invalid Country.</div>";
}


if(strlen($password_1) <5)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Password must have more then 5 charcters.</div>";
}
if(strlen($password_2) <5)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Confirm password must have more  then 5 characters.</div>";
}
}
else
{
if($password_1 != $password_2)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Both password must be same.</div>";
}
else
{
if(preg_match("/\\s/", $password_1))
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Spaces in Password are not allowed.</div>";
}
else
{
if(strlen($fname) >35 || strlen($mobile) >10 || strlen($password_1)>25 || strlen($email)>70)
{
if(strlen($fname) >35)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>Full Name is too large.</div>";
}
if(strlen($email) >70)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>Email is too large.</div>";
}
if(strlen($mobile) >10)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>Please Enter 10 digit mobile number.</div>";
}
if(strlen($password_1) >25)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>Password is too long. Max 25 Characters Allowed.</div>";
}
}
else
{
if(!is_numeric($mobile))
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>Please enter a Valid Mobile Number.</div>";
}
else
{
if($captcha != $_SESSION["captcha1"])
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Captcha.</div>";
}
else
{
$password = $password_1;
$pin = mt_rand(100000,999999);


$user_agent = explode(" ", $_SERVER['HTTP_USER_AGENT']);
$browser = $user_agent['0'];
$ip = $_SERVER['REMOTE_ADDR'];
$tsp = time();


$sql = "SELECT `mobile` FROM `web_admin` WHERE `mobile` = '".$mobile."'";

$db->query($sql);

$mobile_taken = $db->num_rows();

if($mobile_taken >0)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>This Mobile ".$mobile." is already registerd. Please <a class='text-blue-600 visited:text-purple-600 hover:text-red-600' href='login.php'>Login</a> to Continue.</div>";
}
else
{


$sql = "SELECT `id` FROM `user_plan` WHERE `id` = '".$plan."' AND `plan_for` = 'user'";

$db->query($sql);

$p_taken = $db->num_rows();

if($p_taken !=1)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Plan Selected.
</div>";
}
else
{




$sql = "SELECT `email` FROM `web_admin` WHERE `email` = '".$email."'";

$db->query($sql);

$email_taken = $db->num_rows();

if($email_taken >0)
{
echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>This Email ".$email." is already registerd. Please <a class='text-blue-600 visited:text-purple-600 hover:text-red-600' href='login.php'>Login</a> to Continue.</div>";
}
else
{

$hash = password_hash($password,PASSWORD_DEFAULT);

$tsp = time();

if($plan==1)
{
$tsp1 = time();
$month1 = strtotime('+1 month', $tsp);
$year1 = strtotime('+1 years', $tsp);
}else
{
$tsp1 = "";
$month1 = "";
$year1 = "";
}
$sql = "INSERT INTO web_admin(plan_id,trail_date,buy_date,expiry_date,admin_name,user_name,country_code,mobile,email,password,spin,role,s_question,answer,
ref_id,current_ip,reg_time,mobile_verified,is_active,is_verified,is_disabled)
 VALUES('".$plan."','".$tsp1."','','".$month1."','".$fname."','','".$country."','".$mobile."','".$email."','".$hash."',
 '".$pin."','admin','','','','".$ip."','".$tsp."','no','yes','no','no')";




if(mysqli_query($con,$sql))
{

$message = "<div align='center'><b> ".$var['app_name']." Account Created Successfully</b></div><br/>
<table style'border:5px solid green;margin:10px;padding:30px;background:lightblue;'>
<tr><td></td></tr>
<tr><td><b>Login Email is:</b></td><td> ".$email." </td></tr>
<tr><td><b>Password is : </b></td><td> ".$password_1." </td></tr>
</table>
<br/><b>Regards ".$var['app_name']." Admin</b>";


$subject = "Account Details From ".$var['app_name']."";

$from = "admin@extrago.in";
$reply = "joinldwap@gmail.com";
$headers  = "From: " . strip_tags($from) . "\r\n";
$headers .= "Reply-To: " . strip_tags($reply) . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

mail($email,$subject,$message,$headers);



session_start();
//mysql_insert_id() can be used too here
$nsql = "SELECT * FROM `web_admin` WHERE `email` = '".$email."'";
$ndata = mysqli_fetch_array(mysqli_query($con,$nsql));
$_SESSION['uid'] = $ndata['id'];
$_SESSION['timestamp'] = time();



$sql = "INSERT INTO security(admin_id,site_id,ip,log_time,out_time,browser,location,is_active,is_current)
VALUES('".$ndata['id']."','','".$ip."','".$tsp."','','".$browser."','','','yes')";
$db->query($sql);



//to admin
$message = "<div align='center'><b> ".$var['app_name']." New Account Created</b></div><br/>
<table style'border:5px solid green;margin:10px;padding:30px;background:lightblue;'>
<tr><td></td></tr>
<tr><td><b>Login Email is:</b></td><td> ".$email." </td></tr>
<tr><td><b>Mobile : </b></td><td> ".$mobile." </td></tr>
<tr><td><b>Name : </b></td><td> ".$fname." </td></tr>
</table>
<br/><b>Regards ".$var['app_name']." Admin</b>";


$subject = "Account Details From ".$var['app_name']."";

$from = "admin@extrago.in";
$reply = "joinldwap@gmail.com";
$headers  = "From: " . strip_tags($from) . "\r\n";
$headers .= "Reply-To: " . strip_tags($reply) . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$email1 = "joinldwap@gmail.com";

mail($email1,$subject,$message,$headers);






header("location: ".$next."");
$db->close();
ob_end_flush();
exit;
}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>Problem on sign up. Try again Later.</div>";
}
}
}
}
}
}
}
}
}
}
}
}
}
?>



<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-7">

      <div class="card register-card p-4">
        <h3 class="text-center fw-bold mb-4">Create Account</h3>

        <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>">

          <!-- Plan -->
          <div class="mb-3">
            <label class="form-label">Select a Plan</label>
            <select name="pid" class="form-select">
              <option value="1" <?= (($_REQUEST['pid'] ?? '')==1)?'selected':''; ?>>
                Basic / Trial (₹ Free first month)
              </option>
              <option value="2" <?= (($_REQUEST['pid'] ?? '')==2)?'selected':''; ?>>
                Business / Advance (₹399 / Month)
              </option>
              <option value="3" <?= (($_REQUEST['pid'] ?? '')==3)?'selected':''; ?>>
                Developer / Pro (₹999 / Month)
              </option>
            </select>
            <input type="hidden" name="plan" value="QmFzaWMgUGxhbiBmb3Igb25lIHdlYnNpdGUu">
          </div>

          <!-- Name -->
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" maxlength="35" name="fname"
                   value="<?= htmlspecialchars($_REQUEST['fname'] ?? '') ?>"
                   class="form-control" placeholder="Enter your name" required>
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" maxlength="60" name="email"
                   value="<?= htmlspecialchars($_REQUEST['email'] ?? '') ?>"
                   class="form-control" placeholder="Enter your email" required>
          </div>

          <!-- Mobile -->
          <div class="mb-3">
            <label class="form-label">Mobile Number</label>
            <input type="tel" maxlength="10" pattern="[0-9]{10}" name="mobile"
                   value="<?= htmlspecialchars($_REQUEST['mobile'] ?? '') ?>"
                   class="form-control" placeholder="10 digit mobile number" required>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label class="form-label">Create Password</label>
            <input type="password" maxlength="35" name="password"
                   class="form-control" placeholder="Create password" required>
          </div>

          <!-- Confirm Password -->
          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" maxlength="35" name="password1"
                   class="form-control" placeholder="Confirm password" required>
          </div>

          <!-- Captcha -->
          <div class="mb-3">
            <label class="form-label">Captcha</label>
            <div class="mb-2">
              <img src="captcha1.php" class="img-fluid border rounded" alt="Captcha">
            </div>
            <input type="text" maxlength="10" name="captcha"
                   class="form-control" placeholder="Enter text from image" required>
          </div>

          <!-- Submit -->
          <div class="d-grid mb-3">
            <button type="submit" name="submit" class="btn btn-primary btn-lg">
              Register
            </button>
          </div>

        </form>

        <p class="small text-muted text-center mb-3">
          By clicking Register, you agree to the
          <a href="terms.php">Terms</a> and
          <a href="privacy.php">Privacy Policy</a>
        </p>

        <hr>

        <div class="text-center">
          <p class="mb-1">
            Already Registered?
            <a href="login.php" class="fw-semibold text-decoration-none">Login Now</a>
          </p>
          <p class="mb-0">
            <a href="lost.php" class="text-decoration-none">Forgot Password?</a>
          </p>
        </div>

      </div>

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