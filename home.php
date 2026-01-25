<?php
/* IMPORTANT: no spaces or lines before this PHP tag */

// Content type
header('Content-Type: text/html; charset=UTF-8');

/* Content Security Policy (ONE LINE!)
header(
    "Content-Security-Policy: " .
    "default-src 'self'; " .

    // Scripts
    "script-src 'self' " .
    "https://cdn.jsdelivr.net " .
    "https://cdnjs.cloudflare.com " .
    "https://ajax.googleapis.com " .
    "https://code.jquery.com; " .

    // Styles (Font Awesome, Google Fonts, Bootstrap)
    "style-src 'self' 'unsafe-inline' " .
    "https://cdnjs.cloudflare.com " .
    "https://fonts.googleapis.com " .
    "https://cdn.jsdelivr.net; " .

    // Fonts (Font Awesome + Google Fonts)
    "font-src 'self' " .
    "https://fonts.gstatic.com " .
    "https://cdnjs.cloudflare.com; " .

    // Images
    "img-src * data: blob:; " .

    // AJAX / APIs / CDN
    "connect-src 'self' " .
    "https://ajax.googleapis.com " .
    "https://cdn.jsdelivr.net " .
    "https://cdnjs.cloudflare.com; " .

    // Iframes protection
    "frame-ancestors 'none';"
);
*/



// Prevent clickjacking
header('X-Frame-Options: DENY');

// Prevent MIME sniffing
header('X-Content-Type-Options: nosniff');

// Enforce HTTPS (ONLY if site uses HTTPS)
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');

// Cookie security (optional, better to set via PHP session)
header('Set-Cookie: key=value; Path=/; HttpOnly; Secure; SameSite=Strict');

include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';
include_once 'modules/function.php';
include_once 'functions.php';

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

include_once 'all_tags.php';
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


<?php
$head_ssql = "SELECT `data_code` FROM `head_data` WHERE `theme_id` = '".$subdomain_data['theme_id']."'";
$head_sresult = mysqli_query($con,$head_ssql);
while($head_sdata = mysqli_fetch_array($head_sresult))
{
echo htmlspecialchars_decode($head_sdata['data_code']);
}

?>

<title>
<?php

 if (!empty($stag) && !empty($rtag)) {
        $title = str_replace($stag, $rtag, $page_data['page_title']);
    }

echo $title;
?>
</title>

    
<?php
//custom head data
$html_sql = "SELECT `custom_head_code` FROM `pages` WHERE `id` = '".$pid."'";
$html_result = mysqli_query($con,$html_sql);
while($html_data = mysqli_fetch_array($html_result))
{
$data = htmlspecialchars_decode($html_data['custom_head_code']);
echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data);
}
?>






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

/*
$stag = array('::sdomain::', '::domain::', '::ip::', '::year::', '::ctime::',
'::page_id::','::sitename::','::sitename_upper::','::pmid::','::imid::');
$rtag = array($subdomain_data['subdomain'], $subdomain_data['domain'],
 $_SERVER['REMOTE_ADDR'], date('Y'),date('h:i:sa'),$pid,$sitename,$sitename_upper,$pmid,$imid);
 */

$vsql = "SELECT * FROM `vstore` WHERE `site_id` = ?";
$stmt = $con->prepare($vsql);
$stmt->bind_param("i", $sid);
$stmt->execute();
$vresult = $stmt->get_result();

$a = [];

while ($row = $vresult->fetch_assoc()) {

    // Process BBCode if needed
    $row = showBBcodes($row);

    // 🔥 IMPORTANT: decode HTML here
    if (isset($row['var_value'])) {
        $row['var_value'] = htmlspecialchars_decode(
            $row['var_value'],
            ENT_QUOTES | ENT_HTML5
        );
    }

    $a[] = $row;
}

if (!empty($a)) {
    // var_name => var_value
    $var_name = array_column($a, 'var_value', 'var_name');
}

//$var_value = array_column($a);


//$replacements = array("watch" => "fast", "brown" => "white", "fox" => "hair");

