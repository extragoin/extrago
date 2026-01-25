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
$planid = $udata['plan_id'];
$plansql = "SELECT * FROM `user_plan` WHERE `id` = '".$planid."'";
$plandata = mysqli_fetch_array(mysqli_query($con,$plansql));
$tsp = time();
if($tsp >= $udata['expiry_date'])
{
header("location: cpanel.php?uhash=".session_id()."&info=10");
exit;
}



$ssql = "SELECT * FROM `security` WHERE `admin_id` = '".$uid."' order by `log_time` DESC limit 1";
$sdata = mysqli_fetch_array(mysqli_query($con,$ssql));


if(isset($_POST['submit']))
{
$sdomain = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes(strtolower($_POST['sdomain']))))));
$domain1 = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['domain'])))));
$domain = $var['app_url'];





if($sdomain == "" || $domain1 == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Subdomain Name of your choice.</div>";
}
else
{
if(strlen($sdomain) <3 || strlen($domain1) <8)
{
if(strlen($sdomain) <3)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Subdomain Name Must Have at least 3 Characters.</div>";
}
if(strlen($domain1) <8)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Error Selecting Domain Name</div>";
}
}
else
{
if($domain != $domain1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Main Domain Not Found</div>";
}
else
{
if(preg_match("/\\s/", $sdomain))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Blank Space in Subdomain Name is not allowed. Use a-z,1-9 and -, </div>";
}
else
{
if(!preg_match("/^[a-z0-9-]+$/", $sdomain) == 1) 
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Characters in Subdomain Name. Use a-z,1-9 and -, </div>";

}
else
{
$sql = "SELECT `subdomain` FROM `sdomain` WHERE `subdomain` = '".$sdomain."'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken >0)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
This Subdomain Name <b> ".$sdomain.".".$domain." </b> is already registerd. 
Please Enter another name.</div>";
}
else
{
$sql = "SELECT `subdomain` FROM `sdomain` WHERE `admin_id` = '".$uid."'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken >=$plandata['sites'])
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Only ".$plandata['sites']." Websites are allowed in this account.</div>";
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
VALUES('".$uid."','','".ucfirst($sdomain)." - Post Manager','post','".time()."','yes','".ucfirst($sdomain)." - Post Manager','yes','no')";
mysqli_query($con,$sql);
$pmid = mysqli_insert_id($con);


$sql = "INSERT INTO data_manager(admin_id,site_id,title,manager_type,time_added,locked,tag,is_visible,is_deleted) 
VALUES('".$uid."','','".ucfirst($sdomain)." - Image Manager','image','".time()."','yes','".ucfirst($sdomain)." - Image Manager','yes','no')";
mysqli_query($con,$sql);
$imid = mysqli_insert_id($con);




$sql = "INSERT INTO sdomain(admin_id,pmid,imid,prid,site_catid,theme_id,subdomain,reg_time,domain,added_domain,domain_to_ip,domain_to_sitename,is_active,is_working) 
VALUES('".$uid."','".$pmid."','".$imid."','','','','".strtolower($sdomain)."','".$tsp."','".$domain."','','','','yes','')";



if(mysqli_query($con,$sql))
{
$sid = mysqli_insert_id($con);
$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Website Domain Registered Successfully.</div>";

$domain_sql = "SELECT * FROM `sdomain` WHERE `admin_id` = '".$uid."' order by `id` DESC limit 1";
$domain_data = mysqli_fetch_array(mysqli_query($con,$domain_sql));

    
//to admin
$message = "<div align='center'><b>New Domain Created</b></div><br/>
<table style'border:5px solid green;margin:10px;padding:30px;background:lightblue;'>
<tr><td></td></tr>
<tr><td><b>Domain is:</b></td><td> https://".$sdomain.".extrago.in </td></tr>
</table>
<br/><b>Regards ".$var['app_name']." Admin</b>";


$subject = "New Domain registered at ".$var['app_name']."";

$from = "admin@extrago.in";
$reply = "joinldwap@gmail.com";
$headers  = "From: " . strip_tags($from) . "\r\n";
$headers .= "Reply-To: " . strip_tags($reply) . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$email1 = "joinldwap@gmail.com";

mail($email1,$subject,$message,$headers);




header("location: themes.php?sid=".$sid."&uhash=".session_id()."&rstatus=1");
exit;

/*
$sql = "INSERT INTO pages(admin_id,site_id,page_title,page_type,html,visible_url,page_custom_id,allow_header,allow_footer,
locked,is_published,is_deleted) VALUES
('".$uid."','".$domain_data['id']."','Welcome To My Homepage','index','','index','0','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Header','header','','header','-1','no','no','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Footer','footer','','footer','-2','no','no','yes','yes','no'),
('".$uid."','".$domain_data['id']."','About Us','about','','about','1','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Contact Us','contact','','contact','2','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Our Services','services','','services','3','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','@post_title@','details','','details','4','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Sitemap','sitemap','','sitemap','5','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Our Policy','policy','','policy','6','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Our Terms','terms','','terms','7','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Mission','mission','','mission','8','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Vision','vision','','vision','9','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','@cat_title@','category','','category','10','yes','yes','yes','yes','no')";
$db->query($sql);
*/

/* $sql = "INSERT INTO pages(admin_id,site_id,page_title,page_type,html,visible_url,page_custom_id,allow_header,allow_footer,
locked,is_published,is_deleted)
  VALUES('".$uid."','".$domain_data['id']."','@cat_title@','category','','category','10','yes','yes','yes','yes','no')";
$db->query($sql);
*/




/*
$sql = "INSERT INTO `vstore` (`id`, `admin_id`, `site_id`, `var_title`, `var_name`, `var_value`, `php_code`, `var_type`, `time_added`, `is_locked`, `is_deleted`) VALUES 
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Name:', '%sitename%', '".$domain_data['subdomain'].".".$domain_data['domain']."', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Tagline:', '%tagline%', 'This is demo tagline', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Logo URL:', '%logo%', 'logo.png', '', 'image', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Favicon URL:', '%favicon%', 'favicon.png', '', 'image', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'About Website:', '%about%', 'This is demo data for about page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Vision:', '%vision%', 'This is demo data for vision page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Mission:', '%mission%', 'This is demo data for mission page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Terms:', '%terms%', 'This is demo data for terms page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Policy:', '%policy%', 'This is demo data for policy page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Services:', '%services%', 'This is demo data for services page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Office Address and Contact Info:', '%address%', '#', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Twitter URL:', '%twitter_url%', '#', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Facebook URL:', '%facebook_url%', '#', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Instagram URL:', '%instagram_url%', '#', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Youtube URL:', '%youtube_url%', '#', '', 'default', '".time()."', 'yes', 'no')";
$db->query($sql);
*/



/*
$sql = "INSERT INTO `post_manager` (`id`, `admin_id`, `site_id`, `title`, `time_added`, `locked`, `tag`, `is_visible`, `is_deleted`) VALUES 
 (NULL, '".$uid."', '".$domain_data['id']."', 'Default Post Manager', '".time()."', 'yes', 'default', 'yes', 'no')";
$db->query($sql);
*/

/*
$sql = "INSERT INTO `image_manager` (`id`, `admin_id`, `site_id`, `title`, `time_added`, `locked`, `tag`, `is_visible`, `is_deleted`) VALUES 
 (NULL, '".$uid."', '".$domain_data['id']."', 'Default Image Manager', '".time()."', 'yes', 'default', 'yes', 'no')";
$db->query($sql);
*/

//header("location: cpanel.php?added=0");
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
}
}











if(isset($_POST['submit1']))
{
$sdomain = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes(strtolower($_POST['sdomain1']))))));
$domain1 = $con -> real_escape_string(strip_tags(htmlentities(trim(stripslashes($_POST['domain'])))));
$domain = $var['app_url'];
$sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));




