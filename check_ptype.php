<?php
// AJAX-safe settings
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: text/plain');

// REQUIRED ONLY
include_once 'modules/variables.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';

session_start();

// session1.php already starts session
if (!isset($_SESSION['uid'])) {
    echo 'error';
    exit;
}

$uid   = (int) $_SESSION['uid'];
$sid   = isset($_POST['sid']) ? (int) $_POST['sid'] : 0;
$ptype = isset($_POST['ptype']) ? strtolower(trim($_POST['ptype'])) : '';

// basic validation
if ($ptype === '' || $sid === 0) {
    echo 'invalid';
    exit;
}

// allowed characters: a-z 0-9 . _ -
if (!preg_match('/^[a-z0-9._-]+$/', $ptype)) {
    echo 'invalid_chars';
    exit;
}

// db check
$stmt = $con->prepare(
    "SELECT id FROM pages
     WHERE admin_id = ?
       AND site_id = ?
       AND page_type = ?
     LIMIT 1"
);

if (!$stmt) {
    echo 'error';
    exit;
}

$stmt->bind_param("iis", $uid, $sid, $ptype);
$stmt->execute();
$stmt->store_result();

echo ($stmt->num_rows > 0) ? 'exists' : 'ok';
exit;
