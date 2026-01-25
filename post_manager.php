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
$page = isset($page) ? $page : '1';
$last = isset($last) ? $last : '1';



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







/*
if(isset($_POST['submit']))
{
$pmname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pmname'])))));


if($pmname == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Name of Post Manager</div>";
}
else
{
if(strlen($pmname) <2 || strlen($pmname) >60)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Post Manager Name Must Have minimum 2 and maximum 60 Characters.</div>";
}
else
{
 if (preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $_POST['pmname']))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Invalid Post Manager Name.</div>";
}
else
{     
$sql = "SELECT * FROM `data_manager` WHERE `admin_id` = '".$uid."' AND `manager_type` = 'post'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken >=$plandata['pm'])
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Only ".$plandata['pm']." Post Manager allowed for this account.
You can upgrade your plan anytime from Dashboard
</div>";
}
else
{
$sql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$db->query($sql);



if($db->num_rows() == 1)
{
$tsp = time();
$results = $db->fetch_array();


$sql = "INSERT INTO data_manager(admin_id,site_id,title,manager_type,time_added,locked,tag,is_visible,is_deleted) 
VALUES('".$uid."','','".$pmname."','post','".$tsp."','no','".$pmname."','yes','no')";



if(mysqli_query($con,$sql))
{

$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
New Post Manager Created Successfully.</div>";
}
else
{
$msg = "<div align='center' style='border: 3px solid red;margin:10px;padding:10px;'  
class='error'>Invalid Details. Contact Admin From HomePage</div>";
}
}
}
}
}
}
}
*/



if(isset($_POST['submit1']))
{
$pmname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pmname'])))));
$pmid =  htmlentities(trim(addslashes($_REQUEST['pmid'])));

if($pmid == "" || !is_numeric($pmid))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request</div>";
}
else
{
    
if($pmname == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Name of Post Manager</div>";
}
else
{
if(strlen($pmname) <2 || strlen($pmname) >60)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Post Manager Name Must Have minimum 2 and maximum 60 Characters.</div>";
}
else
{
if (preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬]/', $_POST['pmname']))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Invalid Post Manager Name.</div>";
}
else
{    
$sql = "SELECT `id` FROM `data_manager` WHERE `id` = '".$pmid."' AND `admin_id` = '".$uid."' AND `manager_type` = 'post'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken !=1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request.</div>";
}
else
{
    
    
$sql = "SELECT `id` FROM `web_admin` WHERE `id` = '".$uid."'";
$db->query($sql);



if($db->num_rows() == 1)
{

$sql = "UPDATE `data_manager` SET `title`='".$pmname."' WHERE `id`='".$pmid."' AND `admin_id`='".$uid."' AND `manager_type` = 'post'";
if(mysqli_query($con,$sql))
{

$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Post Manager Name Updated Successfully.</div>";

}
else
{
$msg = "<div align='center' style='border: 3px solid red;margin:10px;padding:10px;'  
class='error'>Invalid Details. Contact Admin From HomePage</div>";
}
}
}
}
}
}
}
}












if(isset($_REQUEST['pmid']) && is_numeric($_REQUEST['pmid']) && isset($_REQUEST['do']) && $_REQUEST['do'] == "delete")
{
$pmid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_REQUEST['pmid'])))));

$sql = "SELECT * FROM `data_manager` WHERE `id` = '".$pmid."' AND `admin_id` = '".$uid."' AND `manager_type` = 'post'";
$db->query($sql);
$sdomain_taken = $db->num_rows();


$data = mysqli_fetch_array(mysqli_query($con,$sql));

if($data['locked']=="yes")
{
    $msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: lightgreen;' align='center'>
This is Default Post Manager. This is locked and Can't delete.Only deleted when you delete your account/website.</div>";
}
else
{
if($sdomain_taken ==1)
{

$zsql = "SELECT * FROM `posts` WHERE `admin_id` = '".$uid."' AND `post_manager_id` = '".$pmid."'";
$zresult = mysqli_query($con,$zsql);
while($zdata = mysqli_fetch_array($zresult))
{
    if($zdata['img'] != "no-image.png")
    {
    unlink("post_images/".$zdata['img']."");
    }
    
}
$sql = "DELETE FROM `posts` WHERE `admin_id` = '".$uid."' AND `post_manager_id` = '".$pmid."'";
mysqli_query($con,$sql);




$sql = "DELETE FROM `data_manager` WHERE `id` = '".$pmid."' AND `admin_id` = '".$uid."' AND `manager_type` = 'post'";
mysqli_query($con,$sql);
$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Post Manager Deleted Successfully. Post inside this Post manager are also deleted.</div>";

}
else
{
$msg = "<div align='center' style='border: 3px solid red;margin:10px;padding:10px;'  
class='error'>Error in Delete Request.</div>";
}
}
}




$sql = "SELECT * FROM `data_manager` WHERE `admin_id` = '".$uid."' AND `manager_type` = 'post' order by `id` DESC";

?>




<!DOCTYPE html>
<html lang="en">

<head>
<script src="assets/js/jquery-1.9.1.js"></script>


  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Post Manager - <?=$var['app_name']; ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">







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
      <h1>My Post Manager</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item active">My Post Manager</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

            
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                
      
    

    <section style="background-color: #d4f2fc;" class="section">
      
<!--<button type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#dataModal"> + Add New Post Manager</button>-->


