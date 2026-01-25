<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';
include_once 'modules/function.php';

if(isset($_GET['sdomain']))
{
    $sdomain =  mysqli_real_escape_string($con, htmlentities(trim(addslashes($_GET['sdomain']))));
}else
{
$sdomain = "";

}


// Get domain
$domain = getDomainName();

// Example usage





//open this in server


$sdomain = strip_tags(htmlentities(strtok($_SERVER['HTTP_HOST'], ".")));

if(isset($sdomain) && $sdomain != "extrago")
{
  $sdomain =  strip_tags(htmlentities(strtok($_SERVER['HTTP_HOST'], ".")));
}
elseif(isset($_GET['sdomain']))
{
    $sdomain =  mysqli_real_escape_string($con, htmlentities(trim(addslashes($_GET['sdomain']))));
}
else
{
    header("location: http://extrago.in/not_found.php");
   exit;
}

if($sdomain == "www")
{
  header("location: http://extrago.in/index.php");
 exit;
}



if(isset($domain) && $domain != "extrago.in")
{

$domain_sql = "SELECT `subdomain` FROM `sdomain` WHERE `added_domain` = '".$domain."'";
$domain_data = mysqli_fetch_array(mysqli_query($con,$domain_sql));
$sdomain = $domain_data['subdomain'];
$setsd ="yes";

}
else
{
$setsd ="no";
}




$subdomain_sql = "SELECT * FROM `sdomain` WHERE `subdomain` = '".$sdomain."'";
$subdomain_data = mysqli_fetch_array(mysqli_query($con,$subdomain_sql));
$sid = $subdomain_data['id'];
$imid = $subdomain_data['imid'];
$pmid = $subdomain_data['pmid'];
$prid = $subdomain_data['prid'];
$admin_id = $subdomain_data['admin_id'];
$db->query($subdomain_sql);
if($db->num_rows() != 1)
{
    header("location: https://extrago.in/not_found.php");
    exit;
}


$nid = isset($nid) ? $nid : '';

if (isset($_REQUEST['pid']) && is_numeric($_REQUEST['pid'])) {
    $pid = (int) $_REQUEST['pid'];
} else {
    $home_sql = "SELECT * FROM `pages` WHERE `site_id` = '".$sid."' AND `page_type` = 'index' ORDER BY `id` ASC LIMIT 1";
    $home_data_result = mysqli_query($con, $home_sql);

    if ($home_data_result && mysqli_num_rows($home_data_result) > 0) {
        $home_data = mysqli_fetch_array($home_data_result);
        $pid = $home_data['id'];
    } else {
        $pid = 0; // fallback in case no index page found
    }
}

$page_data = $email_data = $category_data = $pd_data = [];
$pg = $_GET['page'] ?? '';
$pg = htmlentities(trim(addslashes($pg)));
$nid = filter_input(INPUT_GET, 'nid', FILTER_VALIDATE_INT);
$cid = filter_input(INPUT_GET, 'cid', FILTER_VALIDATE_INT);


// Fetch Page
if ($pg) {
    $stmt = $con->prepare("SELECT * FROM pages WHERE page_type = ? AND site_id = ?");
    $stmt->bind_param("si", $pg, $sid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $page_data = $result->fetch_assoc();
        $pid = $page_data['id'];
    }
    $stmt->close();
}

$wg_data['var_value'] = isset($wg_data['var_value']) ? $wg_data['var_value']: '';



$page_sql = "SELECT * FROM `pages` WHERE `id` = '".$pid."' AND `site_id` = '".$sid."' AND `is_published` = 'yes'";
$page_data = mysqli_fetch_array(mysqli_query($con,$page_sql));
$db->query($page_sql);
if($db->num_rows() != 1)
{
//    header("location: index.php");
//    exit;
}





$email_sql = "SELECT `email` FROM `web_admin` WHERE `id` = '".$admin_id."'";
$email_data = mysqli_fetch_array(mysqli_query($con,$email_sql));
$email_id = $email_data['email'];

if(!isset($favicon_data['var_value']))
{
    $favicon_data['var_value'] = "";
}



$browser=getBrowser();

if(!empty($_SERVER['HTTP_REFERER']))
{
$reffrrer = htmlentities(trim(addslashes($_SERVER['HTTP_REFERER'])));
}
else
{
    $reffrrer = "null";
}
$os=getOS();
//$address = ''.ip_info("Visitor", "Country").','.ip_info("Visitor", "State").','.ip_info("Visitor", "City").''; // India
//echo ip_info("Visitor", "Country Code"); // IN
//echo ip_info("Visitor", "State"); // Andhra Pradesh
//echo ip_info("Visitor", "City"); // Proddatur

