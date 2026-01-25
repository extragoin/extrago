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
$description = isset($description) ? $description : '';

if(!isset($page))
{
    $page = 1;
}

if(!isset($last))
{
    $last = 1;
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

$subdomain_sql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";
$subdomain_data = mysqli_fetch_array(mysqli_query($con,$subdomain_sql));
$db->query($subdomain_sql);
if($db->num_rows() != 1)
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
}



if(isset($_REQUEST['pid']) && is_numeric($_REQUEST['pid']))
{
    $pid =  htmlentities(trim(addslashes($_REQUEST['pid'])));
}
else
{
header("location: index.php");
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



if(isset($_POST['submit']))
{
$pid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pid'])))));
$sid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['sid'])))));
$cid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['cid'])))));
$serial = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['serial'])))));
$description = $con -> real_escape_string(htmlspecialchars($_POST['description']));


if($description == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter some data in important fields.</div>";
}
else
{

$page_sql = "SELECT * FROM `site_data` WHERE `id` = '".$cid."' AND `admin_id` = '".$uid."' AND `site_id` = '".$sid."' AND `page_id` = '".$pid."'";
$db->query($page_sql);
if($db->num_rows() != 1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request.</div>";
}
else
{
$sql = "UPDATE `site_data` SET `serial`='".$serial."', `data_code`='".$description."' WHERE `id`='".$cid."'";


if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>HTML Data Updated</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Update Request</div>";}
}
}
}







if(isset($_REQUEST['cid']) && isset($_REQUEST['pid']) && isset($_REQUEST['do']) && $_REQUEST['do'] == "delete")
{
$cid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_REQUEST['cid'])))));
$pid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_REQUEST['pid'])))));
$sid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_REQUEST['sid'])))));

$page_sql = "SELECT * FROM `site_data` WHERE `id` = '".$cid."' AND `admin_id` = '".$uid."' AND `site_id` = '".$sid."' AND `page_id` = '".$pid."'";
$db->query($page_sql);
if($db->num_rows() != 1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request.</div>";
}
else
{
    $dlsql = "DELETE FROM `site_data` WHERE `id`='".$cid."'";
    if(mysqli_query($con,$dlsql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Deleted</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Delete Request</div>";
}
}
}

$max_sql = "SELECT MAX(serial) AS max FROM `site_data` WHERE `admin_id` = '".$uid."' AND `site_id` = '".$sid."' AND `page_id` = '".$pid."'";
$max_data = mysqli_fetch_array(mysqli_query($con,$max_sql));
$max_id = $max_data['max'];
if(empty($max_id))
{
    $max_id = 1;
}

$serial = $max_id+1;



if(isset($_POST['submit2']))
{
$pid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['pid'])))));
$sid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['sid'])))));
$description = $con -> real_escape_string(htmlspecialchars($_POST['description']));


if($description == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter some data in important fields.</div>";
}
else
{

$page_sql = "SELECT * FROM `pages` WHERE `id` = '".$pid."' AND `admin_id` = '".$uid."' AND `site_id` = '".$sid."'";
$db->query($page_sql);
if($db->num_rows() != 1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request.</div>";
}
else
{

$sql = "SELECT * FROM `site_data` WHERE `admin_id` = '".$uid."' AND `site_id` = '".$sid."' AND `page_id` = '".$pid."'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken >=5)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Only 5 html codes per Page are allowed.</div>";
}
else
{
$sql = "INSERT INTO site_data(admin_id,site_id,page_id,css_name,serial,data_title,data_code,data_type,time_added,visible_for,join_back,is_deleted)
 VALUES('".$uid."','".$sid."','".$pid."','','".$serial."','code','".$description."','code','".time()."','all','','no')";


if(mysqli_query($con,$sql))
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>HTML Data Added.</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in this Request</div>";}
}
}
}
}



$sql = "SELECT * FROM `site_data` WHERE `admin_id` = '".$uid."' AND `site_id` = '".$sid."' AND `page_id` = '".$pid."' order by `serial` ASC";
$result = mysqli_query($con,$sql);

?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>HTML of Page</title>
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
      <h1>Edit HTML of Page</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="sites.php?uhash=<?=session_id();?>">Websites</a></li>
          <li class="breadcrumb-item"><a href="edit_pages.php?uhash=<?=session_id();?>&sid=<?=$sid;?>">Pages</a></li>
          <li class="breadcrumb-item active">HTML of Page  </li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

            
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                
      
    

    <section class="section">
      
      
    <button type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data2Modal"> + Add New HTML Code</button>
        
 
<!-- Modal -->
<div class="modal fade" id="data2Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add HTML Code</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                   
                   
                   Code Serial Number:   
                   <input disabled="true" style="min-width: 100px;" class="form-control" type="number" name="serial" value="<?=$serial;?>"/> 
                   <hr />
                    
        
                 <input type="hidden" name="pid" value="<?=$pid;?>"/>
                    <input type="hidden" name="sid" value="<?=$sid;?>"/>
                    <input type="hidden" name="uhash" value="<?=session_id();?>"/>
                    
                    
                    Full html Code :   
                   <textarea name="description" class="form-control" style="height: 150px;min-width: 100px;"><?=base64_decode($description);?></textarea>
                                     <hr />
                   
                   
                    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit2" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Add</button>
         </form>
      </div>
      
      
       
       
    </div>
  </div>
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
$usersql = "SELECT * FROM `web_admin` WHERE `id` = '".$info['admin_id']."'";
$userdata = mysqli_fetch_array(mysqli_query($con,$usersql));
$sitesql = "SELECT * FROM `sdomain` WHERE `id` = '".$info['site_id']."'";
$sitedata = mysqli_fetch_array(mysqli_query($con,$sitesql));
$pagesql = "SELECT * FROM `pages` WHERE `id` = '".$info['page_id']."'";
$pagedata = mysqli_fetch_array(mysqli_query($con,$pagesql));
?>
    
