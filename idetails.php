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

if(isset($_REQUEST['sid']) && is_numeric($_REQUEST['sid']))
{
    $sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));
}
else
{
$sid ="";
}


if(isset($_REQUEST['mid']) && is_numeric($_REQUEST['mid']) && isset($_REQUEST['type']))
{
$mid =  htmlentities(trim(addslashes($_REQUEST['mid'])));
$mtype = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes(strtolower($_REQUEST['type']))))));


if($mtype == 'image')
{
    $title = "Image Manager";
}
else
{
header("location: cpanel.php?uhash=".session_id()."");
exit;
}


$subdomain_sql = "SELECT * FROM `data_manager` WHERE `id` = '".$mid."' AND `admin_id` = '".$uid."' AND `manager_type` = 'image'";
$subdomain_data = mysqli_fetch_array(mysqli_query($con,$subdomain_sql));
$db->query($subdomain_sql);
if($db->num_rows() != 1)
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
}
}
else
{
header("location: logout.php");
exit;
}
$msg = isset($msg) ? $msg : '';
$page = isset($page) ? $page : '1';
$last = isset($last) ? $last : '1';
$catid = isset($catid) ? $catid : '';
$cat_id = isset($cat_id) ? $cat_id : '';
$show = isset($show) ? $show : '';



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





if(isset($_POST['submit']))
{
$pname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pname'])))));
$catid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['catid'])))));
$file_type = $_FILES['img1']['type']; //returns the mimetype

$allowed = array("image/jpeg", "image/gif", "image/png");


if(!in_array($file_type, $allowed)) 
{
    $error_message = 'Only jpg, gif, and png files are allowed.';

  $msg = $error_message;
  
$img = "";

}
elseif($_FILES["img1"]["name"]!="" && getimagesize($_FILES["img1"]["tmp_name"]))
{
    $intFile=time().uniqid(rand());
    list($width, $height) = getimagesize($_FILES["img1"]["tmp_name"]); 
    
	
    $img = $con -> real_escape_string(strip_tags(htmlentities(stripslashes($intFile.$_FILES["img1"]["name"]))));
    
    
    move_uploaded_file($_FILES["img1"]["tmp_name"],"data_image/".$intFile.$_FILES["img1"]["name"]);    

}
else
{
    $img = "";
}		
 
 
 
 

if($pname == "" || $img == "")
{
$msg =  "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Title, and Upload Image</div>";
}
else
{
$sql = "SELECT `cat_name` FROM `cat` WHERE `id` = '".$catid."' AND `admin_id` = '".$uid."' AND `manager_id` = '".$mid."' AND `manager_type` = 'image'";
$db->query($sql);
$taken = $db->num_rows();

if($catid != "" && $taken != 1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request. No data found.</div>";
}
else
{
if(preg_match('/[\'^£$%&*()}{#~?><>,|=+¬]/', $pname) || preg_match('/[\'^£$%*}{@#?><>|=+]/', $img)) 
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Image name and title</div>";

}
else
{
    
$sql = "SELECT * FROM `images` WHERE `img_manager_id` = '".$mid."'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken >=$plandata['images_per_manager'])
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Total ".$plandata['images_per_manager']." Images allowed for this manager in this account.
You can upgrade your plan anytime from Dashboard
</div>";
}
else
{
$sql = "INSERT INTO images(admin_id,site_id,cat_id,subcat_id,img_manager_id,title,url,root_dir,tag,html_code,dl_key,time_added,uploaded_by,is_locked,is_visible,is_deleted)
 VALUES('".$uid."','".$sid."','".$catid."','','".$mid."','".$pname."','".$img."','data_image','','','','".time()."','".$uid."','no','yes','no')";



/*
// prepare and bind
$stmt = $con->prepare("INSERT INTO pages (admin_id,site_id,page_title,page_type,html,visible_url,page_custom_id,
allow_header,allow_footer,locked,is_published,is_deleted) 
 VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param("iissssisssss", $firstname, $lastname, $email);
// set parameters and execute
$firstname = "John";
$lastname = "Doe";
$email = "john@example.com";
$stmt->execute();
echo "New records created successfully";
$stmt->close();
$conn->close();
*/

if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Image Uploaded Successfully.</div>";
}
else
{
$msg = "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
Problem Occurred. Try again Later.</div>";
}
}
}
}
}
}