if(empty($_REQUEST['sid']) && !is_numeric($_REQUEST['sid']))
{
    $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request.</div>";
}
else
{
$sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));

if($sdomain == "" || $domain1 == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Enter Subdomain Name of your choice.</div>";
}
else
{
if(strlen($sdomain) <3 || strlen($domain1) <8)
{
if(strlen($sdomain) <3)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Subdomain Name Must Have at least 3 Characters.</div>";
}
if(strlen($domain1) <8)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;'
 class='error' align='center'>Error Selecting Domain Name</div>";
}
}
else
{
if($domain != $domain1)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Main Domain Not Found</div>";
}
else
{
if(preg_match("/\\s/", $sdomain))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Blank Space in Subdomain Name is not allowed. Use a-z,1-9 and -, </div>";
}
else
{
if(!preg_match("/^[a-z0-9-]+$/", $sdomain) == 1) 
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Characters in Subdomain Name. Use a-z,1-9 and -, </div>";

}
else
{
$sql = "SELECT `subdomain` FROM `sdomain` WHERE `subdomain` = '".$sdomain."'";
$db->query($sql);
$sdomain_taken = $db->num_rows();
if($sdomain_taken >0)
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
This Subdomain Name <b> ".$sdomain.".".$domain." </b> is already registerd. 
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
$tsp = time();
$results = $db->fetch_array();



$sql = "UPDATE `sdomain` SET `subdomain`='".$sdomain."' WHERE `id`='".$sid."' AND `admin_id`='".$uid."'";
if(mysqli_query($con,$sql))
{

$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Website Domain Updated Successfully.</div>";

//$domain_sql = "SELECT * FROM `sdomain` WHERE `admin_id` = '".$uid."' order by `id` DESC limit 1";
//$domain_data = mysqli_fetch_array(mysqli_query($con,$domain_sql));

/*
$sql = "INSERT INTO pages(admin_id,site_id,page_title,page_type,html,visible_url,page_custom_id,allow_header,allow_footer,
locked,is_published,is_deleted) VALUES
('".$uid."','".$domain_data['id']."','Welcome To My Homepage','index','','index','0','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Header','header','','header','-1','no','no','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Footer','footer','','footer','-2','no','no','yes','yes','no'),
('".$uid."','".$domain_data['id']."','About Us','about','','about','1','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Contact Us','contact','','contact','2','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Our Services','services','','services','3','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','@post_title@','details','','details','4','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Sitemap','sitemap','','sitemap','5','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Our Policy','policy','','policy','6','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Our Terms','terms','','terms','7','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Mission','mission','','mission','8','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','Vision','vision','','vision','9','yes','yes','yes','yes','no'),
('".$uid."','".$domain_data['id']."','@cat_title@','category','','category','10','yes','yes','yes','yes','no')";
$db->query($sql);
*/

/* $sql = "INSERT INTO pages(admin_id,site_id,page_title,page_type,html,visible_url,page_custom_id,allow_header,allow_footer,
locked,is_published,is_deleted)
  VALUES('".$uid."','".$domain_data['id']."','@cat_title@','category','','category','10','yes','yes','yes','yes','no')";
$db->query($sql);
*/




/*
$sql = "INSERT INTO `vstore` (`id`, `admin_id`, `site_id`, `var_title`, `var_name`, `var_value`, `php_code`, `var_type`, `time_added`, `is_locked`, `is_deleted`) VALUES 
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Name:', '%sitename%', '".$domain_data['subdomain'].".".$domain_data['domain']."', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Tagline:', '%tagline%', 'This is demo tagline', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Logo URL:', '%logo%', 'logo.png', '', 'image', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Favicon URL:', '%favicon%', 'favicon.png', '', 'image', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'About Website:', '%about%', 'This is demo data for about page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Vision:', '%vision%', 'This is demo data for vision page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Mission:', '%mission%', 'This is demo data for mission page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Terms:', '%terms%', 'This is demo data for terms page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Policy:', '%policy%', 'This is demo data for policy page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Website Services:', '%services%', 'This is demo data for services page.Kindly update this.', '', 'page', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Office Address and Contact Info:', '%address%', '#', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Twitter URL:', '%twitter_url%', '#', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Facebook URL:', '%facebook_url%', '#', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Instagram URL:', '%instagram_url%', '#', '', 'default', '".time()."', 'yes', 'no'),
 (NULL, '".$uid."', '".$domain_data['id']."', 'Youtube URL:', '%youtube_url%', '#', '', 'default', '".time()."', 'yes', 'no')";
$db->query($sql);
*/



/*
$sql = "INSERT INTO `post_manager` (`id`, `admin_id`, `site_id`, `title`, `time_added`, `locked`, `tag`, `is_visible`, `is_deleted`) VALUES 
 (NULL, '".$uid."', '".$domain_data['id']."', 'Default Post Manager', '".time()."', 'yes', 'default', 'yes', 'no')";
$db->query($sql);
*/

/*
$sql = "INSERT INTO `image_manager` (`id`, `admin_id`, `site_id`, `title`, `time_added`, `locked`, `tag`, `is_visible`, `is_deleted`) VALUES 
 (NULL, '".$uid."', '".$domain_data['id']."', 'Default Image Manager', '".time()."', 'yes', 'default', 'yes', 'no')";
$db->query($sql);
*/

//header("location: cpanel.php?added=0");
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
}
}
}






