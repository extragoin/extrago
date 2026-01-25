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

if(!isset($page))
{
    $page = 1;
}
if(!isset($last))
{
    $last = 1;
}

$sql = "SELECT * FROM `theme_cat` order by `id` DESC";



$msg = isset($msg) ? $msg : '';

$tname = isset($tname) ? $tname : '';
$img = isset($img) ? $img : '';
$img1 = isset($img1) ? $img1 : '';
$img2 = isset($img2) ? $img2 : '';
$tdescription = isset($tdescription) ? $tdescription : '';
$tdemo = isset($tdemo) ? $tdemo : '';
$tprice = isset($tprice) ? $tprice : '';
$ttype = isset($ttype) ? $ttype : '';
$ptype = isset($ptype) ? $ptype : '';

if(isset($_POST['submit']))
{
$tid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tid'])))));
$tname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tname'])))));
$tdescription = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tdescription'])))));
$tdemo = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tdemo'])))));
$tprice = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tprice'])))));
$ttype = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['ttype'])))));
$ptype = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['ptype'])))));
$cat_id = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['cat_id'])))));

$allowed = array("image/jpeg", "image/gif", "image/png");
$file_type = $_FILES['img']['type']; //returns the mimetype
$file_type1 = $_FILES['img1']['type']; //returns the mimetype
$file_type2 = $_FILES['img2']['type']; //returns the mimetype



if(isset($_FILES["img"]["name"]) && !in_array($file_type, $allowed)) 
{
    $error_message = 'Only jpg, gif, and png files are allowed.';
    echo $error_message;
    $img = "";
}
elseif($_FILES["img"]["name"]!="" && getimagesize($_FILES["img"]["tmp_name"]))
{
    $intFile=time().uniqid(rand());
    list($width, $height) = getimagesize($_FILES["img"]["tmp_name"]); 
    $img = $con -> real_escape_string(strip_tags(htmlentities(stripslashes($intFile.$_FILES["img"]["name"]))));
    move_uploaded_file($_FILES["img"]["tmp_name"],"../theme_image/".$intFile.$_FILES["img"]["name"]);    

}
else
{
    $img = "";
}		


if(isset($_FILES["img1"]["name"]) && !in_array($file_type1, $allowed)) 
{
    $error_message = 'Only jpg, gif, and png files are allowed.';
    echo $error_message;
    $img1 = "";
}
elseif($_FILES["img1"]["name"]!="" && getimagesize($_FILES["img1"]["tmp_name"]))
{
    $intFile=time().uniqid(rand());
    list($width, $height) = getimagesize($_FILES["img1"]["tmp_name"]); 
    $img1 = $con -> real_escape_string(strip_tags(htmlentities(stripslashes($intFile.$_FILES["img1"]["name"]))));
    move_uploaded_file($_FILES["img1"]["tmp_name"],"../theme_image/".$intFile.$_FILES["img1"]["name"]);    

}
else
{
    $img1 = "";
}		




if(isset($_FILES["img2"]["name"]) && !in_array($file_type2, $allowed)) 
{
    $error_message = 'Only jpg, gif, and png files are allowed.';
    echo $error_message;
    $img2 = "";
}
elseif($_FILES["img2"]["name"]!="" && getimagesize($_FILES["img2"]["tmp_name"]))
{
    $intFile=time().uniqid(rand());
    list($width, $height) = getimagesize($_FILES["img2"]["tmp_name"]); 
    $img2 = $con -> real_escape_string(strip_tags(htmlentities(stripslashes($intFile.$_FILES["img2"]["name"]))));
    move_uploaded_file($_FILES["img2"]["tmp_name"],"../theme_image/".$intFile.$_FILES["img2"]["name"]);    

}
else
{
    $img2 = "";
}		




