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


if($_GET['msg'] ==1)
{
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Theme Installed Successfully</div>";
}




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




$max_sql = "SELECT MAX(page_custom_id) AS max FROM `pages` WHERE `admin_id` = '".$uid."' AND `site_id` = '".$sid."'";
$max_data = mysqli_fetch_array(mysqli_query($con,$max_sql));
$max_id = $max_data['max'];
if(empty($max_id))
{
    $max_id = 1;
}

$maxid1 = $max_id+1;


if (isset($_POST['submit'])) {

    // sanitize input (trim + lowercase for ptype)
    $pid      = isset($_POST['pid']) ? intval($_POST['pid']) : 0;
    $pname    = trim($_POST['pname'] ?? '');
    $ptype    = strtolower(trim($_POST['ptype'] ?? ''));
    $header   = trim($_POST['header'] ?? '');
    $footer   = trim($_POST['footer'] ?? '');
    $head     = trim($_POST['head'] ?? '');
    $foot     = trim($_POST['foot'] ?? '');
    $headcode = $_POST['headcode'] ?? '';
    $footcode = $_POST['footcode'] ?? '';

    // -------- BASIC VALIDATION --------
    if ($pname === '') {
        $msg = "<div class='error' style='border:3px solid red;margin:10px;padding:10px;text-align:center'>Please Enter Page Title.</div>";
    }
    elseif ($pid <= 0) {
        $msg = "<div class='error' style='border:3px solid red;margin:10px;padding:10px;text-align:center'>Invalid Request.</div>";
    }
    else {

        // -------- CHECK IF PAGE EXISTS FOR THIS USER/SITE --------
        $page_sql = "SELECT id FROM pages WHERE id=? AND admin_id=? AND site_id=? LIMIT 1";
        $stmt = $con->prepare($page_sql);
        $stmt->bind_param("iii", $pid, $uid, $sid);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows !== 1) {
            $msg = "<div class='error' style='border:3px solid red;margin:10px;padding:10px;text-align:center'>Invalid Request.</div>";
        } else {

            // -------- REGEX VALIDATION --------
            $pattern_name   = '/^[a-zA-Z0-9\s._-]+$/';
            $pattern_type   = '/^[a-z0-9._-]+$/';
            $pattern_header = '/^[a-zA-Z0-9\s._-]*$/'; // allow empty
            $pattern_footer = '/^[a-zA-Z0-9\s._-]*$/'; // allow empty

            if (!preg_match($pattern_name, $pname) || 
                !preg_match($pattern_type, $ptype) || 
                !preg_match($pattern_header, $header) || 
                !preg_match($pattern_footer, $footer)) {
                
                $msg = "<div class='error' style='border:3px solid red;margin:10px;padding:10px;text-align:center'>Invalid Page Name or Type.</div>";
            } else {

                // -------- CHECK IF page_type ALREADY EXISTS --------
                $check_sql = "SELECT id FROM pages WHERE page_type=? AND admin_id=? AND site_id=? AND id<>? LIMIT 1";
                $stmt = $con->prepare($check_sql);
                $stmt->bind_param("siii", $ptype, $uid, $sid, $pid);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows > 0) {
                    $msg = "<div class='error' style='border:3px solid red;margin:10px;padding:10px;text-align:center'>Page type already exists.</div>";
                } else {

                    // -------- UPDATE PAGE --------
                    $update_sql = "UPDATE pages SET
                        page_title=?,
                        page_type=?,
                        allow_header=?,
                        allow_footer=?,
                        custom_head_code=?,
                        custom_foot_code=?,
                        default_head_enable=?,
                        default_foot_enable=?
                        WHERE id=?";

                    $stmt = $con->prepare($update_sql);
                    $stmt->bind_param(
                        "ssssssssi",
                        $pname,
                        $ptype,
                        $header,
                        $footer,
                        $headcode,
                        $footcode,
                        $head,
                        $foot,
                        $pid
                    );

                    if ($stmt->execute()) {
                        $msg = "<div class='ok' style='border:3px solid black;color:white;background:green;margin:10px;padding:10px;text-align:center'>Data Updated Successfully</div>";
                    } else {
                        $msg = "<div class='error' style='border:3px solid black;color:white;background:red;margin:10px;padding:10px;text-align:center'>Error in Update Request</div>";
                    }

                } // end page_type check
            } // end regex check
        } // end page exists check
    } // end basic validation
} // end submit check


