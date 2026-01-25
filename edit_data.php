<?php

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



$usql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$udata = mysqli_fetch_array(mysqli_query($con,$usql));
$planid = $udata['plan_id'];
$plansql = "SELECT * FROM `user_plan` WHERE `id` = '".$planid."'";
$plandata = mysqli_fetch_array(mysqli_query($con,$plansql));
$tsp = time();
if($tsp >= $udata['expiry_date'])
{
header("location: cpanel.php?uhash=".session_id()."&info=10");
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

if(!isset($page))
{
    $page = 1;
}

if(!isset($last))
{
    $last = 1;
}


/*     
if(isset($_POST['submit']))
{
$vid = $con -> real_escape_string(strip_tags(htmlspecialchars(trim(stripslashes($_POST['vid'])))));
$vdata = $con -> real_escape_string(strip_tags(htmlspecialchars(trim(stripslashes($_POST['vdata'])))));


if($vid == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Variable ID.</div>";
}
else
{
if(!is_numeric($_POST['vid']))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Data.</div>";  
}
else
{

$site_sql = "SELECT * FROM `vstore` WHERE `id` = '".$vid."' AND `admin_id` = '".$uid."' AND `site_id` = '".$sid."'";
$db->query($site_sql);
if($db->num_rows() != 1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Data.</div>"; 
}
else
{

$sql = "UPDATE `vstore` SET `var_value`='".$vdata."' WHERE `id`='".$vid."'";
    
if(mysqli_query($con,$sql))
{
$msg = "<div class='OK' align='center'>Updated Successfully</div>"; 
}
else
{
$msg = "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>Problem Occurred. Try again Later.</div>";
}
}
}
}
}


        
if(isset($_POST['submit1']))
{
$vid = $con -> real_escape_string(strip_tags(htmlspecialchars(trim(stripslashes($_POST['vid'])))));
//$vdata = $con -> real_escape_string(strip_tags(htmlspecialchars(trim(stripslashes($_POST['vdata'])))));


$img_sql = "SELECT `var_value`,`is_locked` FROM `vstore` WHERE `id` = '".$vid."' AND `admin_id` = '".$uid."' AND `site_id` = '".$sid."'";
$img_data = mysqli_fetch_array(mysqli_query($con,$img_sql));

$file_type = $_FILES['img1']['type']; //returns the mimetype

$allowed = array("image/jpeg", "image/gif", "image/png");


if(!in_array($file_type, $allowed)) 
{

  $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Only jpg, jpeg, and png files are allowed</div>";
  
$img = $img_data['var_value'];

}
elseif($_FILES["img1"]["name"]!="" && getimagesize($_FILES["img1"]["tmp_name"]))
{
    $intFile=time().uniqid(rand());
    list($width, $height) = getimagesize($_FILES["img1"]["tmp_name"]); 
       
    move_uploaded_file($_FILES["img1"]["tmp_name"],"logo/".$intFile.$_FILES["img1"]["name"]);
    
    
    if($img_data['is_locked'] == "no")
    {
        unlink("logo/".$img_data['var_value']."");
    }
      

	
    $img = $con -> real_escape_string(strip_tags(htmlentities(stripslashes($intFile.$_FILES["img1"]["name"]))));
    

}
else
{
    
  $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Only jpg, jpeg, and png files are allowed</div>";
    $img = $img_data['var_value'];
}		
 

$site_sql = "SELECT * FROM `vstore` WHERE `id` = '".$vid."' AND `admin_id` = '".$uid."' AND `site_id` = '".$sid."'";
$db->query($site_sql);
if($db->num_rows() != 1)
{
    echo "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Data.</div>"; 
}
else
{
 

$sql = "UPDATE `vstore` SET `var_value`='".$img."',`is_locked` = 'no' WHERE `id`='".$vid."'";
    
if(mysqli_query($con,$sql))
{
  $msg = "<div style='border: 3px solid green;margin:10px;padding:10px;' class='OK' align='center'>
Image Updated Successfully</div>"; 
}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>Problem Occurred. Try again Later.</div>";
}
}
}

*/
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

  <title>Update Website Data - <?=$var['app_name']; ?></title>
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
      <h1>Update Data</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item active">Update Website Data</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->    





         
  <section class="section">
      
   
    <?=$msg;?>

     
      </section>                
      

    <section style="background-color: #d4f2fc;" class="section">
 
      
                      
<?php
$sql = "SELECT * FROM `vstore` WHERE `admin_id` = '".$uid."' AND `site_id` = '".$sid."' AND `var_type` != 'image' ORDER BY `id` ASC";
$result = mysqli_query($con, $sql);
$db->query($sql);

$rows = $db->num_rows();

if ($rows >= 1) {
    $page = (isset($_GET['seepage']) && is_numeric($_GET['seepage'])) ? intval($_GET['seepage']) : 1;

    $page_rows = 20;
    $sqldata = "".$sql."";
    $db->query($sqldata);
    $sqlrows = $db->num_rows();
    $last = ceil($sqlrows / $page_rows);

    if ($page < 1) $page = 1;
    elseif ($page > $last) $page = $last;

    $max = 'LIMIT ' . (($page - 1) * $page_rows) . ',' . $page_rows;

    $sqldata = mysqli_query($con, "$sql $max");
    $i = (($page - 1) * $page_rows) + 1;
?>
<div class="row">
  <div class="col-lg-12">

<?php while ($info = mysqli_fetch_array($sqldata)) { 
    // unique IDs for each form
    $formId = 'updateForm_' . $info['id'];
    $btnId = 'submitBtn_' . $info['id'];
    $msgId = 'responseMsg_' . $info['id'];
?>
    <div class="card mb-3">
      <div class="card-body">
        <h5 class="card-title"><?=$info['var_title'];?></h5>

        <form id="<?=$formId;?>" class="update-form">
          <div class="row mb-3">
            <label class="col-sm-2 col-form-label"><?=$info['var_title'];?>:</label>
            <div class="col-sm-10">
              <textarea name="vdata" maxlength="4000" class="form-control" style="height: 100px"><?=$info['var_value'];?></textarea>

              <!-- Hidden fields -->
              <input type="hidden" name="uhash" value="<?=session_id();?>" />
              <input type="hidden" name="sid" value="<?=$sid?>" />
              <input type="hidden" name="vid" value="<?=$info['id']?>" />
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-sm-10 offset-sm-2">
              <button id="<?=$btnId;?>" type="submit" class="btn btn-primary">Update</button>
            </div>
          </div>
        </form>

        <div id="<?=$msgId;?>" class="mt-3"></div>
      </div>
    </div>
<?php ++$i; } ?>

  </div>
</div>

<script>
document.querySelectorAll('.update-form').forEach(form => {
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const msgDiv = this.nextElementSibling;

    submitBtn.disabled = true;
    submitBtn.textContent = "Updating...";

    fetch('update_var.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.status === 'success') {
        msgDiv.innerHTML = `<div class="alert alert-success text-center">${data.message}</div>`;
      } else {
        msgDiv.innerHTML = `<div class="alert alert-danger text-center">${data.message}</div>`;
      }
      setTimeout(() => msgDiv.innerHTML = "", 3000); // auto hide after 3 sec
    })
    .catch(err => {
      msgDiv.innerHTML = `<div class="alert alert-warning text-center">Network error, please try again.</div>`;
    })
    .finally(() => {
      submitBtn.disabled = false;
      submitBtn.textContent = "Update";
    });
  });
});
</script>

