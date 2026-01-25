<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session1.php';
include_once '../modules/db_module.php';

session_start();

/* 🔐 AUTH CHECK */
if (!isset($_SESSION['uid'])) {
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
$pid = (int) ($_GET['pid'] ?? 0);

$pages = [];
$firstPage = null;

/* ✅ CORRECT SQL */
$sql = "
    SELECT id, page_type, page_title
    FROM pages
    WHERE admin_id = $uid
      AND site_id = $sid
      AND is_deleted = 'no'
    ORDER BY id ASC
";

$res = mysqli_query($con, $sql);

while ($row = mysqli_fetch_assoc($res)) {

    /* ✅ BUILD PAGE NAME & FILE */
    $pageName = trim($row['page_type']);           // unique key
    $fileName = $pageName . '.html';

    $pages[$pageName] = [
        "name"        => $pageName,
        "filename"    => $fileName,
        "file"        => $fileName,
       "url" => "loadhtml.php?pid=$pid&sid=$sid&uhash=" . session_id(),
        "title"       => $row['page_title'] ?: ucfirst($pageName),
        "folder"      => null,
        "description" => "Page"
    ];

    /* ✅ FIRST PAGE FROM PID */
    if ($row['id'] == $pid) {
        $firstPage = $pageName;
    }
}

/* ✅ SAFE FALLBACK */
if (!$firstPage && !empty($pages)) {
    $firstPage = array_key_first($pages);
}

/* ✅ JSON FOR VVVEB */
echo json_encode([
    "pages"     => $pages,
    "firstPage" => $firstPage
], JSON_UNESCAPED_SLASHES);
