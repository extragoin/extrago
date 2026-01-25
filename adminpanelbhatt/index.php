<?php
ob_start();
include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session.php';

session_start();

if(isset($_SESSION['admin']))
{
header("location: admin.php?hash=".session_id()."");
exit;
}



?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Login - ExtraGo</title>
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

  <!-- =======================================================
  * Template Name: NiceAdmin - v2.2.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <main>
    <div style="background-color: black;" class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div style="background-color: yellow;" class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="index.html">
                  <img src="assets/img/logo.png" alt="" width="300px" height="100px">
                <span class="d-none d-lg-block"></span>
                </a>
              </div><!-- End Logo -->

              <div class="card mb-3">
              
              
                            

<?php


if(isset($_GET['show']) && $_GET['show'] ==1)
{
echo "<div class='OK' align='center'>Password Changed. Please Login to Continue.</div>";
}
else
{
}
if(isset($_GET['info']) && $_GET['info'] ==1)
{
echo "<div class='OK' align='center'>New Password is sent to your email. Please Check Your email.</div>";
}
else
{
}
?>

                
    
<?php
if(!isset($_POST['email']))
{
$email = "";
}










if(isset($_POST['submit']))
{
$email = trim($_POST['email']);
$password = $_POST['password'];
$captcha = $_POST['captcha'];
if($email == "" || $password == ""  || $captcha == "")
{
echo "<div class='error' align='center'>Please fill in all Fields.</div>";
}
elseif(!preg_match("/\w+([-+.]\w+)*@\w+([-+.]\w+)*\.\w+([-.]\w+)*/", $email))
{
echo "<div class='error' align='center'>Invalid email ! </div>";
}
elseif($captcha != $_SESSION["captcha"])
{
echo "<div class='error' align='center'>Invalid Captcha</div>";
}
else
{
include_once '../modules/db_module.php';

$sql = "SELECT `id` FROM `main_admin` WHERE `email` = '".strtolower($email)."' AND `pwd` = '".sha1(md5($password))."'";
$db->query($sql);

if($db->num_rows() == 1)
{

$results = $db->fetch_array();
$_SESSION['admin'] = $results['id'];
header("location: admin.php?hash=".session_id()."");
$db->close();
}
else
{
echo "<div class='error'>Invalid  Email address and Password</div>";
}
}
}

?>


            
                
                
                
          

                <div class="card-body">

                  <div class="pt-2 pb-2">
                    <h6 class="card-title text-center pb-0 fs-4">Login to Your Account</h6>
                            </div>

                  <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" class="row g-3 needs-validation">

                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Email</label>
                      <div class="input-group has-validation">
                        
                        <input type="text" name="email" class="form-control" id="yourEmail" required>
                        <div class="invalid-feedback">Please enter your email.</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      <input type="password" name="password" class="form-control" id="yourPassword" required>
                      <div class="invalid-feedback">Please enter your password!</div>
                    </div>

                    <div class="col-12">
                    
                      <label for="yourPassword" class="form-label">Captcha : <img src="captcha.php" /></label>
                      <input type="text" name="captcha" class="form-control" id="captcha" required>
                      <div class="invalid-feedback">Please enter Given Captcha</div>
                    </div>

                    <div class="col-12">
                      <input type="submit" name="submit" class="btn btn-primary w-100" value="Login" />
                    </div>
                   
                  </form>

                </div>
              </div>

              <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
              </div>

            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.min.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>