<?php } // end if rows >= 1 ?>





      
                      
      
<?php


$sql = "SELECT * FROM `vstore` WHERE `admin_id` = '".$uid."' AND `site_id` = '".$sid."' AND `var_type` = 'image' ORDER BY `id` ASC";
$result = mysqli_query($con,$sql);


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

$page_rows = 20;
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
    <div class="col-lg-12">    
          
          
          

<?php
$sqldata = mysqli_query($con,("".$sql." ".$max.""));


$i = (($page-1) * $page_rows) +1;

while($info = mysqli_fetch_array($sqldata))
{
?>
    
    
 <div class="card">
  <div class="card-body">
    <h5 class="card-title"><?= $info['var_title']; ?></h5>

    <div>
      <img id="preview_<?= $info['id']; ?>" 
           width="200" height="150" 
           class="object-center border rounded" 
           src="logo/<?= $info['var_value']; ?>" 
           alt="<?= htmlspecialchars($info['var_title']); ?>">
    </div><br>

    <form id="updateImageForm_<?= $info['id']; ?>" enctype="multipart/form-data">
      <div class="row mb-3">
        <label class="col-sm-2 col-form-label"><?= $info['var_title']; ?>:</label>
        <div class="col-sm-10">
          <input name="img1" class="form-control" type="file" required>
           <input type="hidden" name="uhash" value="<?=session_id();?>" />
          <input type="hidden" name="sid" value="<?= $sid ?>">
          <input type="hidden" name="vid" value="<?= $info['id'] ?>">
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-10 offset-sm-2">
          <button type="submit" class="btn btn-primary">Update Image</button>
        </div>
      </div>

      <div id="responseMsg_<?= $info['id']; ?>"></div>
    </form>
  </div>
</div>

<script>
document.getElementById('updateImageForm_<?= $info['id']; ?>').addEventListener('submit', async function(e) {
  e.preventDefault();

  const form = this;
  const msgDiv = document.getElementById('responseMsg_<?= $info['id']; ?>');
  const imgPreview = document.getElementById('preview_<?= $info['id']; ?>');
  const btn = form.querySelector('button[type="submit"]');

  btn.disabled = true;
  btn.textContent = "Updating...";

  try {
    const formData = new FormData(form);
    const res = await fetch('update_var_image.php', { method: 'POST', body: formData });
    const data = await res.json();

    if (data.status === 'success') {
      msgDiv.innerHTML = `<div class="alert alert-success text-center">${data.message}</div>`;
      if (data.new_image) {
        imgPreview.src = data.new_image + "?t=" + new Date().getTime(); // refresh cache
      }
    } else {
      msgDiv.innerHTML = `<div class="alert alert-danger text-center">${data.message}</div>`;
    }
  } catch (err) {
    msgDiv.innerHTML = `<div class="alert alert-warning text-center">Network error. Please try again.</div>`;
  } finally {
    btn.disabled = false;
    btn.textContent = "Update Image";
  }
});
</script>

         
<?php
++$i;    
}
?>