if(isset($_REQUEST['sid']) && isset($_REQUEST['pid']) && isset($_REQUEST['do']) && $_REQUEST['do'] == "delete")
{
$pid = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_REQUEST['pid'])))));




if(!is_numeric($pid))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request.</div>";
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
$dlsql = "DELETE FROM `pages` WHERE `id`='".$pid."'";
if(mysqli_query($con,$dlsql))
{
$sql = "DELETE FROM `site_data` WHERE `page_id` = '".$pid."'";
mysqli_query($con,$sql);
$msg = "<div style='border: 3px solid black;color:white;background:green;margin:10px;padding:10px;' class='ok' align='center'>Data Deleted</div>";
}
else
{
$msg = "<div style='border: 3px solid black;color:white;background:red;margin:10px;padding:10px;' class='error' align='center'>Error in Delete Request</div>";
}
}
}
}



if (isset($_POST['submit2'])) {

    $ptitle = trim($_POST['ptitle'] ?? '');
    $ptype  = strtolower(trim($_POST['ptype'] ?? ''));
    $hallow = trim($_POST['hallow'] ?? '');
    $fallow = trim($_POST['fallow'] ?? '');

    if ($ptitle === '' || $ptype === '' || $hallow === '' || $fallow === '') {
        $msg = "<div class='error'>Please enter all required details.</div>";
    }

    // same rule as AJAX
    elseif (!preg_match('/^[a-z0-9._-]+$/', $ptype)) {
        $msg = "<div class='error'>Invalid Page Name</div>";
    }

    else {

        // plan limit check
        $sql = "SELECT COUNT(*) AS total FROM pages WHERE site_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $sid);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result['total'] >= $plandata['pages_per_site']) {
            $msg = "<div class='error'>Only {$plandata['pages_per_site']} pages allowed.</div>";
        }

        else {

            // unique page_type check
            $sql = "SELECT id FROM pages 
                    WHERE admin_id = ? AND site_id = ? AND page_type = ? 
                    LIMIT 1";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("iis", $uid, $sid, $ptype);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $msg = "<div class='error'>Page <b>{$ptype}</b> already exists.</div>";
            }

            else {

                // insert
                $sql = "INSERT INTO pages
                (admin_id, site_id, page_title, page_type, html, visible_url,
                 page_custom_id, allow_header, allow_footer, locked, is_published, is_deleted)
                VALUES (?, ?, ?, ?, '', ?, ?, ?, ?, 'no', 'yes', 'no')";

                $visible = "linked_" . $maxid1;

                $stmt = $con->prepare($sql);
                $stmt->bind_param(
                    "iisssiss",
                    $uid,
                    $sid,
                    $ptitle,
                    $ptype,
                    $visible,
                    $maxid1,
                    $hallow,
                    $fallow
                );

                if ($stmt->execute()) {
                    $msg = "<div class='ok'>Page Added Successfully</div>";
                } else {
                    $msg = "<div class='error'>Error in Page Creation</div>";
                }
            }
        }
    }
}



$sql = "SELECT * FROM `pages` WHERE `admin_id` = '".$uid."' AND `site_id` = '".$sid."'";
$sitesql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."'";
$sitedata = mysqli_fetch_array(mysqli_query($con,$sitesql));

?>



<!DOCTYPE html>
<html lang="en">