$session    = session_id();
$time       = time();
$time_check = $time-300;     //We Have Set Time 5 Minutes
$tbl_name   = "total_visitors";
$ip = $_SERVER['REMOTE_ADDR'];

$visql    = "SELECT * FROM $tbl_name WHERE  admin_id= '$admin_id' AND site_id= '$sid' AND session='$session'";
$result = mysqli_query($con, $visql);
$count  = mysqli_num_rows($result);

//If count is 0 , then enter the values
if ($count == "0") {
  $sql1    = "INSERT INTO $tbl_name(admin_id, site_id, page_id, post_id, session, time, user_id, browser, ip, visit_time, leave_time, source, os, country)
  VALUES('$admin_id','$sid','$pid','$nid','$session', '$time', '', '$browser', '$ip', '$time', '', '$reffrrer', '$os', '')";
  $result1 = mysqli_query($con, $sql1);
} else {
  $sql2    = "UPDATE $tbl_name SET time='$time' WHERE session = '$session'";
  $result2 = mysqli_query($con, $sql2);
}

$sql3              = "SELECT * FROM $tbl_name WHERE admin_id= '$admin_id' AND site_id= '$sid' AND time>$time_check";
$result3           = mysqli_query($con, $sql3);
$count_user_online = mysqli_num_rows($result3);

// after 5 minutes, session will be deleted
//$sql4    = "DELETE FROM $tbl_name WHERE time<$time_check";
//$result4 = mysqli_query($conn, $sql4);

//To see the result run this script in multiple browser.
?>
<!DOCTYPE html>
<html lang="en">
<head>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-ZQ7CJ7ZF0R"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-ZQ7CJ7ZF0R');
</script>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<?php
$favicon_sql = "SELECT `var_value` FROM `vstore` WHERE `site_id` = '".$sid."' AND `var_type` = 'image' AND `var_name` = '%favicon%' ORDER BY `id` ASC limit 1";
$favicon_data = mysqli_fetch_array(mysqli_query($con,$favicon_sql));
$logo_sql = "SELECT `var_value` FROM `vstore` WHERE `site_id` = '".$sid."' AND `var_type` = 'image' AND `var_name` = '%logo%' ORDER BY `id` ASC limit 1";
$logo_data = mysqli_fetch_array(mysqli_query($con,$logo_sql));
?>



<?php
if($logo_data['var_value'] === '')
{
    $path = "".$_SERVER['DOCUMENT_ROOT']."/logo/logo.png";

 }else
 {
        $path = "/logo/".$logo_data['var_value']."";
 }
?>
<meta name="robots" content="max-snippet:320,max-image-preview:standard,max-video-preview:-1" />
<meta name="description" content="" />
<meta property="og:image" content="<?=$path;?>" />

<meta property="og:locale" content="en_GB" />
<meta property="og:type" content="website" />
<meta property="og:title" content="" />
<meta property="og:description" content="" />
<meta property="og:url" content="" />
<meta property="og:site_name" content="" />
<meta property="fb:app_id" content="" />
<link rel="canonical" href="" />
<?php
$head_ssql = "SELECT `data_code` FROM `head_data` WHERE `theme_id` = '".$subdomain_data['theme_id']."'";
$head_sresult = mysqli_query($con,$head_ssql);
while($head_sdata = mysqli_fetch_array($head_sresult))
{
echo htmlspecialchars_decode(base64_decode($head_sdata['data_code']));
}

?>
  <link rel="shortcut icon" href="logo/<?=$favicon_data['var_value'];?>" type="image/x-icon">
  <link rel="icon" href="logo/<?=$favicon_data['var_value'];?>" type="image/x-icon">
<title>
<?php
echo $page_data['page_title'];
?>
</title>
</head>
<body>
<?php


include 'admin_header.php';
if(isset($_GET['uhash']) && $_GET['uhash'] == session_id())
{
    echo "<div style='background:lightgrey;border: 3px solid green;margin:10px;padding:10px;' class='OK' align='center'>
Only Admin Can See This : <b><a href='sites.php?uhash=".session_id()."'>Edit This Website</a></b></div>";
}

if($subdomain_data['theme_id'] ==0 && $subdomain_data['theme_id'] =="" || $pid ==0 || $pid =="")
{
    echo "<br/><div style='margin:10px;padding:10px;border:1px solid blue;color:green;text-align:adjusted;' align='center'><p class='h4'>
    Page Not avaliable. Create Pages from your dashboard or Apply a Theme.<br/>
    </p><br/></div>";
    exit;
}