// -------------------------------------------------
// Enable only for debugging (disable in production)
// -------------------------------------------------
// error_reporting(E_ALL);
// ini_set('display_errors', 1);


function renderBlock($data, $stag, $rtag, $var_name = []) {

    // Decode DB HTML
    $data = htmlspecialchars_decode($data, ENT_QUOTES | ENT_HTML5);

    // Replace %custom% variables FIRST
    if (!empty($var_name) && is_array($var_name)) {
        $data = strtr($data, $var_name);
    }

    // Replace ::system:: tags
    if (!empty($stag) && !empty($rtag)) {
        $data = str_replace($stag, $rtag, $data);
    }

    // Strip PHP for security
    $data = preg_replace('/<\?(php)?[\s\S]*?\?>/i', '', $data);

    // Parse [pm], [cat], [im] tags
    return parseCustomTags($data);
}


// =================================================
// HEADER SECTION
// =================================================
if (!empty($page_data['allow_header']) && $page_data['allow_header'] === 'yes') {

    $sql = "SELECT id FROM pages 
            WHERE site_id=? AND page_type='header' 
            ORDER BY id ASC LIMIT 1";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $sid);
    $stmt->execute();
    $result = $stmt->get_result();
    $headerPage = $result->fetch_assoc();

    if ($headerPage) {

        $hid = (int)$headerPage['id'];

        $sql = "SELECT data_code FROM site_data 
                WHERE site_id=? AND page_id=? 
                ORDER BY serial ASC";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("ii", $sid, $hid);
        $stmt->execute();
        $blocks = $stmt->get_result();

        while ($row = $blocks->fetch_assoc()) {
            echo renderBlock(
                $row['data_code'],
                $stag,
                $rtag,
                $var_name ?? []
            );
        }
    }
}


// =================================================
// MAIN PAGE CONTENT
// =================================================
$sql = "SELECT data_code FROM site_data 
        WHERE site_id=? AND page_id=? 
        ORDER BY serial ASC";

$stmt = $con->prepare($sql);
$stmt->bind_param("ii", $sid, $pid);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    echo renderBlock(
        $row['data_code'],
        $stag,
        $rtag,
        $var_name ?? []
    );
}


// =================================================
// FOOTER SECTION
// =================================================
if (!empty($page_data['allow_footer']) && $page_data['allow_footer'] === 'yes') {

    $sql = "SELECT id FROM pages 
            WHERE site_id=? AND page_type='footer' 
            ORDER BY id ASC LIMIT 1";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $sid);
    $stmt->execute();
    $result = $stmt->get_result();
    $footerPage = $result->fetch_assoc();

    if ($footerPage) {

        $fid = (int)$footerPage['id'];

        $sql = "SELECT data_code FROM site_data 
                WHERE site_id=? AND page_id=? 
                ORDER BY serial ASC";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("ii", $sid, $fid);
        $stmt->execute();
        $blocks = $stmt->get_result();

        while ($row = $blocks->fetch_assoc()) {
            echo renderBlock(
                $row['data_code'],
                $stag,
                $rtag,
                $var_name ?? []
            );
        }
    }
}


include 'admin_footer.php';

?>

<?php
$head_ssql = "SELECT `data_code_footer` FROM `head_data` WHERE `theme_id` = '".$subdomain_data['theme_id']."'";
$head_sresult = mysqli_query($con,$head_ssql);
while($head_sdata = mysqli_fetch_array($head_sresult))
{
echo htmlspecialchars_decode($head_sdata['data_code_footer']);
}

?>

    
<?php
//custom foot data
$html_sql = "SELECT `custom_foot_code` FROM `pages` WHERE `id` = '".$pid."'";
$html_result = mysqli_query($con,$html_sql);
while($html_data = mysqli_fetch_array($html_result))
{
$data = htmlspecialchars_decode($html_data['custom_foot_code']);
echo preg_replace('/<\\?.*(\\?>|$)/Us', '',$data);
}
?>




</body>
</html>