<head>
<script src="assets/js/jquery-1.9.1.js"></script>
<link rel="stylesheet" href="assets/bootstrap.min.css"/>
<script src="assets/bootstrap.min.js"></script>
<script src="assets/jquery-3.3.1.slim.min.js"></script>
<script src="assets/popper.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const ptypeInput = document.getElementById('ptype');
    const msg = document.getElementById('ptypeMsg');
    const sid = "<?= $sid ?>";

    const allowedPattern = /^[a-z0-9._-]+$/;
    let timer = null;

    function showError(text) {
        msg.textContent = text;
        msg.classList.remove('d-none');
        ptypeInput.classList.add('is-invalid');
        ptypeInput.classList.remove('is-valid');
    }

    function showSuccess() {
        msg.classList.add('d-none');
        ptypeInput.classList.remove('is-invalid');
        ptypeInput.classList.add('is-valid');
    }

    ptypeInput.addEventListener('keyup', function () {

        clearTimeout(timer);

        let value = this.value.trim().toLowerCase();
        this.value = value;

        msg.classList.add('d-none');
        this.classList.remove('is-invalid', 'is-valid');
        this.readOnly = false;

        if (value === '') return;

        /* -------- CLIENT VALIDATION -------- */
        if (!allowedPattern.test(value)) {
            showError('Only a-z, 0-9, -, _, . allowed');
            return;
        }

        /* -------- AJAX DELAY -------- */
        timer = setTimeout(() => {

            fetch('check_ptype.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    ptype: value,
                    sid: sid
                })
            })
            .then(res => res.text())
            .then(res => res.trim())
            .then(res => {

                if (res === 'invalid_chars') {
                    showError('Only a-z, 0-9, -, _, . allowed');
                }
                else if (res === 'exists') {
                    showError('Page name already exists');
                    ptypeInput.readOnly = true;
                }
                else if (res === 'ok') {
                    showSuccess();
                }
                else {
                    showError('Server error');
                }
            })
            .catch(() => {
                showError('Network error');
            });

        }, 400);

    });

});
</script>


  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Pages of <?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?></title>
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
<style>
.is-invalid {
    border-color: #dc3545;
    background-color: #fff5f5;
}
.is-valid {
    border-color: #198754;
    background-color: #f6fffa;
}
</style>

</head>

<body>

    <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->


  
  
  
  <main id="main" class="main">



    <div class="pagetitle">
      <h1>Pages of <?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?></h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="sites.php?uhash=<?=session_id();?>">Websites</a></li>
          <li class="breadcrumb-item active">Pages of <?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?></li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <!-- Button trigger modal -->
      
         
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                
      
  <section class="section">
 <button type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data2Modal"> + Create New Page</button>
        
          
<!-- Modal -->
<div class="modal fade" id="data2Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Create New Page</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 
                 Page Title :   <input style="min-width: 100px;" class="form-control" type="text" name="ptitle" value=""/>
                    
                    <input type="hidden" name="sid" value="<?=$sid;?>"/>
                    <input type="hidden" name="uhash" value="<?=session_id();?>"/>
                    <hr />
                   Page name (like index for index.html) :   
<div class="mb-2">
    <input
        id="ptype"
        name="ptype"
        type="text"
        class="form-control"
        placeholder="example: about-us"
        autocomplete="off"
        pattern="[a-z0-9._-]+"
  title="Only a-z, 0-9, -, _, . allowed"
    >

    <small id="ptypeMsg" class="text-danger d-none"></small>
</div>

                    
                    <hr />
                   Allow Header : <select name="hallow" class="form-select">
                   
                   <option>yes</option>
                   <option>no</option>
                   </select>  
                    <hr />
                   Allow Footer :   
                   <select name="fallow" class="form-select">
                   
                   <option>yes</option>
                   <option>no</option>
                   </select> 
                  
                    
                    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit2" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Create</button>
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

               
<h5><b><span style="color: black;">Info: You can create maximum <?=$plandata['pages_per_site'];?> pages per website in this account</span> 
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
?>
               
          
          <div class="col-lg-4">

          
          <div style="margin: 1px;border: 1px solid grey;" class="card">
            <div align="center" style="border: 2px blue;" class="card-body">
              <h6 class="card-title">

       Page :  <span style="color: red;font-weight: bolder;"> <?=$info['page_type'];?>.html (<?=$info['page_title'];?>)</span> <br />
         Header Allowed : <span style="color: green;font-weight: bolder;"><?=$info['allow_header'];?></span><br />
         Footer Allowed : <span style="color: green;font-weight: bolder;"><?=$info['allow_footer'];?></span>
