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
if(isset($_POST['submit']))
{
$tid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tid'])))));
$did = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['did'])))));
$code = $con -> real_escape_string(htmlspecialchars($_POST['code']));
$locked = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['locked'])))));
$code1 = $con -> real_escape_string(htmlspecialchars($_POST['code1']));


if($code == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter some code.</div>";
}
else
{

$vsql = "SELECT * FROM `head_data` WHERE `theme_id`='".$tid."'";
$db->query($vsql);
$taken = $db->num_rows();
if($taken != 1)
{
    
$usql = "INSERT INTO head_data(theme_id,data_code,data_code_footer,is_locked)
 VALUES('".$tid."','".$code."','".$code1."','yes')";

if(mysqli_query($con,$usql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Added</div>";
}



}    
else
{
  
$usql = "UPDATE `head_data` SET `data_code`='".$code."', `data_code_footer`='".$code1."', `is_locked`='".$locked."' WHERE `id`='".$did."'";


if(mysqli_query($con,$usql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Updated</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Update Request</div>";}
}
}    
}    
    
  



if(isset($_POST['submit2']))
{
$tid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tid'])))));
$tname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tname'])))));
$img = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['img'])))));
$img1 = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['img1'])))));
$img2 = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['img2'])))));
$tdescription = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tdescription'])))));
$tdemo = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tdemo'])))));
$tprice = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['tprice'])))));
$ttype = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['ttype'])))));
$ptype = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['ptype'])))));
$currency = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['currency'])))));
$cat_id = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['cat_id'])))));