if(isset($_REQUEST['poid']) && is_numeric($_REQUEST['poid']) && isset($_REQUEST['do']) && $_REQUEST['do'] == "delete")
{
$poid =  htmlentities(trim(addslashes($_REQUEST['poid'])));

$zsql = "SELECT * FROM `images` WHERE `id` = '".$poid."' AND `admin_id` = '".$uid."' AND `img_manager_id` = '".$mid."'";
$zdata = mysqli_fetch_array(mysqli_query($con,$zsql));
    
    

$db->query($zsql);
if($db->num_rows() != 1)
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
}
else
{
 
    $dlsql = "DELETE FROM `images` WHERE `id`='".$poid."' AND `admin_id` = '".$uid."'";
    if(mysqli_query($con,$dlsql))
    {
   
    unlink("".$zdata['root_dir']."/".$zdata['url']."");
    
$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Image Deleted Successfully.</div>";
    }

}
}



if(isset($_REQUEST['imgid']) && is_numeric($_REQUEST['imgid']) && isset($_REQUEST['do']) && $_REQUEST['do'] == "show")
{
$imgid =  htmlentities(trim(addslashes($_REQUEST['imgid'])));

$zsql = "SELECT * FROM `images` WHERE `id` = '".$imgid."' AND `admin_id` = '".$uid."' AND `img_manager_id` = '".$mid."'";
$zdata = mysqli_fetch_array(mysqli_query($con,$zsql));
    
    

$db->query($zsql);
if($db->num_rows() != 1)
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
}
else
{
 

}
}

$title = $subdomain_data['title'];
if(isset($_REQUEST['catid']) && !empty($_REQUEST['catid']) && is_numeric($_REQUEST['catid']) && isset($_REQUEST['show']) && $_REQUEST['show'] == "catdata")
{
$cat_id = htmlentities(trim(addslashes($_REQUEST['catid'])));
$show = "catdata";
$title = $subdomain_data['title'];
$sql = "SELECT * FROM `images` WHERE `admin_id` = '".$uid."' AND `cat_id` = '".$cat_id."'  AND `img_manager_id` = '".$mid."' order by `id` DESC";
$result = mysqli_query($con,$sql);
}
else
{
$sql = "SELECT * FROM `images` WHERE `admin_id` = '".$uid."'  AND `img_manager_id` = '".$mid."' order by `id` DESC";
$result = mysqli_query($con,$sql);
}

$ctsql = "SELECT * FROM `cat` WHERE `manager_id` = '".$mid."' AND `manager_type` = 'image'";
$db->query($ctsql);
$ctnum = $db->num_rows();
?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Image File of <?=$title;?> - <?=$var['app_name']; ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">






<script src="assets/js/jquery-1.9.1.js"></script>
<link rel="stylesheet" href="assets/bootstrap.min.css"/>
<script src="assets/bootstrap.min.js"></script>
<script src="assets/jquery-3.3.1.slim.min.js"></script>
<script src="assets/popper.min.js"></script>
<link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">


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


<script>
function toggleVisibility(id, newStatus, uid, mid) {
    const uhash = "<?=session_id(); ?>"; // or any valid hash stored at login

    fetch("update_visibility.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + encodeURIComponent(id)
             + "&is_visible=" + encodeURIComponent(newStatus)
             + "&uid=" + encodeURIComponent(uid)
             + "&uhash=" + encodeURIComponent(uhash)
             + "&mid=" + encodeURIComponent(mid)
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        location.reload();
    })
    .catch(err => alert("Error: " + err));
}
</script>


</head>

<body>

    <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->


  
  
  
  <main id="main" class="main">



    <div class="pagetitle">
      <h1>Image File of (<?=$title;?>)</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="post_manager.php?uhash=<?=session_id();?>">Image Manager</a></li>
          <li class="breadcrumb-item active">Image File of <span style="color: green;"><?=$title;?></span></li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

            
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                
      
    

    <section style="background-color: #d4f2fc;" class="section">
      
      
