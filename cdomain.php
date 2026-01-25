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



if(!isset($page))
{
    $page = 1;
}

if(!isset($last))
{
    $last = 1;
}



$usql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$udata = mysqli_fetch_array(mysqli_query($con,$usql));
$db->query($usql);
if($db->num_rows() != 1)
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
}


$planid = $udata['plan_id'];
$plansql = "SELECT * FROM `user_plan` WHERE `id` = '".$planid."'";
$plandata = mysqli_fetch_array(mysqli_query($con,$plansql));
$tsp = time();
if($tsp >= $udata['expiry_date'])
{
header("location: cpanel.php?uhash=".session_id()."&info=10");
exit;
}


function getRootDomain($url) 
{
    if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
        $url = $url;
    }

    $domain = implode('.', array_slice(explode('.', parse_url($url, PHP_URL_HOST)), -2));
    return $domain;
}





function is_valid_domain($url){

    $validation = FALSE;
    /*Parse URL*/
    $urlparts = parse_url(filter_var($url, FILTER_SANITIZE_URL));
    /*Check host exist else path assign to host*/
    if(!isset($urlparts['host'])){
        $urlparts['host'] = $urlparts['path'];
    }

    if($urlparts['host']!=''){
       /*Add scheme if not found*/
        if (!isset($urlparts['scheme'])){
            $urlparts['scheme'] = 'http';
        }
        /*Validation*/
        if(checkdnsrr($urlparts['host'], 'A') && in_array($urlparts['scheme'],array('http','https')) && ip2long($urlparts['host']) === FALSE){ 
            $urlparts['host'] = preg_replace('/^www\./', '', $urlparts['host']);
            $url = $urlparts['scheme'].'://'.$urlparts['host']. "";            
            
            if (filter_var($url, FILTER_VALIDATE_URL) !== false && @get_headers($url)) {
                $validation = TRUE;
            }
        }
    }

if(!$validation){
    return "false";
}else{
    return "true";
}

}

if(isset($_POST['submit']))
{
$domain = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['domain'])))));
$sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));
$mobile = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['mobile'])))));
$email = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['email'])))));


$domain = getRootDomain($domain);
if($domain=="")
   {
                        $domain = "http://".$_POST['domain'];
                        $domain = str_replace("www.", "",$domain);
                        $domain = getRootDomain($domain);
  }
                    

if(empty($_REQUEST['sid']) && !is_numeric($_REQUEST['sid']))
{
    $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request.</div>";
}
else
{
$sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));

if($mobile == "" || $domain == "")
{
    
    if($mobile == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter mobile number.</div>";
}
    
if($domain == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Domain name.</div>";
}

}
else
{  

if(strlen($domain) <6 || strlen($domain) >30)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Domain Name Must Have at least 6 to 30 Characters.</div>";
}
else
{

if(preg_match("/\\s/", $domain))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Blank Space in Domain Name is not allowed. Use a-z,1-9 and -, </div>";
}
else
{
$sql = "SELECT `added_domain` FROM `sdomain` WHERE `added_domain` = '".$domain."'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken >0)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
This Domain Name <b> ".$domain." </b> is already registerd at extrago. 
Please Enter another name.</div>";
}
else
{
$sql = "SELECT `subdomain` FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken !=1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request.</div>";
}
else
{
$sql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$db->query($sql);



if($db->num_rows() == 1)
{
    
    

$message = "<div align='center'><b> ".$var['app_name']." New own domain request from website</b></div><br/>
<table style'border:5px solid green;margin:10px;padding:30px;background:lightblue;'>
<tr><td></td></tr>
<tr><td><b>Login Email is:</b></td><td> ".$email." </td></tr>
<tr><td><b>Mobile is : </b></td><td> ".$mobile." </td></tr>
<tr><td><b>Site ID is : </b></td><td> ".$sid." </td></tr>
<tr><td><b>Domain name is : </b></td><td> ".$domain." </td></tr>
</table>
<br/><b>Regards ".$var['app_name']." Admin</b>";


$subject = "Account Details From ".$var['app_name']."";

$from = "admin@extrago.in";
$reply = "joinldwap@gmail.com";
$headers  = "From: " . strip_tags($from) . "\r\n";
$headers .= "Reply-To: " . strip_tags($reply) . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$email = "joinldwap@gmail.com";
if(mail($email,$subject,$message,$headers))
{
    $msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Website own Domain request sent to Support Team Successfully.
You will recieve a call shortly.
</div>";
}
else
{
 $msg = "<div align='center' style='border: 3px solid red;margin:10px;padding:10px;'  
class='error'>Invalid Request. request not sent to support. Contact Admin From HomePage</div>";   
}
  
    
/*
$tsp = time();
$results = $db->fetch_array();


$sql = "UPDATE `sdomain` SET `subdomain`='".$sdomain."' WHERE `id`='".$sid."' AND `admin_id`='".$uid."'";
if(mysqli_query($con,$sql))
{

$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Website Domain Updated Successfully.</div>";

}
else
{
$msg = "<div align='center' style='border: 3px solid red;margin:10px;padding:10px;'  
class='error'>Invalid Details. Contact Admin From HomePage</div>";
}
*/


}
}
}
}
}
}
}
}

