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


if($mtype == 'post')
{
    $title = "Post Manager";
}
else
{
header("location: cpanel.php?uhash=".session_id()."");
exit;
}


$subdomain_sql = "SELECT * FROM `data_manager` WHERE `id` = '".$mid."' AND `admin_id` = '".$uid."' AND `manager_type` = 'post'";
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
$pdetails = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pdetails'])))));
$catid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['catid'])))));
$vlink = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['video'])))));



$youtube_id = "";
function getYoutubeEmbedUrl($url){
    $youtube_id = "";
    $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_]+)\??/i';
    $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))(\w+)/i';

    if (preg_match($longUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    }

    if (preg_match($shortUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    }
    
    if($youtube_id !="")
    {
    return 'https://www.youtube.com/embed/' . $youtube_id ;
    }else{ return ''; }
}

if(isset($vlink) && $vlink != "")
{
$eurl = getYoutubeEmbedUrl($vlink);
}
else
{
    $eurl = "";
}

$file_type = $_FILES['img1']['type']; //returns the mimetype

$allowed = array("image/jpeg", "image/gif", "image/png");


if(!in_array($file_type, $allowed)) 
{
    $error_message = 'Only jpg, gif, and png files are allowed.';

  $msg = $error_message;
  
$img = "no-image.png";

}
elseif($_FILES["img1"]["name"]!="" && getimagesize($_FILES["img1"]["tmp_name"]))
{
    $intFile=time().uniqid(rand());
    list($width, $height) = getimagesize($_FILES["img1"]["tmp_name"]); 
    
	
    $img = $con -> real_escape_string(strip_tags(htmlentities(stripslashes($intFile.$_FILES["img1"]["name"]))));
    
    
    move_uploaded_file($_FILES["img1"]["tmp_name"],"post_images/".$intFile.$_FILES["img1"]["name"]);    

}
else
{
    $img = "no-image.png";
}		
 
 
 
 

if($pname == "" || $catid == "")
{
$msg =  "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Post Title, and Select at least one category</div>";
}
else
{
if($pdetails == "")
{
$msg =  "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Post Details.</div>";
}
else
{
if(strlen($pname) <3)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Post title Must Have at least 3 Characters.</div>";
}
else
{    
if(strlen($pname) >500)
{
$msg =  "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Post Title is too large. Only 500 Characters Max.</div>";
}
else
{
$sql = "SELECT `cat_name` FROM `cat` WHERE `id` = '".$catid."' AND `admin_id` = '".$uid."' AND `manager_id` = '".$mid."' AND `manager_type` = 'post'";
$db->query($sql);
$taken = $db->num_rows();

if($catid != "" && $taken != 1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request. No data found.</div>";
}
else
{
    
$sql = "SELECT * FROM `posts` WHERE `post_manager_id` = '".$mid."'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken >=$plandata['posts_per_manager'])
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Total ".$plandata['posts_per_manager']." Posts allowed for this manager in this account.
You can upgrade your plan anytime from Dashboard
</div>";
}
else
{
$tag = implode(", ", preg_split("/[\s]+/", $pdetails));
    
$sql = "INSERT INTO posts(admin_id,site_id,cat_id,subcat_id,post_manager_id,title,description,video_link,video_1,img,img1,img2,
img3,img4,img5,root_dir,tag,visits,time_added,is_visible,is_deleted)
 VALUES('".$uid."','".$sid."','".$catid."','','".$mid."','".$pname."','".$pdetails."','".$eurl."','','".$img."','','','','','','post_images','".$tag."','0','".time()."','yes','no')";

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
Post Added Successfully.</div>";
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
}
}




if(isset($_POST['submit1']))
{




if(isset($_REQUEST['poid']) && is_numeric($_REQUEST['poid']))
{
   $poid =  htmlentities(trim(addslashes($_REQUEST['poid'])));
   $sql = "SELECT * FROM `posts` WHERE `id` = '".$poid."' AND `admin_id` = '".$uid."' AND `post_manager_id` = '".$mid."'";
   $data = mysqli_fetch_array(mysqli_query($con,$sql));
}
else
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
}

   
$pname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pname'])))));
$pdetails = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pdetails'])))));
$vlink = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['video'])))));
$catid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['catid'])))));


