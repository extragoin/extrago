<?php
ob_start();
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



if(isset($_REQUEST['sid']) && is_numeric($_REQUEST['sid']))
{
    $sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));
}
else
{
header("location: logout.php");
exit;
}


if(isset($_REQUEST['tid']) && is_numeric($_REQUEST['tid']))
{
    $tid =  htmlentities(trim(addslashes($_REQUEST['tid'])));
     
}
else
{
header("location: logout.php");
exit;
}

$subdomain_sql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";
$subdomain_data = mysqli_fetch_array(mysqli_query($con,$subdomain_sql));
$db->query($subdomain_sql);
if($db->num_rows() != 1)
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
}

$msg = isset($msg) ? $msg : '';


$zsql = "SELECT id FROM pages WHERE admin_id = '".$uid."' AND site_id = '".$sid."' LIMIT 1";
$zres = mysqli_query($con, $zsql);

if ($zres && mysqli_num_rows($zres) > 0) {
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error'>
            Website Pages already exist for this website. Delete them before applying new themes. All old pages data will be deleted.
          </div>";

}
else
{








$sql = "SELECT * FROM `themes` WHERE `theme_id` = '".$tid."' order by `id` ASC";
$result = mysqli_query($con,$sql);




$tc_sql = "SELECT `theme_name` FROM `theme_cat` WHERE `id` = '".$tid."' order by `id` ASC";
$db->query($tc_sql);
if($db->num_rows() != 1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Theme Not Found.</div>";
exit();
}
else
{
if($subdomain_data['theme_id'] == $tid)
{
    $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
This theme is already installed.</div>";
}
else
{
if(isset($subdomain_data['theme_id']) && $subdomain_data['theme_id'] != $tid && $subdomain_data['theme_id'] != '0')
{
    $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
A theme is already installed in this domain, Kindly delete your theme from site panel and then install a new one.</div>";
}
else
{      
if($_GET['uhash'] != session_id())
{
    $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request</div>";
}
else
{

while($data = mysqli_fetch_array($result))
{

if($data['data_page'] == "header" || $data['data_page'] == "footer")
{
    $ahead = "no";
}
else
{
    $ahead = "yes";
}


$chead = "&lt;meta charset=&quot;utf-8&quot;&gt;
&lt;meta http-equiv=&quot;X-UA-Compatible&quot; content=&quot;IE=edge&quot;&gt;
&lt;meta name=&quot;viewport&quot; content=&quot;width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0&quot;&gt;
&lt;meta name=&quot;robots&quot; content=&quot;max-snippet:320,max-image-preview:standard,max-video-preview:-1&quot; /&gt;
&lt;meta name=&quot;description&quot; content=&quot;&quot; /&gt;
&lt;meta property=&quot;og:image&quot; content=&quot;/assets/img/favicon.png&quot; /&gt;

&lt;meta property=&quot;og:locale&quot; content=&quot;en_GB&quot; /&gt;
&lt;meta property=&quot;og:type&quot; content=&quot;website&quot; /&gt;
&lt;meta property=&quot;og:title&quot; content=&quot;&quot; /&gt;
&lt;meta property=&quot;og:description&quot; content=&quot;&quot; /&gt;
&lt;meta property=&quot;og:url&quot; content=&quot;&quot; /&gt;
&lt;meta property=&quot;og:site_name&quot; content=&quot;&quot; /&gt;
&lt;meta property=&quot;fb:app_id&quot; content=&quot;&quot; /&gt;
&lt;link rel=&quot;canonical&quot; href=&quot;&quot; /&gt;
  &lt;link href=&quot;/assets/img/favicon.png&quot; rel=&quot;icon&quot;&gt;
  &lt;link href=&quot;/assets/img/apple-touch-icon.png&quot; rel=&quot;apple-touch-icon&quot;&gt;";




$sql = "INSERT INTO pages(admin_id,site_id,page_title,page_type,html,visible_url,page_custom_id,allow_header,allow_footer,
locked,is_published,is_deleted,custom_head_code) VALUES
('".$uid."','".$sid."','".$data['page_title']."','".$data['data_page']."','','".$data['data_page']."','".$data['page_custom_id']."',
'".$ahead."','".$ahead."','yes','yes','no','".$chead."')";
$db->query($sql);


$zsql = "SELECT `id` FROM `pages` WHERE `admin_id` = '".$uid."' AND `site_id` = '".$sid."'  AND  `page_type` = '".$data['data_page']."'";
$zdata = mysqli_fetch_array(mysqli_query($con,$zsql));
$pid = $zdata['id'];


$sql = "INSERT INTO site_data(admin_id,site_id,page_id,css_name,serial,data_title,data_code,data_type,time_added,visible_for,join_back,is_deleted)
 VALUES('".$uid."','".$sid."','".$pid."','','".$data['serial']."','code','".$data['data_code']."','code','".time()."','all','','no')";
$db->query($sql);
}



$sql = "SELECT * FROM `vstore_data` WHERE `theme_id` = '".$tid."' order by `id` ASC";
$result = mysqli_query($con,$sql);
while($data = mysqli_fetch_array($result))
{
$sql = "INSERT INTO `vstore` (`id`, `admin_id`, `site_id`, `var_title`, `var_name`, `var_value`, `php_code`, `var_type`, `time_added`, `is_locked`, `is_deleted`) VALUES 
 (NULL, '".$uid."', '".$sid."', '".$data['var_title']."', '".$data['var_name']."', '".$data['var_value']."', '', '".$data['var_type']."', '".time()."', 'yes', 'no')";
$db->query($sql);
}






$sql = "UPDATE `sdomain` SET `theme_id`='".$tid."' WHERE `id`='".$sid."' AND `admin_id`='".$uid."'";
$db->query($sql);


$msg = "<div style='border: 3px solid green;margin:10px;padding:10px;' class='OK' align='center'>
Theme Installation Successfull.</div>";

header("Location: edit_pages.php?msg=1&sid=$sid&uhash=" . session_id());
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

  <title>Apply a Theme - <?=$var['app_name']; ?></title>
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
  <!-- =======================================================
  * Template Name: NiceAdmin - v2.2.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->


  
  
  
  <main id="main" class="main">


    <div class="pagetitle">
      <h1>Apply a Theme</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item active">Apply a Theme</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->    





         
  <section class="section">
      
   
    <?=$msg;?>
 
<?php
 
/*
echo '<div style="border: 3px solid green;margin:10px;padding:10px;" class="OK" align="center"><b>
      <a style="alignment-adjust: central;" class="text-blue-600 visited:text-purple-600 hover:text-red-600" 
      href="edit_data.php?sid='.$sid.'&uhash='.session_id().'"> Update all Default Data Now</a></b></div>';

*/

echo '<div align="center">OR<br/></div>';
      
echo '<div style="border: 3px solid green;margin:10px;padding:10px;" class="OK" align="center"><b>
      <a style="alignment-adjust: central;" class="text-blue-600 visited:text-purple-600 hover:text-red-600" 
      href="sites.php?sid='.$sid.'&uhash='.session_id().'"> Go to Website Panel</a></b></div>';
      
//echo '<div align="center">OR<br/></div>'; 

/*  
echo '<div style="border: 3px solid green;margin:10px;padding:10px;" class="OK" align="center"><b>
      <a style="alignment-adjust: central;" class="text-blue-600 visited:text-purple-600 hover:text-red-600" 
      href="editor/editor.php?sid='.$sid.'&uhash='.session_id().'"> Open Design Editor </a></b></div>';
   */
 
?>    


               
      
                   
      </section>                
      

    <section style="background-color: #d4f2fc;" class="section">
 
 
 
 
 
 
    </section>






  </main><!-- End #main -->


  <!-- ======= Footer ======= -->
<?php include("footer.php");?>



</body>

</html>