$sitename = "".$subdomain_data['subdomain'].".".$subdomain_data['domain']."";
$sitename_upper = strtoupper($sitename);

$stag = array('::sdomain::', '::domain::', '::ip::', '::year::', '::ctime::',
'::page_id::','::sitename::','::sitename_upper::','::pmid::');
$rtag = array($subdomain_data['subdomain'], $subdomain_data['domain'],
 $_SERVER['REMOTE_ADDR'], date('Y'),date('h:i:sa'),$pid,$sitename,$sitename_upper,$pmid);


$vsql = "SELECT * FROM `vstore` WHERE `site_id` = '".$sid."'";
$vresult = mysqli_query($con,$vsql);
$result_array = array();

while($row = mysqli_fetch_assoc($vresult)){
     $a[] = showBBcodes($row);

}

//print_r($a);
if(isset($a))
{
$var_name = array_column($a,  'var_value', 'var_name');
//$var_name = htmlspecialchars_decode($var_name);
}


//$var_value = array_column($a);


//$replacements = array("watch" => "fast", "brown" => "white", "fox" => "hair");


if($page_data['allow_header'] == 'yes')
{
$hsql = "SELECT * FROM `pages` WHERE `site_id` = '".$sid."' AND `page_type` = 'header' ORDER BY `id` ASC LIMIT 1";
$hresult = mysqli_query($con,$hsql);
$hdata = mysqli_fetch_array($hresult);
$hid = $hdata['id'];



$head_sql = "SELECT * FROM `site_data` WHERE `site_id` = '".$sid."' AND `page_id` = '".$hid."' order by `serial` ASC";
$head_result = mysqli_query($con,$head_sql);
while($head_data = mysqli_fetch_array($head_result))
{
$data = htmlspecialchars_decode(base64_decode($head_data['data_code']));
if(isset($a))
{
$data1 = htmlspecialchars_decode(strtr($data, $var_name));
//$data2 = str_replace("%sdomain%",$subdomain_data['subdomain'],$data1);
$data2 = str_replace($stag,$rtag,$data1);
$newdatah = preg_replace('/<\\?.*(\\?>|$)/Us', '',$data2);
}
else
{
$data2 = str_replace($stag,$rtag,$data);
$newdatah = preg_replace('/<\\?.*(\\?>|$)/Us', '',$data2);
}
echo $newdatah;
}
}

//html data main
$html_sql = "SELECT * FROM `site_data` WHERE `site_id` = '".$sid."' AND `page_id` = '".$pid."' order by `serial` ASC";
$html_result = mysqli_query($con,$html_sql);
while($html_data = mysqli_fetch_array($html_result))
{
$data = htmlspecialchars_decode(base64_decode($html_data['data_code']));

if(isset($a))
{
$data1 = htmlspecialchars_decode(strtr($data, $var_name));
$data2 = str_replace($stag,$rtag,$data1);
$newdata = preg_replace('/<\\?.*(\\?>|$)/Us', '',$data2);
echo $newdata;
}
else
{
$data2 = str_replace($stag,$rtag,$data);
$newdata = preg_replace('/<\\?.*(\\?>|$)/Us', '',$data2);
echo $newdata;
}
}


//footer code

if($page_data['allow_footer'] == 'yes')
{

$hsql = "SELECT * FROM `pages` WHERE `site_id` = '".$sid."' AND `page_type` = 'footer' ORDER BY `id` ASC LIMIT 1";
$hresult = mysqli_query($con,$hsql);
$hdata = mysqli_fetch_array($hresult);
$hid = $hdata['id'];

$foot_sql = "SELECT * FROM `site_data` WHERE `site_id` = '".$sid."' AND `page_id` = '".$hid."' order by `serial` ASC";
$foot_result = mysqli_query($con,$foot_sql);
while($foot_data = mysqli_fetch_array($foot_result))
{

$data = htmlspecialchars_decode(base64_decode($foot_data['data_code']));

if(isset($a))
{
$data1 = htmlspecialchars_decode(strtr($data, $var_name));
$data2 = str_replace($stag,$rtag,$data1);
$newdataf = preg_replace('/<\\?.*(\\?>|$)/Us', '',$data2);
}
else
{
$data2 = str_replace($stag,$rtag,$data);
$newdataf = preg_replace('/<\\?.*(\\?>|$)/Us', '',$data2);}
}
echo $newdataf;
}
include 'admin_footer.php';

?>

</body>
</html>