<a href="sites.php?uhash=<?=session_id();?>"><button type="button" class='btn btn-primary btn-sm edit btn-flat'>Edit Html</button></a>
                            

                             
          
          
<!--
<div class="modal fade" id="dataModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add New Post Manager</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 
                   Post Manager Name :   
                   
                   <div class="input-group mb-6">
                      <input min="2" maxlength="60" type="text" class="form-control" name="pmname" placeholder="Enter Name Here" aria-label="Name" aria-describedby="basic-addon2">
                      
                     
                    
                    </div>
                    
                  
                   <input type="hidden" name="uhash" value="<?=session_id();?>" />
                  
                    
                   
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Add </button>
         </form>
      </div>
      
      
       
       
    </div>
  </div>
</div>
 -->


     
     <hr /> 
     
<div align="center" class="col-lg-12">
<div class="row">

<!-- Sales Card -->
            <div class="col-xxl-12 col-md-12">
              <div style="margin: 0px; padding: 30px; border: 2px solid black; background: lightyellow;color: green;font-weight: bold;" class="card info-card sales-card">

               
<h5><b><span style="color: black;">Info: With the help of post manager, you can show blogs on your website. (Theme should have blogs option.)</span> </b></h5>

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

$page_rows = 10;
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

$ctsql = "SELECT * FROM `cat` WHERE `manager_id` = '".$info['id']."' AND `manager_type` = 'post'";
$db->query($ctsql);
$ctnum = $db->num_rows();

$ctsql = "SELECT * FROM `posts` WHERE `admin_id` = '".$uid."' AND `post_manager_id` = '".$info['id']."'";
$db->query($ctsql);
$postnum = $db->num_rows();
?>
    
           
          
          <div class="col-lg-6">

          
          <div class="card">
            <div align="center" style="border: 2px blue;" class="card-body">
              <h6 class="card-title">
            <i class="bi bi-folder"></i> 
            
            <a href="post_details.php?mid=<?=$info['id'];?>&type=post&sid=<?=$info['site_id'];?>&uhash=<?=session_id();?>">
            <?=$info['title'];?> </a> (Folder ID: <?=$info['id'];?>)</h6>
               (Created: <?php echo ago($info['time_added']);?>)

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
               
                 <div align="center">
               
                  
                      
              <button style="margin-top: 5px;" type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              <a style="color: white;" href="post_details.php?mid=<?=$info['id'];?>&type=post&sid=<?=$info['site_id'];?>&uhash=<?=session_id();?>">
              Posts/Blogs (<?=$postnum;?>) </a>
              </button>
              
                  
                      
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              <a style="color: white;" href="add_cat.php?mid=<?=$info['id'];?>&type=post&sid=<?=$info['site_id'];?>&uhash=<?=session_id();?>">
              Categories (<?=$ctnum;?>) </a>
              </button>
              
              
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data1Modal<?=$info['id'];?>">
              Rename</button>
                             

              
                 <button style="margin-top: 5px;" type="button" class='btn btn-danger btn-sm edit btn-flat' data-toggle="modal" data-target="#data3Modal<?=$info['id'];?>">
              Delete</button>
              
                     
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
        <h5 class="modal-title" id="exampleModalLabel">Change Name</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 
                   Post Manager Name :   
                   
                   <div class="input-group mb-3">
                      <input value="<?=$info['title'];?>" min="3" maxlength="60" id="<?=$info['id'];?>" type="text" class="form-control" name="pmname" aria-label="Name" aria-describedby="basic-addon2">
                      
                     
                    </div>
                   
          
                   <input type="hidden" name="uhash" value="<?=session_id();?>" />
              <input type="hidden" name="pmid" value="<?=$info['id'];?>" />
                   <input type="hidden" name="sid" value="<?=$info['site_id'];?>" />
                    
                   
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit1" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Change</button>
         </form>
      </div>
      
      
       
       
    </div>
  </div>
</div>
        
          
<!-- Modal -->
<div class="modal fade" id="data3Modal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delete This Post Manager</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="delete" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 <p align="center">Are you sure to Delete this Post Manager? All Posts and Categories of this will also be deleted.
                 This action can not be undo.</p>
                   <h2 align="center" style="color: green;"><?=$info['title'];?></h2>
                   
                   <input type="hidden" name="pmid" value="<?=$info['id'];?>" />
                    <input type="hidden" name="sid" value="<?=$info['site_id'];?>"/>
                     <input type="hidden" name="do" value="delete"/>
                     <input type="hidden" name="uhash" value="<?=session_id();?>"/>
                                       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Delete</button>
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

echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$prev."'>
&laquo; Previous</a></li>";

}
if($page >=2)
{
    $pback = $page-1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pback."'>".$pback."</a></li>";

}
echo "<li class='page-item active' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$page."'>".$page."</a></li>";


if($page < $last)
{
    $pnext = $page+1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pnext."'>".$pnext."</a></li>";

}


echo "<li class='page-item disabled'><a class='page-link' href=''>of</a></li>";
echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$last."'>".$last."</a></li>";

if($page == $last)
{
}
else
{
$next = $page+1;
echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$next."'>
Next &raquo;</a></li>";
}
}
else
{
echo "<div class='error' align='center'><b>No Post Manager Created by You.
<button type='button' class='btn btn-primary btn-sm edit btn-flat' data-toggle='modal' data-target='#dataModal'> + Create New Post Manager</button>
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

<script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous"></script>
  

</body>

</html>