<!-- Include CodeMirror CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.js"></script>

<!-- Include HTML mode -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/htmlmixed/htmlmixed.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/xml/xml.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/javascript/javascript.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/css/css.min.js"></script>

          
          <div style="border: 1px solid black;" class="col-lg-12">

          
          <div class="card">
            <div style="border: 2px blue;" class="card-body">
              <h5 class="card-title"> HTML Code ID: <?=$info['id'];?></h5>

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                <b> 
                Page : <?=$pagedata['page_title'];?><br />
             Code Serial : <?=$info['serial'];?><br />
                  </b>
                  
                 <span style="color: red;"><b> Code : </b></span><br />
                   <span style="color: green;">
                       
                 <form action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>" method="post" onsubmit="beforeSubmit()">
                  <!-- Your Editor Textarea -->
<textarea id="html-editor" name="description" style="height: 400px;">
    <?=$info['data_code'];?>
</textarea>

        
                 <input type="hidden" name="pid" value="<?=$info['page_id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$info['site_id'];?>"/>
                    <input type="hidden" name="cid" value="<?=$info['id'];?>"/>
                    <input type="hidden" name="uhash" value="<?=session_id();?>"/>
                    

<div id="code-container" style="border:1px solid #ccc;"></div>

  <br>
  <button name="submit" type="submit" class="btn btn-primary">Save</button>
</form>
                  
                  
                  
                  </span>
                  <br />
                
                 <div align="center">
               
               <button type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data1Modal<?=$info['id'];?>">
              <i class='fa fa-edit'></i> Edit as Plain Text</button>
                 
                 
                     <button type="button" class='btn btn-danger btn-sm delete btn-flat delete' data-toggle="modal" data-target="#dataModal<?=$info['id'];?>">
                     <i class='fa fa-trash'></i> Delete</button>
                 
               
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
        <h5 class="modal-title" id="exampleModalLabel">Edit Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                   
                   
                   Code Serial :   
                   <input style="min-width: 100px;" class="form-control" type="number" name="serial" value="<?=$info['serial'];?>"/> 
                   <hr />
                    
        
                 <input type="hidden" name="pid" value="<?=$info['page_id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$info['site_id'];?>"/>
                    <input type="hidden" name="cid" value="<?=$info['id'];?>"/>
                    <input type="hidden" name="uhash" value="<?=session_id();?>"/>
                    <hr />
                    
                    Full Code :   
                   <textarea name="description" class="form-control" style="height: 150px;min-width: 100px;"><?=$info['data_code'];?></textarea>
                                     <hr />
                   
                   
                    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Update</button>
         </form>
      </div>
      
      
       
       
    </div>
  </div>
</div>







          
          
<!-- Modal -->
<div class="modal fade" id="dataModal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delete Code</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="get" name="delete" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 <p align="center">Are you sure to Delete this Code?</p>
                   <h2 align="center" style="color: green;">
                   ID: <?=$info['id'];?> - <?=$info['data_title'];?><br />
                   Page: <?=$pagedata['page_title'];?>
                   
                   </h2>
                   
                   <p align='center'>(<?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?>)</p>
                  
                 <input type="hidden" name="pid" value="<?=$info['page_id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$info['site_id'];?>"/>
                    <input type="hidden" name="cid" value="<?=$info['id'];?>"/>
                    
           <input type="hidden" name="do" value="delete"/>
                      <input type="hidden" name="uhash" value="<?=session_id();?>"/>
                                       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit1" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Delete</button>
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

echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$prev."&sid=".$sid."&pid=".$pid."'>
&laquo; Previous</a></li>";

}
if($page >=2)
{
    $pback = $page-1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pback."&sid=".$sid."&pid=".$pid."'>".$pback."</a></li>";

}
echo "<li class='page-item active' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$page."&sid=".$sid."&pid=".$pid."'>".$page."</a></li>";


if($page < $last)
{
    $pnext = $page+1;
    echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$pnext."&sid=".$sid."&pid=".$pid."'>".$pnext."</a></li>";

}


echo "<li class='page-item disabled'><a class='page-link' href=''>of</a></li>";
echo "<li class='page-item' aria-current='page'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$last."&sid=".$sid."&pid=".$pid."'>".$last."</a></li>";

if($page == $last)
{
}
else
{
$next = $page+1;
echo "<li class='page-item'><a class='page-link' href='".htmlspecialchars($_SERVER['PHP_SELF'])."?uhash=".session_id()."&seepage=".$next."&sid=".$sid."&pid=".$pid."'>
Next &raquo;</a></li>";
}
}
else
{
echo "<div class='error' align='center'><b>No HTML Code/Tag inserted by you for this page.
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

<!-- Init CodeMirror -->
<script>
  var editor = CodeMirror.fromTextArea(document.getElementById("html-editor"), {
    lineNumbers: true,
    mode: "htmlmixed",
    theme: "default", // or try "monokai", "dracula", etc.
    lineWrapping: true,
    matchBrackets: true,
    autoCloseTags: true
  });
</script>


</body>

</html>