$dsql = "SELECT * FROM `sdomain` WHERE `admin_id` = '".$uid."' order by `id` ASC";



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

  <title>Own Domain Names</title>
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
      <h1>Own Domain Names</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item active">Own Domain Names</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <!-- Button trigger modal -->
      
         
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                
      
  <section class="section">
     
<div align="center" class="col-lg-12">
<div class="row">

<!-- Sales Card -->
            <div class="col-xxl-12 col-md-12">
              <div style="margin: 0px; padding: 30px; border: 2px solid black; background: lightyellow;color: green;font-weight: bold;" class="card info-card sales-card">

               
<h5><b><span style="color: black;">Info: You can Add maximum <?=$plandata['sites'];?> domains in this account</span> </b></h5>
<h5><b><span style="color: red;">Option 1: If you have no knowledge about nameserver then first search for its availability and then 
Register Domain URL here. <a target="_blank" href="https://www.name.com/domain/search/">Search Domain name availability at name.com</a>
We will purchase the domain name for you.
</span> </b></h5>

<h5><b><span style="color: green;">Option 2: You can also purchase the domain name anywhere and update the following 
nameserver in DNS settings of service provider and then Register Domain URL here.
<br /><br />
ns1.md-in-25.webhostbox.net
<br />
ns2.md-in-25.webhostbox.net
</span></b></h5>

</div></div>
</div>
<br />
</div>
<hr />
                                
   
  <?php

$db->query($dsql);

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

$sqldata = "".$dsql."";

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
$sqldata = mysqli_query($con,("".$dsql." ".$max.""));


$i = (($page-1) * $page_rows) +1;

while($info = mysqli_fetch_array($sqldata))
{
    
if(!empty($info['theme_id']))
{    
$themesql = "SELECT * FROM `theme_cat` WHERE `id` = '".$info['theme_id']."'";
$tdata = mysqli_fetch_array(mysqli_query($con,$themesql));
}


?>
    
           
          
          <div class="col-lg-6">

          
          <div class="card">
            <div align="center" style="border: 2px blue;" class="card-body">
              <h6 class="card-title"><b>(<?=$i;?>) </b> 
              https://<?=$info['subdomain'];?>.<?=$info['domain'];?><br />
               
            <span style="padding: 15px;color: green;font-size: 15px;"><b>Own Domain : </b> 
              
              <?php
               if(empty($info['added_domain']))
{    
?>
No Custom Domain Added.
<?php
}else {
    ?>
https://<?=$info['added_domain'];?>
    <?php
}
?>
</span>
</h6>
               

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
               
                 <div align="center">
               
               <?php
               if(empty($info['added_domain']))
{    
?>  
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data1Modal<?=$info['id'];?>">
              Register My Domain</button>
                             
      <?php } else { ?> 
       <button disabled="" style="margin-top: 5px;" type="button" class='btn btn-success btn-sm edit btn-flat'>
              Domain already registered</button>
       <?php } ?>               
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
        <h5 class="modal-title" id="exampleModalLabel">Change Website Domain Name</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 
                   Subdomain Name :   
                   
                   <div class="input-group mb-3">
                      <input disabled="true" value="https://<?=$info['subdomain'];?>.<?=$var['app_url'];?>" type="text" class="form-control" aria-describedby="basic-addon2">
                      
                    </div>
                 
                 
                 
                 
                   My own domain Name(do not remove http://) :   
                   
                   <div class="input-group mb-3">
                      <input placeholder="example.com" required="" name="domain" value="http://" type="text" class="form-control" aria-describedby="basic-addon2">
                      
                    </div>
                 
                 
                 
                 
                  Mobile Number (our team will call you) :   
                   
                   <div class="input-group mb-3">
                      <input required="" name="mobile" value="<?=$udata['mobile'];?>" type="number" class="form-control" aria-describedby="basic-addon2">
                      
                    </div>
                 <hr />
                 
                  Email :   
                   
                   <div class="input-group mb-3">
                      <input required="" name="email" value="<?=$udata['email'];?>" type="email" class="form-control" aria-describedby="basic-addon2">
                      
                    </div>
                 
                 <hr />
                 
                 
                   <input type="hidden" name="uhash" value="<?=session_id();?>" />
                
                   <input type="hidden" name="sid" value="<?=$info['id'];?>" />
                    
                   
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Submit</button>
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
echo "<div class='error' align='center'><b>No Websites Created by You. Create Your First Website Now: 
   <a href='sites.php?uhash=".session_id()."'><button type='button' class='btn btn-primary btn-sm edit btn-flat' data-toggle='modal' data-target='#dataModal'> + Click Here </button></a>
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