/*
if(isset($_POST['pmsubmit']))
{
$sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));
$pmid =  htmlentities(trim(addslashes($_REQUEST['pmid'])));

if($sid == "" || $pmid == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Select Post Manager. None value is not accepted</div>";
}
else
{

if(!is_numeric($sid) || !is_numeric($pmid))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Data Inserted</div>";
}
else
{
$pnumsql = "SELECT * FROM `data_manager` WHERE `id` = '".$pmid."' AND `admin_id` = '".$uid."' AND `manager_type` = 'post'";
$pnum = mysqli_num_rows(mysqli_query($con,$pnumsql));

if($pnum != 1)
{
  $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request</div>";  
}
else
{
$wnumsql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";
$wnum = mysqli_num_rows(mysqli_query($con,$wnumsql));

if($wnum != 1)
{
  $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request</div>";  
}
else
{
    
    


$pmusql = "UPDATE `sdomain` SET `pmid`='".$pmid."' WHERE `id`='".$sid."' AND `admin_id`='".$uid."'";
if(mysqli_query($con,$pmusql))
{

$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Post Manager Added to this website Successfully.</div>";  
}
else
{
$msg = "<div align='center' style='border: 3px solid red;margin:10px;padding:10px;'  
class='error'>Unable to process your request. Contact Admin From HomePage</div>";
}   
    
    
    
    
    
    
}   
}
}
}
}








if(isset($_POST['imsubmit']))
{
$sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));
$pmid =  htmlentities(trim(addslashes($_REQUEST['imid'])));

if($sid == "" || $pmid == "")
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Please Select Image Manager. None value is not accepted</div>";
}
else
{

if(!is_numeric($sid) || !is_numeric($pmid))
{
$msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Data Inserted</div>";
}
else
{
$pnumsql = "SELECT * FROM `data_manager` WHERE `id` = '".$pmid."' AND `admin_id` = '".$uid."' AND `manager_type` = 'image'";
$pnum = mysqli_num_rows(mysqli_query($con,$pnumsql));

if($pnum != 1)
{
  $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request</div>";  
}
else
{
$wnumsql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";
$wnum = mysqli_num_rows(mysqli_query($con,$wnumsql));

if($wnum != 1)
{
  $msg = "<div style='border: 3px solid red;margin:10px;padding:10px;' class='error' align='center'>
Invalid Request</div>";  
}
else
{
    
    


$pmusql = "UPDATE `sdomain` SET `imid`='".$pmid."' WHERE `id`='".$sid."' AND `admin_id`='".$uid."'";
if(mysqli_query($con,$pmusql))
{

$msg = "<div style='border: 3px solid black;margin:10px;padding:10px;color:white;background-color: green;' align='center'>
Image Manager Added to this website Successfully.</div>";  
}
else
{
$msg = "<div align='center' style='border: 3px solid red;margin:10px;padding:10px;'  
class='error'>Unable to process your request. Contact Admin From HomePage</div>";
}   
    
    
    
    
    
    
}   
}
}
}
}
        
<!-- Modal -->
<div class="modal fade" id="dataModalpm<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Post Manager to this Website</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 
                   Select Post/Blog Manager:   
                   
                  (<a href="post_manager.php?uhash=<?=session_id();?>">
              Add/Edit Post Manager (<?=$pmnum;?>) </a>)
                   
                   <select style="margin-top: 10px;" name="pmid" class="form-select">
                   <option value="">None</option>
            <?php


$pmsql = "SELECT * FROM `data_manager` WHERE `admin_id` = '".$uid."' AND `manager_type` = 'post' order by `id` DESC";
$pmresult = mysqli_query($con,$pmsql);
while($pmdata = mysqli_fetch_array($pmresult))
{
?>
<option value="<?=$pmdata['id'];?>"><?=$pmdata['title'];?></option>

<?
}
?>
                   </select>  
                   
                   
                   <input type="hidden" name="uhash" value="<?=session_id();?>" />
                  <input type="hidden" name="sid" value="<?=$info['id'];?>" />
                    
                   
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="pmsubmit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Add to Site</button>
         </form>
      </div>
      
      
       
       
    </div>
  </div>
</div>


         
<!-- Modal -->
<div class="modal fade" id="dataModalim<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Image Manager/Gallery to this Website</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 
                   Select Image Manager:   
                   
                  (<a href="image_manager.php?uhash=<?=session_id();?>">
              Add/Edit Image Manager (<?=$imnum;?>) </a>)
                   
                   <select style="margin-top: 10px;" name="imid" class="form-select">
                   <option value="">None</option>
            <?php


$imsql = "SELECT * FROM `data_manager` WHERE `admin_id` = '".$uid."' AND `manager_type` = 'image' order by `id` DESC";
$imresult = mysqli_query($con,$imsql);
while($imdata = mysqli_fetch_array($imresult))
{
?>
<option value="<?=$imdata['id'];?>"><?=$imdata['title'];?></option>

<?
}
?>
                   </select>  
                   
                   
                   <input type="hidden" name="uhash" value="<?=session_id();?>" />
                  <input type="hidden" name="sid" value="<?=$info['id'];?>" />
                    
                   
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="imsubmit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Add to Site</button>
         </form>
      </div>
      
      
       
       
    </div>
  </div>
</div>

*/