$youtube_id = "";
function getYoutubeEmbedUrl($url){
    $youtube_id = "";
    $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_]+)\??/i';
    $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))(\w+)/i';

    if (preg_match($longUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    }

    if (preg_match($shortUrlRegex, $url, $matches)) {
        $youtube_id = $matches[count($matches) - 1];
    }
    
    if($youtube_id !="")
    {
    return 'https://www.youtube.com/embed/' . $youtube_id ;
    }else{ return ''; }
}

if(isset($vlink) && $vlink != "")
{
$eurl = getYoutubeEmbedUrl($vlink);
}
else
{
    $eurl = "";
}




$file_type = $_FILES['img1']['type']; //returns the mimetype

$allowed = array("image/jpeg", "image/gif", "image/png");


if(!in_array($file_type, $allowed)) 
{
    $error_message = 'Only jpg, gif, and png files are allowed.';

$msg = $error_message;
  
$img = $data['img'];

}
elseif($_FILES["img1"]["name"]!="" && getimagesize($_FILES["img1"]["tmp_name"]))
{
    $intFile=time().uniqid(rand());
    list($width, $height) = getimagesize($_FILES["img1"]["tmp_name"]); 
    
	
    $img = $con -> real_escape_string(strip_tags(htmlentities(stripslashes($intFile.$_FILES["img1"]["name"]))));
    
    
    move_uploaded_file($_FILES["img1"]["tmp_name"],"post_images/".$intFile.$_FILES["img1"]["name"]);
    
    if($data['img'] != "no-image.png")
    {
    unlink("post_images/".$data['img']."");
    }
        

}
else
{
    $img = $data['img'];
}		
 
 
 
 

if($pname == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Post Title.</div>";
}
else
{
if($pdetails == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Post Details.</div>";
}
else
{
if(strlen($pname) <3)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Post title Must Have at least 3 Characters.</div>";
}
else
{    
if(strlen($pname) >500)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Post Title is too large. Only 500 Characters Max.</div>";
}
else
{ 
$sql = "UPDATE `posts` SET `cat_id`='".$catid."', `title`='".$pname."', `description`='".$pdetails."', `video_link`='".$eurl."', `img`='".$img."' WHERE `id`='".$poid."'";


if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Post Updated Successfully.</div>";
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

$zsql = "SELECT * FROM `posts` WHERE `id` = '".$poid."' AND `admin_id` = '".$uid."' AND `post_manager_id` = '".$mid."'";
$zdata = mysqli_fetch_array(mysqli_query($con,$zsql));
    
    

$db->query($zsql);
if($db->num_rows() != 1)
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
}
else
{
 
    $dlsql = "DELETE FROM `posts` WHERE `id`='".$poid."' AND `admin_id` = '".$uid."'";
    if(mysqli_query($con,$dlsql))
    {
    if($zdata['img'] != "no-image.png")
    {
    unlink("post_images/".$zdata['img']."");
    }
$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Post Deleted Successfully.</div>";
    }

}
}

$title = $subdomain_data['title'];
if(isset($_REQUEST['catid']) && !empty($_REQUEST['catid']) && is_numeric($_REQUEST['catid']) && isset($_REQUEST['show']) && $_REQUEST['show'] == "catdata")
{
$cat_id = htmlentities(trim(addslashes($_REQUEST['catid'])));
$show = "catdata";
$title = $subdomain_data['title'];
$sql = "SELECT * FROM `posts` WHERE `admin_id` = '".$uid."' AND `cat_id` = '".$cat_id."'  AND `post_manager_id` = '".$mid."' order by `id` DESC";
$result = mysqli_query($con,$sql);
}
else
{
$sql = "SELECT * FROM `posts` WHERE `admin_id` = '".$uid."'  AND `post_manager_id` = '".$mid."' order by `id` DESC";
$result = mysqli_query($con,$sql);
}