if($cat_id == "" || $tname == "" || $img == "" || $tdescription == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter in all fields.</div>";
}
else
{

$tsql = "INSERT INTO theme_cat(cat_id,theme_name,theme_img,theme_img1,theme_img2,description,demo_site,theme_type,price,payment_type)
 VALUES('".$cat_id."','".$tname."','".$img."','".$img1."','".$img2."','".$tdescription."','".$tdemo."','".$ttype."','".$tprice."','".$ptype."')";


if(mysqli_query($con,$tsql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Theme Step 1 Completed</div>";
header("location: themes.php?hash=".session_id()."&added=0");
$db->close();
ob_end_flush();
exit;

}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Theme Creation</div>";}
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

  <title>Create New Theme</title>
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
      <h1>Create New Theme</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin.php?hash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item active">Create New Theme</li>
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
              <h5 class="card-title">Create New Theme</h5>

              <!-- General Form Elements -->
              <form enctype="multipart/form-data" method="post" name="title" action="<?=$_SERVER['PHP_SELF'];?>?hash=<?=session_id();?>">

                
                
                <?php $tabs = mysqli_query($con, "SELECT * FROM site_cat ORDER BY id ASC"); ?>

<!-- Theme Category -->
<label>Theme Category:</label>
<select name="cat_id" id="categorySelect" class="form-select">
  <option value="">-- Select Category --</option>
  <?php while ($tab = mysqli_fetch_assoc($tabs)): ?>
    <option value="<?= $tab['id'] ?>">
      <?= htmlspecialchars($tab['cat_name']) ?>
    </option>
  <?php endwhile; ?>
</select>
<hr />

                
                
                
                
                
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Theme Name:</label>
                  <div class="col-sm-10">
                    <input class="form-control" type="text" name="tname" value="<?=$tname;?>"/> 
                  </div>
                </div>
                
                <div class="row mb-3">
                  <label for="inputPassword" class="col-sm-2 col-form-label">Theme Description:</label>
                  <div class="col-sm-10">
                    <textarea name="tdescription" class="form-control" style="height: 100px"><?=$tdescription;?></textarea>
                  </div>
                </div>
                
                
                <div class="row mb-3">
                  <label for="inputNumber" class="col-sm-2 col-form-label">Preview Image Mobile:</label>
                  <div class="col-sm-10">
                    <input name="img" class="form-control" type="file" id="formFile">
                  </div>
                </div>
                                
                <div class="row mb-3">
                  <label for="inputNumber1" class="col-sm-2 col-form-label">Preview Image Tablet:</label>
                  <div class="col-sm-10">
                    <input name="img1" class="form-control" type="file" id="formFile1">
                  </div>
                </div>
                
                <div class="row mb-3">
                  <label for="inputNumber2" class="col-sm-2 col-form-label">Preview Image Desktop:</label>
                  <div class="col-sm-10">
                    <input name="img2" class="form-control" type="file" id="formFile2">
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Demo Subdomain:</label>
                  <div class="col-sm-10">
                    <input class="form-control" type="text" name="tdemo" value="demo3"/> 
                  </div>
                </div>
                
                
                 <div class="input-group mb-3">
               <label for="inputText" class="col-sm-2 col-form-label"> Theme Price:</label>
                <span class="input-group-text">
                 &#8377;
                    </span>
                     <input type="number" name="tprice" value="0<?=$tprice;?>" class="form-control" aria-label="Theme Price">
                  </div>
                
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Theme Type:</label>
                  <div class="col-sm-10">
                    <select name="ttype" class="form-select" aria-label="Default select example">
                      <option>free</option>
                   <option>paid</option>
                    </select>
                  </div>
                </div>
                   
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Payment Type:</label>
                  <div class="col-sm-10">
                    <select name="ptype" class="form-select" aria-label="Default select example">
                      <option>free</option>
                   <option>once</option>
                   <option>monthly</option>
                   <option>quarterly</option>
                   <option>half_yearly</option>
                   <option>yearly</option>
                    </select>
                  </div>
                </div>
                   
                   
                 
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label"></label>
                  <div class="col-sm-10">
                    <button name="submit" type="submit" class="btn btn-primary">Save and Next >></button>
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