$dsql = "SELECT * FROM `sdomain` WHERE `admin_id` = '".$uid."' order by `id` ASC";


if(isset($_GET['added']) && is_numeric($_GET['added']) && $_GET['added']==2)
{
$msg = '<div style="border: 3px solid green;margin:10px;padding:10px;" class="OK" align="center">Website Deleted Successfully</div>';
}


if(isset($_GET['added']) && is_numeric($_GET['added']) && $_GET['added']==3)
{
$msg = '<div style="border: 3px solid green;margin:10px;padding:10px;" class="OK" align="center">Applied Theme Removed Successfully</div>';
}


$pmsql = "SELECT * FROM `data_manager` WHERE `admin_id` = '".$uid."' AND `manager_type` = 'post' order by `id` DESC";
$pmnum = mysqli_num_rows(mysqli_query($con,$pmsql));


$imsql = "SELECT * FROM `data_manager` WHERE `admin_id` = '".$uid."' AND `manager_type` = 'image' order by `id` DESC";
$imnum = mysqli_num_rows(mysqli_query($con,$imsql));
?>




<!DOCTYPE html>
<html lang="en">

<head>
<script src="assets/js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function(){

    $("#sdomain").keyup(function(){

         var sdomain = $(this).val();
         var usernameRegex = /^[a-zA-Z0-9]+$/;

         if(usernameRegex.test(sdomain) && sdomain != ''){

              $.ajax({
                   url: 'dcheck.php',
                   type: 'post',
                   data: {sdomain: sdomain},
                   success: function(response){

                        $('#uname_response').html(response);

                   }
              });
         }else{
              $("#uname_response").html("<span style='color: red;'>Enter valid Domain Name.</span>");
         }

    });

 });