$ctsql = "SELECT * FROM `cat` WHERE `manager_id` = '".$mid."' AND `manager_type` = 'post'";
$db->query($ctsql);
$ctnum = $db->num_rows();
?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Post of <?=$title;?> - <?=$var['app_name']; ?></title>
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

</head>

<body>

    <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->


  
  
  
  <main id="main" class="main">



    <div class="pagetitle">
      <h1>Posts of (<?=$title;?>)</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="post_manager.php?uhash=<?=session_id();?>">Post Manager</a></li>
          <li class="breadcrumb-item active">Posts of <span style="color: green;"><?=$title;?></span></li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

            
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                
      
    

    <section style="background-color: #d4f2fc;" class="section">
      
      
<button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#dataModal"> + Add New Post</button>
          
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
             +
              <a style="color: white;" href="add_cat.php?mid=<?=$mid;?>&type=post&sid=<?=$sid;?>&uhash=<?=session_id();?>">
              Add/Edit Categories (<?=$ctnum;?>) </a>
              </button>                            
          
          
<!-- Modal -->
<div class="modal fade" id="dataModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add New Post</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>" enctype="multipart/form-data">
                    
        
                 
                   Post Name :   
                   
                   <div class="input-group mb-6">
                      <input required="" value="<?php if(isset($_REQUEST['pname'])) {echo $pname; } ?>" min="3" maxlength="500" type="text" class="form-control" name="pname" placeholder="Enter Post Title Here" aria-label="Name" aria-describedby="basic-addon2">
                   
                    </div>
                    
                    <hr />
                    
                    Post Details :   
                   <textarea required="" maxlength="10000" name="pdetails" class="form-control" style="height: 200px;min-width: 100px;"><?php if(isset($_REQUEST['pdetails'])) {echo $pdetails; } ?></textarea>
                                     <hr />

                   Category Manager : 
                   (<a href="add_cat.php?mid=<?=$mid;?>&type=post&sid=<?=$sid;?>&uhash=<?=session_id();?>">
              Add/Edit Categories (<?=$ctnum;?>) </a>)
                   
                   <select name="catid" class="form-select">
                   <option value="">None</option>
            <?php
$cat_sql = "SELECT `id`,`cat_name` FROM `cat` WHERE `admin_id` = '".$uid."' AND `manager_id` = '".$mid."'  AND `manager_type` = 'post' order by `id` ASC";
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
                   
                   
                   
                   <hr />
                 
                  Youtube Video Link (optional):
                   
                   <div class="input-group mb-6">
                      <input id="video" min="3" maxlength="100" type="text" class="form-control" name="video" placeholder="https://www.youtube.com/watch?v=abcdefghilk" aria-label="Name" aria-describedby="basic-addon2">
                   
                    </div>
                    
                    
                  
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

               
<h5><b><span style="color: black;">Info: You can Add maximum <?=$plandata['posts_per_manager'];?> posts to this manager</span> 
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
    
           
          
          <div class="col-lg-12">

          
          <div class="card">
            <div style="border: 2px blue;" class="card-body">
              <h5 class="card-title"><b>(<?=$i;?>): </b> 
              <?=$info['title'];?></h5>

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                
                <?=$info['description'];?>
                
                
                <div class="carousel-inner">
                
        
                 <div align="center">
                <button type="button" class='btn btn-primary btn-sm primary btn-flat primary' data-toggle="modal" data-target="#data1Modal<?=$info['id'];?>">
                     <i class='fa fa-trash'></i> Edit</button>
                     
                     
                     <button type="button" class='btn btn-danger btn-sm delete btn-flat delete' data-toggle="modal" data-target="#data2Modal<?=$info['id'];?>">
                     <i class='fa fa-trash'></i> Delete</button>
                 
               (Posted: <?php
     echo ago($info['time_added']);
     ?>)
               </div>
              
                </div>
              </div><!-- End Slides only carousel-->

            </div>
          </div>


        </div>






         
          