<button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#dataModal">
 + Add New Image File</button>
          
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
             +
              <a style="color: white;" href="add_cat.php?mid=<?=$mid;?>&type=image&sid=<?=$sid;?>&uhash=<?=session_id();?>">
              Add/Edit Categories (<?=$ctnum;?>) </a>
              </button>                            
          
          
<!-- Modal -->
<div class="modal fade" id="dataModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add New Image</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>" enctype="multipart/form-data">
                    
        
                 
                   Image Title :   
                   
                   <div class="input-group mb-6">
                      <input required="" value="Image" min="3" maxlength="500" type="text" class="form-control" name="pname" placeholder="Image" aria-label="Name" aria-describedby="basic-addon2">
                   
                    </div>
                    
                    <hr />
                   Category Manager : 
                   (<a href="add_cat.php?mid=<?=$mid;?>&type=post&sid=<?=$sid;?>&uhash=<?=session_id();?>">
              Add/Edit Categories (<?=$ctnum;?>) </a>)
                   
                   <select name="catid" class="form-select">
                   <option value="">None</option>
            <?php
$cat_sql = "SELECT `id`,`cat_name` FROM `cat` WHERE `admin_id` = '".$uid."' AND `manager_id` = '".$mid."'  AND `manager_type` = 'image' order by `id` ASC";
$cat_result = mysqli_query($con,$cat_sql);
while($cat_data = mysqli_fetch_array($cat_result))
{
?>
<option value="<?=$cat_data['id'];?>"><?=$cat_data['cat_name'];?></option>

<?
}
?>
                   </select>  
                   
                   
                   
                   <hr />
                   
                   Upload Image (width:500px, height:400px):
                   <input name="img1" class="form-control" type="file" id="img1"/>
                   
                   
              
                   <input type="hidden" name="uhash" value="<?=session_id();?>" />
                   <input type="hidden" name="mid" value="<?=$mid;?>" />
                  <input type="hidden" name="type" value="<?=$mtype;?>" />
                    
                   
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Add </button>
         </form>
      </div>
      
      
       
       
    </div>
  </div>
</div>


     
     <hr /> 
     
<div align="center" class="col-lg-12">
<div class="row">

<!-- Sales Card -->
            <div class="col-xxl-12 col-md-12">
              <div style="margin: 0px; padding: 30px; border: 2px solid black; background: lightyellow;color: green;font-weight: bold;" class="card info-card sales-card">

               
<h5><b><span style="color: black;">Info: You can add maximum <?=$plandata['images_per_manager'];?> images to this manager</span> 
</div></div>
</div>
<br />
</div>

                 
  

             
      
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
        
          
          
          

<?php
$sqldata = mysqli_query($con,("".$sql." ".$max.""));


$i = (($page-1) * $page_rows) +1;