<div align="center" class="card">
            <div style="margin-top: 30px;text-align: center;alignment-adjust: central;" align="center" class="card-body">
             <!-- Basic Pagination -->
              <nav aria-label="Page navigation example">
                <ul style="text-align: center;" align="center" class="pagination justify-content-center">

<?php


if($page ==1)
{
}
else
{
$prev = $page-1;

echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$prev."&sid=".$sid."'>
&laquo; Previous</a></li>";

}
if($page >=2)
{
    $pback = $page-1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pback."&sid=".$sid."'>".$pback."</a></li>";

}
echo "<li class='page-item active' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$page."&sid=".$sid."'>".$page."</a></li>";


if($page < $last)
{
    $pnext = $page+1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pnext."&sid=".$sid."'>".$pnext."</a></li>";

}


echo "<li class='page-item disabled'><a class='page-link' href=''>of</a></li>";
echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$last."&sid=".$sid."'>".$last."</a></li>";

if($page == $last)
{
}
else
{
$next = $page+1;
echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$next."&sid=".$sid."'>
Next &raquo;</a></li>";
}
}
else
{
   echo "<div class='error' align='center'><b>No Data Available</b></div>";
}
?>

 
                </ul>
                Page <?=$page;?></li> of <?=$last;?>
              </nav>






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