</script>



  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>My Registered Websites - <?=$var['app_name']; ?></title>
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
      <h1>My Registered Websites</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item active">My Registered Websites</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

            
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                
      
    

    <section style="background-color: #d4f2fc;" class="section">
      
<button type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#dataModal"> + Create New Websites</button>
                                
          
<!-- Modal -->
<div class="modal fade" id="dataModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Registere Website Domain Name</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="title" action="<?=htmlspecialchars($_SERVER['PHP_SELF']);?>">
                    
        
                 
                   Subdomain Name :   
                   
                   <div class="input-group mb-3">
                      <input min="3" maxlength="40" id="sdomain" type="text" class="form-control" name="sdomain" placeholder="Enter Subdomain Name Here" aria-label="Subdomain Name" aria-describedby="basic-addon2">
                      
                      <span class="input-group-text" id="basic-addon2">.<?=$var['app_url'];?></span>
                    
                    </div>
                    <hr /><div id="uname_response" ></div>
                   <input type="hidden" name="fdomain" value="<?=$var['app_url'];?>" />
                   <input type="hidden" name="uhash" value="<?=session_id();?>" />
                   <input type="hidden" name="domain" value="<?=$var['app_url'];?>" />
                    
                   
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Register</button>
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

               
<h5><b><span style="color: black;">Info: You can create <?=$plandata['sites'];?> website in this account</span> 
</div></div>
</div>
<br />
</div>

                 
      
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
$sqldata = mysqli_query($con,("".$dsql." ".$max.""));