while($info = mysqli_fetch_array($sqldata))
{
?>
    
           
          
          <div class="col-lg-6">

          
          <div class="card">
            <div style="border: 2px blue;" class="card-body">
              <h5 class="card-title"><b>(<?=$i;?>): </b> 
              <?=$info['title'];?></h5>

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                
                <img width="400" height="300" src="<?=$info['root_dir'];?>/<?=$info['url'];?>" />
                
                
                <div class="carousel-inner">
                
                <input type="text" id="input<?=$i;?>" value="/<?=$info['root_dir'];?>/<?=$info['url'];?>" class="form-control">
                
        
                 <div style="margin-top: 20px;" align="center">
                 
                 
                 <?php

    $buttonLabel = ($info['is_visible'] == "yes") ? "Hide From Gallery" : "Show";
    $newStatus = ($info['is_visible'] == "yes") ? "no" : "yes";
    $btnClass = ($info['is_visible'] == "yes") ? "btn-danger" : "btn-success";
?>
    <button 
        type="button"
        class="btn btn-sm <?= $btnClass; ?>"
        onclick="toggleVisibility(<?= $info['id']; ?>, '<?= $newStatus; ?>', '<?= $info['admin_id']; ?>', '<?= $info['img_manager_id']; ?>')">
        <?= $buttonLabel; ?>
    </button>


                     
                     
                   
                      <button onclick="copyText('input<?=$i;?>')" type="button" class='btn btn-success btn-sm success btn-flat success'>
                     <i class='fa fa-copy'></i> Copy URL</button>
                     
                     <button type="button" class='btn btn-danger btn-sm delete btn-flat delete' data-toggle="modal" data-target="#data2Modal<?=$info['id'];?>">
                     <i class='fa fa-trash'></i> Delete</button>
                 
               (Added: <?php
     echo ago($info['time_added']);
     ?>)
               </div>
              
                </div>
              </div><!-- End Slides only carousel-->

            </div>
          </div>


        </div>






          
          
<!-- Modal -->
<div class="modal fade" id="data2Modal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="get" name="delete" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 <p align="center">Are you sure to Delete this Image?</p>
                   <h2 align="center" style="color: green;"><?=$info['title'];?></h2>
                   <div align="center"><img src="<?=$info['root_dir'];?>/<?=$info['url'];?>" width="200" height="200" />
                </div>
                   
                    <input type="hidden" name="poid" value="<?=$info['id'];?>"/>
                     <input type="hidden" name="do" value="delete"/>
                     
              
                   <input type="hidden" name="mid" value="<?=$mid;?>" />
              
                  
                  
                       <input type="hidden" name="type" value="<?=$mtype;?>"/>
                      <input type="hidden" name="uhash" value="<?=session_id();?>"/>
                                       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Delete</button>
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
      
      
      


      <div class="row">
        <div class="col-lg-12">

<div align="center" class="card">
            <div style="margin-top: 30px;text-align: center;alignment-adjust: central;" align="center" class="card-body">
             <!-- Basic Pagination -->
              <nav aria-label="Page navigation example">
                <ul style="text-align: center;" align="center" class="pagination justify-content-center">

<?php
echo "<li class='page-item disabled'><a class='page-link' href=''>Pages: </a></li>";

if($page ==1)
{
}
else
{
$prev = $page-1;

echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$prev."&mid=".$mid."&type=image&sid=".$sid."&catid=".$cat_id."&show=".$show."'>
&laquo; Previous</a></li>";

}
if($page >=2)
{
    $pback = $page-1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pback."&mid=".$mid."&type=image&sid=".$sid."&catid=".$cat_id."&show=".$show."'>".$pback."</a></li>";

}
echo "<li class='page-item active' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$page."&mid=".$mid."&type=image&sid=".$sid."&catid=".$cat_id."&show=".$show."'>".$page."</a></li>";


if($page < $last)
{
    $pnext = $page+1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pnext."&mid=".$mid."&type=image&sid=".$sid."&catid=".$cat_id."&show=".$show."'>".$pnext."</a></li>";

}


echo "<li class='page-item disabled'><a class='page-link' href=''>of</a></li>";
echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$last."&mid=".$mid."&type=image&sid=".$sid."&catid=".$cat_id."&show=".$show."'>".$last."</a></li>";

if($page == $last)
{
}
else
{
$next = $page+1;
echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$next."&mid=".$mid."&type=image&sid=".$sid."&catid=".$cat_id."&show=".$show."'>
Next &raquo;</a></li>";
}
}
else
{
echo "<div class='error' align='center'><b>No Image File Added.
<button type='button' class='btn btn-primary btn-sm edit btn-flat' data-toggle='modal' data-target='#dataModal'> + Add New Image File Now</button>
</div>";
}
?>

 
                </ul>
              </nav>






            </div>
          </div>

        </div>

        
      </div>
    
            
          
 
            
 
    </section>

  </main><!-- End #main -->


  <!-- ======= Footer ======= -->
<?php include("footer.php");?>


<script>
function copyText(id) {
  const input = document.getElementById(id);
  input.select();
  input.setSelectionRange(0, 99999); // For mobile
  navigator.clipboard.writeText(input.value)
    .then(() => {
      alert("Copied: " + input.value);
    })
    .catch(err => {
      console.error("Failed to copy: ", err);
    });
}
</script>
</body>

</html>