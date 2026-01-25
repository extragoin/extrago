<?php

include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session1.php';
include_once '../modules/db_module.php';

session_start();

/* 🔐 AUTH CHECK */
if (!isset($_SESSION['uid']) || ($_REQUEST['uhash'] ?? '') !== session_id()) {
    header("location: ../logout.php");
    exit;
}

$uid = (int) $_SESSION['uid'];

/* 🔐 SITE ID */
if (!isset($_GET['sid']) || !is_numeric($_GET['sid'])) {
    header("location: ../logout.php");
    exit;
}

$sid = (int) $_GET['sid'];
$_SESSION['sid'] = $sid;

/* 🔹 PAGE LOAD PARAMS */
$pid = (isset($_GET['pid']) && is_numeric($_GET['pid'])) ? (int)$_GET['pid'] : 0;

/* 🔐 PLAN CHECK */
$usql  = "SELECT * FROM web_admin WHERE id = $uid";
$udata = mysqli_fetch_assoc(mysqli_query($con, $usql));

if (time() >= $udata['expiry_date']) {
    header("location: ../cpanel.php?uhash=" . session_id() . "&info=10");
    exit;
}

/* 🔐 DOMAIN CHECK */
$vsql = "SELECT id FROM sdomain WHERE id = $sid AND admin_id = $uid";
$db->query($vsql);

if ($db->num_rows() !== 1) {
    header("location: ../logout.php");
    exit;
}

/* 🔹 FETCH PAGES */
$sql = "
    SELECT id, page_type, page_title
    FROM pages
    WHERE admin_id = $uid
      AND site_id = $sid
      AND is_deleted = 'no'
    ORDER BY id ASC
";

$result = mysqli_query($con, $sql);

/* 🔹 LOAD EDITOR HTML */
$html  = file_get_contents('editor.html');
$files = '';

/* 🔹 ALL PAGES LIST (ONLY SOURCE) */
while ($info = mysqli_fetch_assoc($result)) {

    $pageId = (int) $info['id'];
    $url = "loadhtml.php?pid=$pageId&sid=$sid&uhash=" . session_id();

    $files .= "{
        name:'{$info['page_type']}',
        file:'$pageId',
        title:'{$info['page_title']}',
        url:'$url',
        pid:'$pageId',
        newpid:'$pageId'
    },";
}

/* 🔹 INJECT INTO EDITOR */
$html = str_replace('(pages);', "([$files]);", $html);

echo $html;
