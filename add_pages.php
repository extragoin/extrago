<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';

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
header("location: logout.php");
exit;
}

if(isset($_GET['blank']) && $_GET['blank']=="true")
{

$chead = "&lt;meta charset=&quot;utf-8&quot;&gt;
&lt;meta http-equiv=&quot;X-UA-Compatible&quot; content=&quot;IE=edge&quot;&gt;
&lt;meta name=&quot;viewport&quot; content=&quot;width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0&quot;&gt;
&lt;meta name=&quot;robots&quot; content=&quot;max-snippet:320,max-image-preview:standard,max-video-preview:-1&quot; /&gt;
&lt;meta name=&quot;description&quot; content=&quot;&quot; /&gt;
&lt;meta property=&quot;og:image&quot; content=&quot;/assets/img/favicon.png&quot; /&gt;

&lt;meta property=&quot;og:locale&quot; content=&quot;en_GB&quot; /&gt;
&lt;meta property=&quot;og:type&quot; content=&quot;website&quot; /&gt;
&lt;meta property=&quot;og:title&quot; content=&quot;&quot; /&gt;
&lt;meta property=&quot;og:description&quot; content=&quot;&quot; /&gt;
&lt;meta property=&quot;og:url&quot; content=&quot;&quot; /&gt;
&lt;meta property=&quot;og:site_name&quot; content=&quot;&quot; /&gt;
&lt;meta property=&quot;fb:app_id&quot; content=&quot;&quot; /&gt;
&lt;link rel=&quot;canonical&quot; href=&quot;&quot; /&gt;
  &lt;link href=&quot;/assets/img/favicon.png&quot; rel=&quot;icon&quot;&gt;
  &lt;link href=&quot;/assets/img/apple-touch-icon.png&quot; rel=&quot;apple-touch-icon&quot;&gt;";

// Check if index, header or footer already exists
$checkSql = "SELECT COUNT(*) as total FROM pages 
             WHERE site_id = '".$sid."' 
             AND page_type IN ('index','header','footer')";

$result = $db->query($checkSql);
$row = $result->fetch_assoc();

if($row['total'] == 0)
{
    // INSERT only if pages do NOT exist
    $sql = "INSERT INTO pages
    (admin_id, site_id, page_title, page_type, html, visible_url, page_custom_id,
    allow_header, allow_footer, locked, is_published, is_deleted, custom_head_code)
    VALUES
    -- Index Page
    ('".$uid."', '".$sid."', 'WELCOME TO MY WEBSITE', 'index', '', 'index', '0',
    'yes', 'yes', 'yes', 'yes', 'no', '".$chead."'),

    -- Header Page
    ('".$uid."', '".$sid."', 'Header', 'header', '', 'header', '-1',
    'no', 'no', 'yes', 'yes', 'no', ''),

    -- Footer Page
    ('".$uid."', '".$sid."', 'Footer', 'footer', '', 'footer', '-2',
    'no', 'no', 'yes', 'yes', 'no', '')";

    $db->query($sql);
}

// Redirect (always)
header("location: edit_pages.php?sid=".$sid."&uhash=".session_id());
exit;



}
else
{
    header("location: cpanel.php?uhash=".session_id()."");
exit;
}




?>