if($tid == "" || $tname == "" || $img == "" || $tdescription == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter in all fields.</div>";
}
else
{
$tsql = "UPDATE `theme_cat` SET `cat_id`='".$cat_id."', `theme_name`='".$tname."', `theme_img`='".$img."', `theme_img1`='".$img1."', `theme_img2`='".$img2."', `description`='".$tdescription."', `demo_site`='".$tdemo."', `theme_type`='".$ttype."', `price`='".$tprice."', `payment_type`='".$ptype."', `currency`='".$currency."' WHERE `id`='".$tid."'";


if(mysqli_query($con,$tsql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Updated</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Update Request</div>";}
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

  <title>Themes</title>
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
      <h1>Themes Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="admin.php?hash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item active">Themes Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->    





         
  <section class="section">
      
   
    <?=$msg;?>
 
 
 
      
        <?php   
if(isset($_REQUEST['added']) && is_numeric($_REQUEST['added']))
{
   echo "<div style='color: white;background-color: green; font-weight: bold;' class='OK' align='center'>Theme Created Successfully. Now Edit Data and Add Pages, Variables etc.</div>"; 
}
else
{
}
?>

 
      
      </section>                
      

    <section class="section">
      
      
<button type="button" class="btn btn-primary"><a style="color: white;" href="new_theme.php?hash=<?=session_id();?>">Add New Theme</a></button>

<hr />
      
      
      
                      
      
  <?php





$db->query($sql);

$rows = $db->num_rows();

if($rows >=1)
{
if(isset($_GET['seepage']) && is_numeric($_GET['seepage']))
{
$page = strip_tags(htmlentities(trim(addslashes($_GET['seepage']))));
}
else
{
$page =1;
}

$sqldata = "".$sql."";

$db->query($sqldata);
$sqlrows = $db->num_rows();

$page_rows = 30;
$last = ceil($sqlrows/$page_rows);

if($page < 1)
{
$page = 1;
}
elseif($page > $last)
{
$page = $last;
}
$max = 'limit ' . ($page-1) * $page_rows. ',' .$page_rows;
?>
      
      
      
      <div class="row">
        
          
          
          

<?php
$sqldata = mysqli_query($con,("".$sql." ".$max.""));


$i = (($page-1) * $page_rows) +1;

while($info = mysqli_fetch_array($sqldata))
{

$head_sql = "SELECT * FROM `head_data` WHERE `theme_id`='".$info['id']."'";
$head_data = mysqli_fetch_array(mysqli_query($con,$head_sql));
?>
    
           
          
          <div class="col-lg-6">

          
          <div class="card">
            <div style="border: 2px blue;" class="card-body">
              <h5 class="card-title"><b>(<?=$i;?>): </b> <?=$info['theme_name'];?> </h5>

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                  <div align="center">
                <img width="320" height="350" src="../theme_image/<?=$info['theme_img'];?>" /><br />
                <?=$info['description'];?> <br />
                <span style="color: red;font-weight: bold;">
                ID : <?=$info['id'];?> || Type : <?=$info['theme_type'];?> || Price : <?=$info['price'];?> <?=$info['currency'];?> <?=$info['payment_type'];?>
                </span>
                </div>
               <div align="center">
               <button type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal" data-target="#dataModal<?=$info['id'];?>"><i class='fa fa-edit'></i> Edit Head Data</button>
              <button type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              <a style="color: white;" href="edit_theme_page_data.php?hash=<?=session_id();?>&tid=<?=$info['id'];?>"> Edit Page Data </a></button>
              <button type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i><a style="color: white;" href="edit_theme_var.php?hash=<?=session_id();?>&tid=<?=$info['id'];?>"> Edit Variable </a>
              </button>
              <br />
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data2Modal<?=$info['id'];?>">
              <i class='fa fa-edit'></i> Edit Settings</button>
              
                            
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              <a target="_blank" style="color: white;" href="https://extrago.in/demo.php?sdomain=<?=$info['id'];?>"> See Demo </a>
              </button>
              
              </div>
               
               
                </div>
              </div><!-- End Slides only carousel-->

            </div>
          </div>


        </div>

 
 
 
 
 
 <!-- Modal -->
<div class="modal fade" id="dataModal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Theme Head Section Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=$_SERVER['PHP_SELF'];?>?hash=<?=session_id();?>">
                    
        
                 
                   Theme Head Section Code :   
<textarea name="code" class="form-control" style="height: 200px;min-width: 100px;"><?=$head_data['data_code'];?></textarea>
                                     <hr />
                                     
                                     
                 
                   Theme Footer Section Code :   
<textarea name="code1" class="form-control" style="height: 200px;min-width: 100px;"><?=$head_data['data_code_footer'];?></textarea>
                                     <hr />
                                     
                                     
                                     
                   <input type="hidden" name="tid" value="<?=$info['id'];?>"/>
                   <input type="hidden" name="did" value="<?=$head_data['id'];?>"/>
                   
                                      Locked :   
                   <select name="locked" class="form-select">
                   <option><?=$head_data['is_locked'];?></option>
                   <option>yes</option>
                   <option>no</option>
                   </select> 
                    
                    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Update</button>
         </form>
      </div>
      
      
       
       
    </div>
  </div>
</div>


 
 <!-- Modal 2-->
<div class="modal fade" id="data2Modal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Theme Settings</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=$_SERVER['PHP_SELF'];?>?hash=<?=session_id();?>">
                
                <?php $tabs = mysqli_query($con, "SELECT * FROM site_cat ORDER BY id ASC"); ?>

<!-- Theme Category -->
<label>Theme Category:</label>
<select name="cat_id" id="categorySelect" class="form-select">
  <option value="">-- Select Category --</option>
  <?php while ($tab = mysqli_fetch_assoc($tabs)): ?>
    <option value="<?= $tab['id'] ?>" <?= ($tab['id'] == $info['cat_id']) ? 'selected' : '' ?>>
      <?= htmlspecialchars($tab['cat_name']) ?>
    </option>
  <?php endwhile; ?>
</select>
<hr />

                   Theme Name :   
                    <input class="form-control" type="text" name="tname" value="<?=$info['theme_name'];?>"/> 
                   <hr />
                   
                   Theme Preview Image Mobile :   
                    <input class="form-control" type="text" name="img" value="<?=$info['theme_img'];?>"/> 
                   <hr />
                   
                   Theme Preview Image Tablet :   
                    <input class="form-control" type="text" name="img1" value="<?=$info['theme_img1'];?>"/> 
                   <hr />
                   
                   Theme Preview Image Desktop :   
                    <input class="form-control" type="text" name="img2" value="<?=$info['theme_img2'];?>"/> 
                   <hr />
                   
                   Theme Description :   
                    <input class="form-control" type="text" name="tdescription" value="<?=$info['description'];?>"/> 
                   <hr />
                   
                   Demo Subdomain Name :   
                    <input class="form-control" type="text" name="tdemo" value="<?=$info['demo_site'];?>"/> 
                   <hr />
                   
                   Theme Price :   
                    <input class="form-control" type="number" name="tprice" value="<?=$info['price'];?>"/> 
              <hr />
                   <input type="hidden" name="tid" value="<?=$info['id'];?>"/>
                   
                   
                   Theme Type :   
                   <select name="ttype" class="form-select">
                   <option><?=$info['theme_type'];?></option>
                   <option>free</option>
                   <option>paid</option>
                   </select> 
                   <hr />
                   
                   
                   Payment Type :   
                   <select name="ptype" class="form-select">
                   <option><?=$info['payment_type'];?></option>
                   <option>free</option>
                   <option>once</option>
                   <option>monthly</option>
                   <option>quarterly</option>
                   <option>half_yearly</option>
                   <option>yearly</option>
                   </select> 
                    
                   
                   Currency :   
                   <select name="currency" class="form-select">
                   <option><?=$info['currency'];?></option>
                   <option>&#8377;</option>
                   <option>$</option>
                   </select> 
                    
                    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit2" type="submit" class="btn btn-primary">
        <i class="fa fa-check-square-o"></i> Update</button>
         </form>
      </div>
      
      
       
       
    </div>
  </div>
</div>


       
<?php
++$i;    
}
?>
                 
 
 
      </div>
      
      
      
                  

<div align="center">

<?php


if($page ==1)
{
}
else
{
$prev = $page-1;
echo "<a href='".$_SERVER['PHP_SELF']."?hash=".session_id()."&seepage=".$prev."'><<-Previous Page</a> -";
}
if($page == $last)
{
}
else
{
$next = $page+1;
echo "- <a href='".$_SERVER['PHP_SELF']."?hash=".session_id()."&seepage=".$next."'>Next Page->></a>";
}
}
else
{
   echo "<div class='error' align='center'><b>No Themes Available</b></div>";
}
?>
<br />



<div style="color: black;">(Page <?=$page;?> of <?=$last;?>)</div> 
    
  
</div>
    
            
 
    </section>

  </main><!-- End #main -->


  <!-- ======= Footer ======= -->
<?php include("footer.php");?>



</body>

</html>