$i = (($page-1) * $page_rows) +1;

while($info = mysqli_fetch_array($sqldata))
{
    
if(!empty($info['theme_id']))
{    
$stmt = $con->prepare("SELECT * FROM `theme_cat` WHERE `id` = ?");
$stmt->bind_param("i", $info['theme_id']);
$stmt->execute();
$tdata = $stmt->get_result()->fetch_assoc();


$stmt = $con->prepare("SELECT `id` FROM `pages` WHERE `admin_id` = ? AND `site_id` = ? AND `page_type` = 'index' ORDER BY `id` ASC LIMIT 1");
$stmt->bind_param("ii", $uid, $info['id']);
$stmt->execute();
$result = $stmt->get_result();
$pagedata = $result->fetch_assoc();

}

$postsql = "SELECT * FROM `posts` WHERE `admin_id` = '".$uid."'  AND `post_manager_id` = '".$info['pmid']."'";
$postnum = mysqli_num_rows(mysqli_query($con,$postsql));

$stmt = $con->prepare("SELECT COUNT(*) FROM `pages` WHERE `admin_id` = ? AND `site_id` = ?");
$stmt->bind_param("ii", $uid, $info['id']);
$stmt->execute();
$stmt->bind_result($pagenum);
$stmt->fetch();
$stmt->close();


$stmt = $con->prepare("SELECT COUNT(*) FROM `vstore` WHERE `admin_id` = ? AND `site_id` = ?");
$stmt->bind_param("ii", $uid, $info['id']);
$stmt->execute();
$stmt->bind_result($varnum);
$stmt->fetch();
$stmt->close();




$imagesql = "SELECT * FROM `images` WHERE `admin_id` = '".$uid."'  AND `img_manager_id` = '".$info['imid']."'";
$imagenum = mysqli_num_rows(mysqli_query($con,$imagesql));

?>
    
           
          
          <div class="col-lg-6">

          
          <div class="card">
            <div align="center" style="border: 2px blue;" class="card-body">
              <h6 class="card-title"><b>(<?=$i;?>) </b> 
              https://<?=$info['subdomain'];?>.<?=$info['domain'];?></h6>
               (Created: <?php echo ago($info['reg_time']);?>)

              <!-- Slides only carousel -->
              <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
               
                 <div align="center">
               
              
                            
               <?php
               if(empty($info['theme_id']))
{ ?>      
              <a style="color: white;" href="themes.php?sid=<?=$info['id'];?>&uhash=<?=session_id();?>">
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
               Apply Theme 
              </button></a>
    <?php
}
?>

               
                                  
        
              <a style="color: white;" href="edit_pages.php?sid=<?=$info['id'];?>&uhash=<?=session_id();?>">
             <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
               Website Pages (<?=$pagenum;?>)
              </button></a>
              
                            
              <?php
               if(!empty($info['theme_id']) && !empty($pagedata['id']))
{    
?>
             <a target="_blank" style="color: white;" href="editor/editor.php?sid=<?=$info['id'];?>&pid=<?=$pagedata['id'];?>&uhash=<?=session_id();?>">
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              Premium Editor
              </button></a>
             
 
              
<?php
}
?>
  
 
              
              <?php
               if(!empty($info['theme_id']) && !empty($pagedata['id']))
{    
?>
             <!-- <a target="_blank" style="color: white;" href="editor1/index.php?sid=<?=$info['id'];?>&pid=<?=$pagedata['id'];?>&uhash=<?=session_id();?>">
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              Basic Editor
              </button></a> -->
             
 
              
<?php
}
?>
  
                      
              <a style="color: white;" href="edit_data.php?sid=<?=$info['id'];?>&uhash=<?=session_id();?>">
               <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
              Data Variable (<?=$varnum;?>)
              </button></a>
              
              
                 
                      
              <a style="color: white;" href="post_details.php?mid=<?=$info['pmid'];?>&type=post&sid=<?=$info['id'];?>&uhash=<?=session_id();?>">
          <button style="margin-top: 5px;" type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
               Blogs(<?=$postnum;?>)
              </button> </a>
              
                 
                      
             <a style="color: white;" href="idetails.php?mid=<?=$info['imid'];?>&type=image&sid=<?=$info['id'];?>&uhash=<?=session_id();?>">
          
              <button style="margin-top: 5px;" type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
               Image Gallery(<?=$imagenum;?>)
              </button> </a>
              
               
              
                
              
              <button style="margin-top: 5px;" type="button" class='btn btn-primary btn-sm edit btn-flat' data-toggle="modal" data-target="#data1Modal<?=$info['id'];?>">
              Change Domain</button>
            
            
                
                            
               <?php
               if(!empty($info['theme_id']))
{    
?>

                 <button style="margin-top: 5px;" type="button" class='btn btn-danger btn-sm edit btn-flat' data-toggle="modal" data-target="#data4Modal<?=$info['id'];?>">
              Remove Theme</button>
              <?php } ?>
            
            
                 <button style="margin-top: 5px;" type="button" class='btn btn-danger btn-sm edit btn-flat' data-toggle="modal" data-target="#data3Modal<?=$info['id'];?>">
              Delete Site</button>
              
              
                   
              <a target="_blank" style="color: white;" href="https://<?=$info['subdomain'];?>.<?=$info['domain'];?>/?uhash=<?=session_id();?>">
              <button style="margin-top: 5px;" type="button" class='btn btn-success btn-sm edit btn-flat' data-toggle="modal">
              <i class='fa fa-edit'></i>
               Visit  
              </button> </a>             
               </div>
              
                </div>
              </div><!-- End Slides only carousel-->

            </div>
          </div>


        </div>



<script>
$(document).ready(function(){

    $("#<?=$info['id'];?>").keyup(function(){

         var sdomain = $(this).val();
         var usernameRegex = /^[a-zA-Z0-9]+$/;

         if(usernameRegex.test(sdomain) && sdomain != ''){

              $.ajax({
                   url: 'dcheck.php',
                   type: 'post',
                   data: {sdomain: sdomain},
                   success: function(response){

                        $('#data<?=$info['id'];?>').html(response);

                   }
              });
         }else{
              $("#data<?=$info['id'];?>").html("<span style='color: red;'>Enter valid Domain Name.</span>");
         }

    });

 });
</script>
        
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
                      <input value="<?=$info['subdomain'];?>" min="3" maxlength="40" id="<?=$info['id'];?>" type="text" class="form-control" name="sdomain1" placeholder="Enter Subdomain Name Here" aria-label="Subdomain Name" aria-describedby="basic-addon2">
                      
                      <span class="input-group-text" id="basic-addon2">.<?=$var['app_url'];?></span>
                    
                    </div>
                    <hr /><div id="data<?=$info['id'];?>" ></div>
                   <input type="hidden" name="fdomain" value="<?=$var['app_url'];?>" />
                   <input type="hidden" name="uhash" value="<?=session_id();?>" />
                   <input type="hidden" name="domain" value="<?=$var['app_url'];?>" />
                   <input type="hidden" name="sid" value="<?=$info['id'];?>" />
                    
                   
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
        <h5 class="modal-title" id="exampleModalLabel">Delete This Website</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="delete" action="delete.php">
                    
        
                 <p align="center">Are you sure to Delete this Website? All Data will also be deleted</p>
                   <h2 align="center" style="color: green;"><?=$info['subdomain'];?>.<?=$info['domain'];?></h2>
                   
                   
                      
                   Enter Password :   
                   
                   <div class="input-group mb-6">
                      <input required="true" min="6" maxlength="60" type="password" class="form-control" name="password" placeholder="Enter your password" aria-label="" aria-describedby="basic-addon2">
                      
                     
                    
                    </div>
                    
                  
                   
                    <input type="hidden" name="sid" value="<?=$info['id'];?>"/>
                     <input type="hidden" name="do" value="delete"/>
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
               if(!empty($info['theme_id']))
{    
?>
        
<!-- Modal -->
<div class="modal fade" id="data4Modal<?=$info['id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Remove This Applied Theme</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
       
        
      
      <div class="modal-body">
       <form method="post" name="delete" action="delete_theme.php">
                    
        
                 <p align="center">Are you sure to Remove this Theme? Pages and Data of site will also be deleted</p>
                   <h2 align="center" style="color: green;"><?=$tdata['theme_name'];?></h2>
                   <center><b>From</b></center> 
                   <h2 align="center" style="color: green;"><?=$info['subdomain'];?>.<?=$info['domain'];?></h2>
                  
                   
                   
                      
                   Enter Password :   
                   
                   <div class="input-group mb-6">
                      <input required="true" min="6" maxlength="60" type="password" class="form-control" name="password" placeholder="Enter your password" aria-label="" aria-describedby="basic-addon2">
                      
                     
                    
                    </div>
                    
                  
                   
                    <input type="hidden" name="uhash" value="<?=session_id();?>" />
        <input type="hidden" name="tid" value="<?=$info['theme_id'];?>" />
        <input type="hidden" name="sid" value="<?=$info['id'];?>" />
                     <input type="hidden" name="do" value="delete"/>
                  
                                       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
        <button name="submit" type="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i> Remove Theme</button>
         </form>
      </div>
       
    </div>
  </div>
</div>
<?php
}
?>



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
   <button type='button' class='btn btn-primary btn-sm edit btn-flat' data-toggle='modal' data-target='#dataModal'> + Click Here </button>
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