<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';
include_once 'modules/time_ago.php';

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



if(!isset($page))
{
    $page = 1;
}

if(!isset($last))
{
    $last = 1;
}



$usql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$udata = mysqli_fetch_array(mysqli_query($con,$usql));
$db->query($usql);
if($db->num_rows() != 1)
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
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

  <title>Dynamic ExtraGo Tags</title>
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
      <h1>Dynamic ExtraGo Tags</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item active">Dynamic ExtraGo Tags</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <!-- Button trigger modal -->
      
         
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                
      
  <section class="section">
     
<div align="center" class="col-lg-12">
<div class="row">

<!-- Sales Card -->
            <div class="col-xxl-12 col-md-12">
              <div style="margin: 0px; padding: 30px; border: 2px solid black; background: lightyellow;color: green;font-weight: bold;" class="card info-card sales-card">

               
<h5><b><span style="color: black;">Info: You can use these tags in your Website, just write tag name in html.</b></h5>


</div></div>
</div>


<div class="table-responsive">
<table class="table table-bordered table-striped table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th style="width:30%">HTML TAG</th>
            <th style="width:70%">Use of Tag (What it Outputs)</th>
        </tr>
    </thead>
    <tbody>

        <!-- SITE & DOMAIN -->
        <tr><td><code>::sdomain::</code></td><td>Website subdomain name</td></tr>
        <tr><td><code>::domain::</code></td><td>Main domain name</td></tr>
        <tr><td><code>::site_domain::</code></td><td>Full domain (subdomain + domain)</td></tr>
        <tr><td><code>::base_url::</code></td><td>Base website URL</td></tr>
        <tr><td><code>::full_url::</code></td><td>Complete current page URL</td></tr>
        <tr><td><code>::current_url::</code></td><td>Current page URI</td></tr>
        <tr><td><code>::protocol::</code></td><td>HTTP or HTTPS</td></tr>
        <tr><td><code>::host::</code></td><td>Website host name</td></tr>

        <!-- DATE & TIME -->
        <tr class="table-secondary"><td colspan="2"><strong>Date & Time</strong></td></tr>
        <tr><td><code>::year::</code></td><td>Current year (YYYY)</td></tr>
        <tr><td><code>::month::</code></td><td>Current month (MM)</td></tr>
        <tr><td><code>::day::</code></td><td>Current day (DD)</td></tr>
        <tr><td><code>::date::</code></td><td>Current date (DD-MM-YYYY)</td></tr>
        <tr><td><code>::time::</code></td><td>Current time (HH:MM:SS)</td></tr>
        <tr><td><code>::datetime::</code></td><td>Full date & time</td></tr>
        <tr><td><code>::timestamp::</code></td><td>Unix timestamp</td></tr>
        <tr><td><code>::ctime::</code></td><td>Formatted time (AM/PM)</td></tr>
        <tr><td><code>::week::</code></td><td>Current week number</td></tr>
        <tr><td><code>::timezone::</code></td><td>Active timezone</td></tr>

        <!-- PAGE -->
        <tr class="table-secondary"><td colspan="2"><strong>Page Information</strong></td></tr>
        <tr><td><code>::page_id::</code></td><td>Current page ID</td></tr>
        <tr><td><code>::page_title::</code></td><td>Page title</td></tr>
        <tr><td><code>::page_slug::</code></td><td>SEO friendly page slug</td></tr>
        <tr><td><code>::page_type::</code></td><td>Page type (home, blog, etc.)</td></tr>
        <tr><td><code>::page_url::</code></td><td>Page URL</td></tr>
        <tr><td><code>::pmid::</code></td><td>Parent page ID</td></tr>
        <tr><td><code>::imid::</code></td><td>Internal module ID</td></tr>
        <tr><td><code>::page_status::</code></td><td>Published / Draft status</td></tr>
        <tr><td><code>::page_created::</code></td><td>Page creation date</td></tr>
        <tr><td><code>::page_updated::</code></td><td>Last updated date</td></tr>

        <!-- BRANDING -->
        <tr class="table-secondary"><td colspan="2"><strong>Branding</strong></td></tr>
        <tr><td><code>::sitename::</code></td><td>Website name</td></tr>
        <tr><td><code>::sitename_upper::</code></td><td>Website name in uppercase</td></tr>
        <tr><td><code>::sitename_lower::</code></td><td>Website name in lowercase</td></tr>
        <tr><td><code>::tagline::</code></td><td>Website tagline</td></tr>
        <tr><td><code>::logo::</code></td><td>Website logo URL</td></tr>
        <tr><td><code>::favicon::</code></td><td>Website favicon</td></tr>
        <tr><td><code>::copyright::</code></td><td>Copyright text with year</td></tr>
        <tr><td><code>::author::</code></td><td>Website author name</td></tr>

        <!-- USER -->
        <tr class="table-secondary"><td colspan="2"><strong>User & Session</strong></td></tr>
        <tr><td><code>::user_id::</code></td><td>Logged-in user ID</td></tr>
        <tr><td><code>::username::</code></td><td>Logged-in username</td></tr>
        <tr><td><code>::user_email::</code></td><td>User email address</td></tr>
        <tr><td><code>::user_role::</code></td><td>User role (admin, editor)</td></tr>
        <tr><td><code>::is_logged_in::</code></td><td>Returns yes/no</td></tr>
        <tr><td><code>::session_id::</code></td><td>Current session ID</td></tr>

        <!-- SECURITY -->
        <tr class="table-secondary"><td colspan="2"><strong>Security & Random</strong></td></tr>
        <tr><td><code>::csrf_token::</code></td><td>CSRF protection token</td></tr>
        <tr><td><code>::uhash::</code></td><td>Session security hash</td></tr>
        <tr><td><code>::nonce::</code></td><td>Unique random token</td></tr>
        <tr><td><code>::random_6::</code></td><td>6-digit random number</td></tr>
        <tr><td><code>::random_10::</code></td><td>10-character random string</td></tr>

        <!-- CMS -->
        <tr class="table-secondary"><td colspan="2"><strong>CMS / Content</strong></td></tr>
        <tr><td><code>::post_count::</code></td><td>Total number of posts</td></tr>
        <tr><td><code>::page_count::</code></td><td>Total number of pages</td></tr>
        <tr><td><code>::comment_count::</code></td><td>Total comments count</td></tr>
        <tr><td><code>::today_visits::</code></td><td>Today’s visitor count</td></tr>
        <tr><td><code>::total_visits::</code></td><td>Total site visits</td></tr>
        <tr><td><code>::category::</code></td><td>Current category name</td></tr>
        <tr><td><code>::tags::</code></td><td>Post tags</td></tr>
        <tr><td><code>::search_query::</code></td><td>User search keyword</td></tr>

    </tbody>
</table>
</div>




<br />
</div>
<hr />

    </section>

  </main><!-- End #main -->
   
  <!-- ======= Footer ======= -->
<?php include("footer.php");?>    
</body>

</html>