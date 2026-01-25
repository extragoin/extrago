<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);



include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session1.php';
include_once '../modules/db_module.php';
session_start();


if(!isset($_SESSION['uid']) || !isset($_SESSION['sid']))
{
header("location: ../logout.php");
exit;
}
else
{ 
    $uid = htmlentities(trim(addslashes($_SESSION['uid'])));
    $sid = htmlentities(trim(addslashes($_SESSION['sid'])));
}



$vsql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";
$vdata = mysqli_fetch_array(mysqli_query($con,$vsql));
$tid = !empty($vdata['theme_id']) ? $vdata['theme_id'] : 0;



$themesql = "SELECT `data_code_footer` FROM `head_data` WHERE `theme_id` = '".$tid."'";
$result   = mysqli_query($con, $themesql);

$tdataRow = mysqli_fetch_array($result);

$tdata = $tdataRow['data_code_footer'] ?? null;

$html  = empty($html)  ? '&lt;!-- content not available --&gt;' : $html;
$tdata = empty($tdata) || $tdata == 0 ? '&lt;!-- footer code not available --&gt;' : $tdata;


function extractCleanBodyInnerHtml($html, $footerCode = '') {
    libxml_use_internal_errors(true);

    if (trim($html) === '') {
        return '';
    }

    // Decode page HTML only
    $html = htmlspecialchars_decode($html, ENT_QUOTES);

    $doc = new DOMDocument('1.0', 'UTF-8');

    if (stripos($html, '<!DOCTYPE') === false) {
        $html = '<!DOCTYPE html><html><body>' . $html . '</body></html>';
    }

    $doc->loadHTML($html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

    $body = $doc->getElementsByTagName('body')->item(0);
    if (!$body) {
        return htmlspecialchars($html, ENT_QUOTES, 'UTF-8');
    }

    /** ---------- REMOVE FOOTER SCRIPTS ONLY IF FOOTER EXISTS ---------- */
    if (!empty(trim($footerCode))) {

        $footerCode = htmlspecialchars_decode($footerCode, ENT_QUOTES);

        $footerDoc = new DOMDocument('1.0', 'UTF-8');
        $footerDoc->loadHTML($footerCode, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        $footerScripts = $footerDoc->getElementsByTagName('script');
        $pageScripts   = $body->getElementsByTagName('script');

        for ($i = $pageScripts->length - 1; $i >= 0; $i--) {
            $pageScript = $pageScripts->item($i);

            $pageSrc  = trim($pageScript->getAttribute('src'));
            $pageCode = trim($pageScript->textContent);

            foreach ($footerScripts as $footerScript) {
                $footerSrc  = trim($footerScript->getAttribute('src'));
                $footerCode = trim($footerScript->textContent);

                if ($footerSrc && $pageSrc && $footerSrc === $pageSrc) {
                    $pageScript->parentNode->removeChild($pageScript);
                    break;
                }

                if (!$footerSrc && !$pageSrc && $footerCode !== '' && $footerCode === $pageCode) {
                    $pageScript->parentNode->removeChild($pageScript);
                    break;
                }
            }
        }
    }

    /** ---------- EXTRACT BODY HTML ---------- */
    $cleanHtml = '';
    foreach ($body->childNodes as $child) {
        $cleanHtml .= $doc->saveHTML($child);
    }

    libxml_clear_errors();

    return htmlspecialchars(trim($cleanHtml), ENT_QUOTES, 'UTF-8');
}



function extractCleanBodyInnerHtml_old($html, $footerCode) {
    libxml_use_internal_errors(true);

    // 🔹 Decode both (CRITICAL for matching)
    $html       = htmlspecialchars_decode($html, ENT_QUOTES);
    
    
      if (empty($footerCode) || $footerCode === 0) {
        $footerCode = '<!-- Footer code not available -->';
    }else {
        
        
    $footerCode = htmlspecialchars_decode($footerCode, ENT_QUOTES);
}



    $doc = new DOMDocument('1.0', 'UTF-8');

    // Ensure valid HTML structure
    if (stripos($html, '<!DOCTYPE') === false) {
        $html = '<!DOCTYPE html><html>' . $html . '</html>';
    }

    $doc->loadHTML($html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

    $body = $doc->getElementsByTagName('body')->item(0);
    if (!$body) return '';

    // 🔹 Parse footer JS separately
    $footerDoc = new DOMDocument('1.0', 'UTF-8');
    $footerDoc->loadHTML($footerCode, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    $footerScripts = $footerDoc->getElementsByTagName('script');

    // 🔹 Remove matched scripts INSIDE BODY
    $scripts = $body->getElementsByTagName('script');

    for ($i = $scripts->length - 1; $i >= 0; $i--) {
        $pageScript = $scripts->item($i);

        $pageSrc  = trim($pageScript->getAttribute('src'));
        $pageCode = trim($pageScript->textContent);

        foreach ($footerScripts as $footerScript) {
            $footerSrc  = trim($footerScript->getAttribute('src'));
            $footerCode = trim($footerScript->textContent);

            // ✅ Match external JS
            if ($footerSrc && $pageSrc && $footerSrc === $pageSrc) {
                $pageScript->parentNode->removeChild($pageScript);
                break;
            }

            // ✅ Match inline JS
            if (!$footerSrc && !$pageSrc && $footerCode !== '' && $footerCode === $pageCode) {
                $pageScript->parentNode->removeChild($pageScript);
                break;
            }
        }
    }

    // 🔹 Extract INNER HTML of body
    $cleanHtml = '';
    foreach ($body->childNodes as $child) {
        $cleanHtml .= $doc->saveHTML($child);
    }

    libxml_clear_errors();

    // 🔹 Re-encode before saving to DB
    return htmlspecialchars(trim($cleanHtml), ENT_QUOTES, 'UTF-8');
}

$db->query($vsql);
$taken = $db->num_rows();
if($taken != 1)
{
header("location: ../logout.php");
exit;
}
$pid = isset($pid) ? $pid : '';

define('MAX_FILE_LIMIT', 1024 * 1024 * 2);//2 Megabytes max html file size

function sanitizeFileName($file, $allowedExtension = 'html') {
	//sanitize, remove double dot .. and remove get parameters if any
	$file = __DIR__ . '/' . preg_replace('@\?.*$@' , '', preg_replace('@\.{2,}@' , '', preg_replace('@[^\/\\a-zA-Z0-9\-\._]@', '', $file)));
	
	//allow only .html extension
	if ($allowedExtension) {
		$file = preg_replace('/\.[^.]+$/', '', $file) . ".$allowedExtension";
	}
	return $file;
}

function showError($error) {
	header($_SERVER['SERVER_PROTOCOL'] . ' 500 Internal Server Error', true, 500);
	die($error);
}

$file   = '';
$action = '';

if (isset($_POST['startTemplateUrl']) && !empty($_POST['startTemplateUrl'])) {
	$startTemplateUrl = sanitizeFileName($_POST['startTemplateUrl']);
	$html = file_get_contents($startTemplateUrl);
} else if (isset($_POST['html'])){
	$html = $_POST['html'];
}

if (isset($_REQUEST['file'])) {
	$pid = strip_tags(htmlentities(trim(stripslashes($_REQUEST['file']))));
}

//$html = extractCleanBodyInnerHtml($html);

$cleanHtml = extractCleanBodyInnerHtml($html, $tdata);

// Save $cleanHtml to DB


$html = $cleanHtml;

$vsql = "SELECT * FROM `site_data` WHERE `admin_id` = '".$uid."' AND `site_id`='".$sid."' AND `page_id`='".$pid."'";
$db->query($vsql);
$taken = $db->num_rows();
if($taken < 1)
{
$serial = 1;

$sql = "INSERT INTO site_data 
(admin_id, site_id, page_id, css_name, serial, data_title, data_code, data_type, time_added, visible_for, join_back, is_deleted)
VALUES (
'$uid','$sid','$pid','','$serial','code','".mysqli_real_escape_string($con,$html)."',
'code','".time()."','all','','no'
)";

$db->query($sql);



echo "<div style='border: 3px solid blue;margin:10px;padding:10px;color:white;background:green;' class='ok' align='center'>
New Data Saved to File.</div>";
}
else
{
if($taken ==1)
{
    
    
    
 $sql = "UPDATE `site_data` 
        SET `data_code` = ? 
        WHERE `admin_id` = ? AND `site_id` = ? AND `page_id` = ?";

$stmt = mysqli_prepare($con, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "siii", $html, $uid, $sid, $pid);

    if (mysqli_stmt_execute($stmt)) {
        echo "<div style='border: 3px solid blue;margin:10px;padding:10px;color:white;background:green;' class='ok' align='center'>
        Data Updated and saved to File.</div>";
    } else {
        echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
        Error Saving File (Execute).</div>";
    }

    mysqli_stmt_close($stmt);
} else {
    echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
    Error Saving File (Prepare).</div>";
}





}
else
{
$dsql = "SELECT `id` FROM `site_data` WHERE `admin_id` = '".$uid."' AND `site_id`='".$sid."' AND `page_id`='".$pid."' order by `id` DESC limit 1";
$ddata = mysqli_fetch_array(mysqli_query($con,$dsql));
   
$sql = "UPDATE `site_data` SET `data_code`='".$html."' WHERE `id` = '".$ddata['id']."' AND `admin_id`='".$uid."' AND `site_id`='".$sid."' AND `page_id`='".$pid."'";
if(mysqli_query($con,$sql))
{

echo "<div style='border: 3px solid blue;margin:10px;padding:10px;color:white;background:green;' class='ok' align='center'>
Last File Saved.</div>";
}
else
{
echo "<div style='border: 3px solid blue;margin:10px;padding:10px;' class='error' align='center'>
Error Saving File.</div>";
}
}
}
?>