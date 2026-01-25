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




if(isset($_REQUEST['mid']) && is_numeric($_REQUEST['mid']) && isset($_REQUEST['type']))
{
$mid =  htmlentities(trim(addslashes($_REQUEST['mid'])));
$mtype = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes(strtolower($_REQUEST['type']))))));



if($mtype == 'image')
{
    $title = "Image Manager";
}
elseif($mtype == 'post')
{
    $title = "Post Manager";
}
elseif($mtype == 'product')
{
    $title = "Product Manager";
}
elseif($mtype == 'zip')
{
    $tbl = "zip_manager";
}
elseif($mtype == 'file')
{
    $tbl = "file_manager";
}
else
{
header("location: cpanel.php?uhash=".session_id()."");
exit;
}


$subdomain_sql = "SELECT * FROM `data_manager` WHERE `id` = '".$mid."' AND `admin_id` = '".$uid."' AND `manager_type` = '".$mtype."'";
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





if(isset($_POST['submit']))
{
$pmname = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pmname'])))));


if($pmname == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Category Name</div>";
}
else
{
if(strlen($pmname) <2 || strlen($pmname) >60)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Name Must Have minimum 2 and maximum 60 Characters.</div>";
}
else
{
 if (preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $_POST['pmname']))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Invalid Name.</div>";
}
else
{     
$sql = "SELECT * FROM `data_manager` WHERE `admin_id` = '".$uid."'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken >=40)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Only 40 Category are allowed for every Manager.</div>";
}
else
{
$sql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$db->query($sql);



if($db->num_rows() == 1)
{
$tsp = time();
$results = $db->fetch_array();


$sql = "INSERT INTO cat(admin_id,site_id,manager_id,manager_type,cat_name,time_added,tag,is_visible,is_deleted) 
VALUES('".$uid."','".$sid."','".$mid."','".$mtype."','".$pmname."','".$tsp."','".$pmname."','yes','no')";



if(mysqli_query($con,$sql))
{

$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Added Successfully.</div>";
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
Please Enter Name</div>";
}
else
{
if(strlen($pmname) <2 || strlen($pmname) >60)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Name Must Have minimum 2 and maximum 60 Characters.</div>";
}
else
{
if (preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $_POST['pmname']))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Invalid Name.</div>";
}
else
{    
$sql = "SELECT * FROM `cat` WHERE `id` = '".$pmid."' AND `admin_id` = '".$uid."' AND `manager_id` = '".$mid."' AND `manager_type` = '".$mtype."'";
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

$sql = "UPDATE `cat` SET `cat_name`='".$pmname."' WHERE `id`='".$pmid."' AND `admin_id`='".$uid."'";
if(mysqli_query($con,$sql))
{

$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Name Updated Successfully.</div>";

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

$sql = "SELECT * FROM `cat` WHERE `id` = '".$pmid."' AND `admin_id` = '".$uid."' AND `manager_id` = '".$mid."' AND `manager_type` = '".$mtype."'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken ==1)
{

//$sql = "DELETE FROM `` WHERE `admin_id` = '".$uid."' AND `post_manager_id` = '".$pmid."'";
//mysqli_query($con,$sql);




$sql = "DELETE FROM `cat` WHERE `id` = '".$pmid."' AND `admin_id` = '".$uid."'";
mysqli_query($con,$sql);
$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Deleted Successfully. Data of this category is also deleted.</div>";

}
else
{
$msg = "<div align='center' style='border: 3px solid red;margin:10px;padding:10px;'  
class='error'>Error in Delete Request.</div>";
}
}




$sql = "SELECT * FROM `cat` WHERE `admin_id` = '".$uid."' AND `manager_id` = '".$mid."' AND `manager_type` = '".$mtype."' order by `id` DESC";



$ctsql = "SELECT * FROM `posts` WHERE `admin_id` = '".$uid."' AND `post_manager_id` = '".$mid."'";
$db->query($ctsql);
$postnum = $db->num_rows();

$ctsql = "SELECT * FROM `images` WHERE `admin_id` = '".$uid."' AND `img_manager_id` = '".$mid."'";
$db->query($ctsql);
$imgnum = $db->num_rows();



?>




<!DOCTYPE html>
<html lang="en">

<head>
<script src="assets/js/jquery-1.9.1.js"></script>


  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Add/Edit Categories - <?=$var['app_name']; ?></title>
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
      <h1>Categories of <?$title;?> - <?=$subdomain_data['title'];?></h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item active">Categories of <?$title;?> - <?=$subdomain_data['title'];?></li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

            
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                
      
    

    <section style="background-color: #d4f2fc;" class="section">
      
<button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#dataModal"> + Add New Category</button>
                             
         <?php
         if($mtype =="post")
         {
         ?>
              <button style="margin-top: 5px;" type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal">
              +
              <a style="color: white;" href="post_details.php?mid=<?=$mid;?>&type=post&sid=<?=$sid;?>&uhash=<?=session_id();?>">
              Add/Edit Posts (<?=$postnum;?>) </a>
              </button>
           <?php 
           }  
           ?>               
          
                      
         <?php
         if($mtype =="image")
         {
         ?>
              <button style="margin-top: 5px;" type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal">
              +
              <a style="color: white;" href="idetails.php?mid=<?=$mid;?>&type=image&sid=<?=$sid;?>&uhash=<?=session_id();?>">
              Image Files (<?=$imgnum;?>) </a>
              </button>
           <?php 
           }  
           ?>               
          
<!-- Modal -->
<div class="modal fade" id="dataModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add New Category</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 
                   Category Name :   
                   
                   <div class="input-group mb-6">
                      <input min="2" maxlength="60" type="text" class="form-control" name="pmname" placeholder="Enter Name Here" aria-label="Name" aria-describedby="basic-addon2">
                      
                     
                    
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

$page_rows = 40;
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
    
           
          
          <div class="col-lg-4">

          
          <div class="card">
            <div align="center" style="border: 2px blue;" class="card-body">
              <h6 class="card-title">
              <i class="bi bi-card-list"></i>
                                  
         <?php
         if($mtype =="post")
         {
         ?> 
              <a href="post_details.php?mid=<?=$mid;?>&type=post&sid=<?=$sid;?>&catid=<?=$info['id'];?>&show=catdata&uhash=<?=session_id();?>">
              <?=$info['cat_name'];?> </a>
          <?php
          }
          elseif($mtype =="image")
         {
         ?> 
              <a href="idetails.php?mid=<?=$mid;?>&type=image&sid=<?=$sid;?>&catid=<?=$info['id'];?>&show=catdata&uhash=<?=session_id();?>">
              <?=$info['cat_name'];?> </a>
          <?php
          }
          else { ?> <?=$info['cat_name'];?>    
              <?php } ?>
         
              
              </h6>
               (Created: <?php echo ago($info['time_added']);?>)

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
               
                 <div align="center">
               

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
                    
        
                 
                   Category Name :   
                   
                   <div class="input-group mb-3">
                      <input value="<?=$info['cat_name'];?>" min="3" maxlength="60" id="<?=$info['id'];?>" type="text" class="form-control" name="pmname" aria-label="Name" aria-describedby="basic-addon2">
                        <input type="hidden" name="mid" value="<?=$mid;?>" />
                  <input type="hidden" name="type" value="<?=$mtype;?>" />
                     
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
        <h5 class="modal-title" id="exampleModalLabel">Delete This Category</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="delete" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 <p align="center">Are you sure to Delete this Category? All Data of this Category will also be deleted.
                 This action can not be undo.</p>
                   <h2 align="center" style="color: green;"><?=$info['cat_name'];?></h2>
                     <input type="hidden" name="mid" value="<?=$mid;?>" />
                  <input type="hidden" name="type" value="<?=$mtype;?>" />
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

echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$prev."&mid=".$mid."&type=".$mtype."'>
&laquo; Previous</a></li>";

}
if($page >=2)
{
    $pback = $page-1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pback."&mid=".$mid."&type=".$mtype."'>".$pback."</a></li>";

}
echo "<li class='page-item active' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$page."&mid=".$mid."&type=".$mtype."'>".$page."</a></li>";


if($page < $last)
{
    $pnext = $page+1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pnext."&mid=".$mid."&type=".$mtype."'>".$pnext."</a></li>";

}


echo "<li class='page-item disabled'><a class='page-link' href=''>of</a></li>";
echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$last."&mid=".$mid."&type=".$mtype."'>".$last."</a></li>";

if($page == $last)
{
}
else
{
$next = $page+1;
echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$next."&mid=".$mid."&type=".$mtype."'>
Next &raquo;</a></li>";
}
}
else
{
echo "<div class='error' align='center'><b>No Category added by You.
<button type='button' class='btn btn-primary btn-sm edit btn-flat' data-toggle='modal' data-target='#dataModal'> + Add New Category Now</button>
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