<!-- Modal -->
<div class="modal fade" id="data1Modal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Post</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>" enctype="multipart/form-data">
                    
        
                 
                   Post Name :   
                   
                   <div class="input-group mb-6">
                      <input required="" value="<?=$info['title'];?>" min="3" maxlength="500" type="text" class="form-control" name="pname" placeholder="Enter Post Title Here" aria-label="Name" aria-describedby="basic-addon2">
                   
                    </div>
                    
                    <hr />
                    
                    Post Details :   
                   <textarea required="" maxlength="10000" name="pdetails" class="form-control" style="height: 200px;min-width: 100px;"><?=$info['description'];?></textarea>
                                     <hr />

                   Category Manager : <select name="catid" class="form-select">
<?php
$cat_sql = "SELECT `id`,`cat_name` FROM `cat` WHERE `admin_id` = '".$uid."' AND `manager_id` = '".$mid."'  AND `manager_type` = 'post' order by `id` ASC";
$cat_result = mysqli_query($con,$cat_sql);
while($cat_data = mysqli_fetch_array($cat_result))
{
?>
<option <?php if($info['cat_id'] == $cat_data['id']) { echo "selected='true'"; }?> value="<?=$cat_data['id'];?>"><?=$cat_data['cat_name'];?></option>

<?
}
?>
                   </select>  
                   
                   
                   
                   <hr />
                   
                   Image: <img src="post_images/<?=$info['img'];?>" width="200" height="200" />
                   <input name="img1" class="form-control" type="file" id="img1"/>
                   
                   
                   
                   <hr />
                 
                  Youtube Video Link (optional):
                   
                   <div class="input-group mb-6">
                      <input value="<?=$info['video_link'];?>" id="video" min="3" maxlength="100" type="text" class="form-control" name="video" aria-label="Name" aria-describedby="basic-addon2">
                   <input type="hidden" name="poid" value="<?=$info['id'];?>"  />
                    </div>
                    
                    
                  
                   <input type="hidden" name="uhash" value="<?=session_id();?>" />
                   <input type="hidden" name="mid" value="<?=$mid;?>" />
                  <input type="hidden" name="type" value="<?=$mtype;?>" />
                    
                   
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit1" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Update </button>
         </form>
      </div>
      
      
       
       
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
                    
        
                 <p align="center">Are you sure to Delete this Post?</p>
                   <h2 align="center" style="color: green;"><?=$info['title'];?></h2>
                   
                   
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

echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$prev."&mid=".$mid."&type=post&sid=".$sid."&catid=".$cat_id."&show=".$show."'>
&laquo; Previous</a></li>";

}
if($page >=2)
{
    $pback = $page-1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pback."&mid=".$mid."&type=post&sid=".$sid."&catid=".$cat_id."&show=".$show."'>".$pback."</a></li>";

}
echo "<li class='page-item active' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$page."&mid=".$mid."&type=post&sid=".$sid."&catid=".$cat_id."&show=".$show."'>".$page."</a></li>";


if($page < $last)
{
    $pnext = $page+1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pnext."&mid=".$mid."&type=post&sid=".$sid."&catid=".$cat_id."&show=".$show."'>".$pnext."</a></li>";

}


echo "<li class='page-item disabled'><a class='page-link' href=''>of</a></li>";
echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$last."&mid=".$mid."&type=post&sid=".$sid."&catid=".$cat_id."&show=".$show."'>".$last."</a></li>";

if($page == $last)
{
}
else
{
$next = $page+1;
echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$next."&mid=".$mid."&type=post&sid=".$sid."&catid=".$cat_id."&show=".$show."'>
Next &raquo;</a></li>";
}
}
else
{
echo "<div class='error' align='center'><b>No Post Added.
<button type='button' class='btn btn-primary btn-sm edit btn-flat' data-toggle='modal' data-target='#dataModal'> + Add New Post Now</button>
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



</body>

</html>