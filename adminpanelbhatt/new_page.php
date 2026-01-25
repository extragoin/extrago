<?php
include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session.php';
include_once '../modules/db_module.php';
include_once '../modules/time_ago.php';
session_start();

if(!isset($_SESSION['admin']) || $_GET['hash'] != session_id())
{
header("location: index.php");
exit;
}



if(isset($_REQUEST['tid']) && is_numeric($_REQUEST['tid']))
{
    $tid =  htmlentities(trim(addslashes($_REQUEST['tid'])));
}
else
{
header("location: index.php");
exit;
}



$msg = isset($msg) ? $msg : '';

$code = isset($code) ? $code : '';
$tpage = isset($tpage) ? $tpage : '';
$title = isset($title) ? $title : '';
$cid = isset($cid) ? $cid : '';
$tag = isset($tag) ? $tag : '';
$serial = isset($serial) ? $serial : '';

if(isset($_POST['submit']))
{
$tid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tid'])))));
$code = $con -> real_escape_string(htmlspecialchars($_POST['code']));
$tpage = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tpage'])))));
$title = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['title'])))));
$cid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['cid'])))));
$tag = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tag'])))));
$serial = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['serial'])))));

if($tpage == "" || $title == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter in all fields.</div>";
}
else
{

$tsql = "INSERT INTO themes(theme_id,data_code,data_page,page_title,page_custom_id,tag,serial,is_visible,is_deleted)
 VALUES('".$tid."','".$code."','".$tpage."','".$title."','".$cid."','".$tag."','".$serial."','yes','no')";


if(mysqli_query($con,$tsql))
{
  $last_id = mysqli_insert_id($con);
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Theme Page Added</div>";
header("location: edit_theme_page_data.php?hash=".session_id()."&added=0&tid=".$tid."");
$db->close();
ob_end_flush();
exit;


}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Page Creation</div>";}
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

  <title>Create New Page for Theme</title>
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
      <h1>Create New Page for This Theme</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin.php?hash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item"><a href="themes.php?hash=<?=session_id();?>">Themes</a></li>
          <li class="breadcrumb-item active">Create New Page</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->    





         
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                











    <section class="section">







      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Add New Page</h5>

              <!-- General Form Elements -->
              <form method="post" name="title" action="<?=$_SERVER['PHP_SELF'];?>?hash=<?=session_id();?>">



                <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Page Title:</label>
                  <div class="col-sm-8">
                    <input class="form-control" type="text" name="title" value="<?=$title;?>"/> 
                  </div>
                </div>
                

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Page(example: header,footer,index,about,vision etc...):</label>
                  <div class="col-sm-8">
                    <input class="form-control" type="text" name="tpage" value="<?=$tpage;?>"/> 
                  </div>
                </div>
                
                
                <div class="row mb-3">
                  <label for="inputPassword" class="col-sm-4 col-form-label">Page HTML Code:</label>
                  <div class="col-sm-8">
                    <textarea name="code" class="form-control" style="height: 100px"><?=$code;?></textarea>
                  </div>
                </div>
                
                
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Page Custom ID(As: -1,-2,0,1,2,3...):</label>
                  <div class="col-sm-8">
                    <input class="form-control" type="number" name="cid" value="<?=$cid;?>"/> 
                  </div>
                </div>
                
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Tag for This Page(As: homepage of school etc...):</label>
                  <div class="col-sm-8">
                    <input class="form-control" type="text" name="tag" value="<?=$tag;?>"/> 
                  </div>
                </div>
                
                
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Page Data Serial(As: 1,2,3...):</label>
                  <div class="col-sm-8">
                    <input class="form-control" type="number" name="serial" value="<?=$serial;?>"/> 
                    <input type="hidden" name="tid" value="<?=$tid;?>" />
                  </div>
                </div>
                
                   
                 
                <div class="row mb-3">
                  <label class="col-sm-4 col-form-label"></label>
                  <div class="col-sm-8">
                    <button name="submit" type="submit" class="btn btn-primary">Add This Page</button>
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