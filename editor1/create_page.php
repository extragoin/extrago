<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Includes and session
include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session1.php';
include_once '../modules/db_module.php';
session_start();

header('Content-Type: application/json');

// Check session
if (!isset($_SESSION['uid']) || $_POST['uhash'] !== session_id()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$uid = intval($_SESSION['uid']);
$sid = isset($_POST['sid']) && is_numeric($_POST['sid']) ? intval($_POST['sid']) : 0;
$pageName = trim($_POST['name'] ?? '');

// Validate SID
if (!$sid || !$pageName) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

// Check domain ownership
$checkStmt = $con->prepare("SELECT id FROM sdomain WHERE id = ? AND admin_id = ?");
$checkStmt->bind_param("ii", $sid, $uid);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows !== 1) {
    echo json_encode(['success' => false, 'message' => 'Invalid domain or unauthorized access.']);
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






// Insert new page
$insertStmt = $con->prepare("INSERT INTO pages (page_title, admin_id, site_id, is_deleted) VALUES (?, ?, ?, 'no')");
$insertStmt->bind_param("sii", $pageName, $uid, $sid);
$insertStmt->execute();

if ($insertStmt->affected_rows === 1) {
    $pid = $insertStmt->insert_id;
    echo json_encode(['success' => true, 'pid' => $pid]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to create page.']);
}
?>