</h6>




                     <button style="margin-top: 5px;" type="button" class='btn btn-danger btn-sm delete btn-flat delete' data-toggle="modal" data-target="#data1Modal<?=$info['id'];?>">
                     <i class='fa fa-trash'></i> Delete</button>
                    
                    <button style="margin-top: 5px;" type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal" data-target="#dataModal<?=$info['id'];?>"><i class='fa fa-edit'></i> Setting</button>
                    
                    
                    <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat'>
                    <i class='fa fa-edit'></i>
                    <a style="color: white;" href="edit_code.php?uhash=<?=session_id();?>&sid=<?=$info['site_id'];?>&pid=<?=$info['id'];?>"> Add/Edit Code </a></button>
                   
          <a target="_blank" style="color: white;" href="editor/editor.php?sid=<?=$info['site_id'];?>&pid=<?=$info['id'];?>&uhash=<?=session_id();?>&page=true">
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              Premium Page Editor
              </button></a>
                    
              <!-- <a target="_blank" style="color: white;" href="editor1/index.php?sid=<?=$info['site_id'];?>&pid=<?=$info['id'];?>&uhash=<?=session_id();?>">
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              Basic Page Editor
              </button></a> -->
              
               <a target="_blank" style="color: white;" href="https://<?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?>/<?=$info['page_type'];?>.html">
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              View Page
              </button></a>
             

            </div>
          </div>


        </div>
           
          
<!-- Modal -->
<div class="modal fade" id="dataModal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                    
        
                 
                   Title :   <input style="min-width: 100px;" class="form-control" type="text" name="pname" value="<?=$info['page_title'];?>"/>
                    <input type="hidden" name="pid" value="<?=$info['id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$sid;?>"/>
                    <input type="hidden" name="uhash" value="<?=session_id();?>"/>
                    <hr />
                   Page Name (select different page url name for every page) :   
                   <select name="ptype" class="form-select">
                   <option><?=$info['page_type'];?></option>
                   </select> 
                    <hr />
                    
                         
                    Enter Custom head Code :   
                   <textarea name="headcode" class="form-control" style="height: 150px;min-width: 100px;"><?=$info['custom_head_code'];?></textarea>
                                     <hr />
                    
                     
                         
                    Enter Custom footer js Code :   
                   <textarea name="footcode" class="form-control" style="height: 150px;min-width: 100px;"><?=$info['custom_foot_code'];?></textarea>
                                     <hr />
                    
                    
                    
                   Enable default head data : <select name="head" class="form-select">
                   <option><?=$info['default_head_enable'];?></option>
                   <option>yes</option>
                   <option>no</option>
                   </select>  
                    <hr />
                  Enable default footer js data : <select name="foot" class="form-select">
                   <option><?=$info['default_foot_enable'];?></option>
                   <option>yes</option>
                   <option>no</option>
                   </select> 
                    <hr />
                   Allow Header : <select name="header" class="form-select">
                   <option><?=$info['allow_header'];?></option>
                   <option>yes</option>
                   <option>no</option>
                   </select>  
                    <hr />
                   Allow Footer :   
                   <select name="footer" class="form-select">
                   <option><?=$info['allow_footer'];?></option>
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
       <form method="get" name="delete" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 <p align="center">Are you sure to Delete this page? All page data will be deleted.</p>
                   <h2 align="center" style="color: green;"><?=$info['page_title'];?></h2>
                   
                   <p align='center'>(<?=$sitedata['subdomain'];?>.<?=$sitedata['domain'];?>)</p>
                    <input type="hidden" name="pid" value="<?=$info['id'];?>"/>
                    <input type="hidden" name="sid" value="<?=$sid;?>"/>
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
 
   
              <!-- End Table with stripped rows -->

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
echo "<div class='error' align='center'><b>No Pages created by you for this website.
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