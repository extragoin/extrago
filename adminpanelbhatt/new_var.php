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

$vtitle = isset($vtitle) ? $vtitle : '';
$vname = isset($vname) ? $vname : '';
$vvalue = isset($vvalue) ? $vvalue : '';
$vtype = isset($vtype) ? $vtype : '';

if(isset($_POST['submit']))
{
$tid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tid'])))));
$vtitle = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['vtitle'])))));
$vname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['vname'])))));
$vvalue = strip_tags(htmlspecialchars(stripslashes($_POST['vvalue'])));
$vtype = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['vtype'])))));

if($vtitle == "" || $vname == "" || $vvalue == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter in all fields.</div>";
}
else
{

$tsql = "INSERT INTO vstore_data(theme_id,var_title,var_name,var_value,var_type)
 VALUES('".$tid."','".$vtitle."','".$vname."','".$vvalue."','".$vtype."')";


if(mysqli_query($con,$tsql))
{
$last_id = mysqli_insert_id($con);
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Variable Added</div>";
header("location: edit_theme_var.php?hash=".session_id()."&added=0&tid=".$tid."");
$db->close();
ob_end_flush();
exit;


}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in add variable</div>";}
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

  <title>Add New Variable to Theme</title>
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
      <h1>Add New Variable to This Theme</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin.php?hash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item"><a href="themes.php?hash=<?=session_id();?>">Themes</a></li>
          <li class="breadcrumb-item active">Add New Variable</li>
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
              <h5 class="card-title">Add New Variable</h5>

              <!-- General Form Elements -->
              <form method="post" name="title" action="<?=$_SERVER['PHP_SELF'];?>?hash=<?=session_id();?>">



                <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Variable Title (Details about Var):</label>
                  <div class="col-sm-8">
                    <input class="form-control" type="text" name="vtitle" value="<?=$vtitle;?>"/> 
                  </div>
                </div>
                

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Variable Name/Tag(as: %pricing%):</label>
                  <div class="col-sm-8">
                    <input class="form-control" type="text" name="vname" value="<?=$vname;?>"/> 
                  </div>
                </div>
                
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-4 col-form-label">Variable Value(Default Value for website):</label>
                  <div class="col-sm-8">
                    <input type="hidden" name="tid" value="<?=$tid;?>" />
                    <input class="form-control" type="text" name="vvalue" value="<?=$vvalue;?>"/> 
                  </div>
                </div>
                  
                <div class="row mb-3">
                  <label class="col-sm-4 col-form-label">Variable Type:</label>
                  <div class="col-sm-8">
                    <select name="vtype" class="form-select" aria-label="Default select example">
                      <option>default</option>
                   <option>image</option>
                   <option>page</option>
                   <option>html</option>
                   <option>custom</option>
                    </select>
                  </div>
                </div>
                   
                
                 
                <div class="row mb-3">
                  <label class="col-sm-4 col-form-label"></label>
                  <div class="col-sm-8">
                    <button name="submit" type="submit" class="btn btn-primary">Add Variable</button>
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