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

// Validate session
if (!isset($_SESSION['uid']) || $_POST['uhash'] !== session_id()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized session']);
    exit;
}

$uid = intval($_SESSION['uid']);
$sid = isset($_POST['sid']) && is_numeric($_POST['sid']) ? intval($_POST['sid']) : 0;
$pid = isset($_POST['pid']) && is_numeric($_POST['pid']) ? intval($_POST['pid']) : 0;
$html = $_POST['html'] ?? '';

if (preg_match('/<body\b[^>]*>(.*?)<\/body>/is', $html, $match)) {
    $html = $match[1];
} else {
    $html = $_POST['html']; // or handle the error accordingly
}

$html = htmlspecialchars($html);
$css  = $_POST['css'] ?? '';
$css = htmlspecialchars($css);



// Basic validation
if (!$sid || !$pid || empty($html)) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Check domain ownership
$checkStmt = $con->prepare("SELECT id FROM sdomain WHERE id = ? AND admin_id = ?");
$checkStmt->bind_param("ii", $sid, $uid);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows !== 1) {
    echo json_encode(['success' => false, 'message' => 'Invalid domain or unauthorized access']);
    exit;
}


// Delete existing content for the page
$deleteStmt = $con->prepare("DELETE FROM site_data WHERE page_id = ?");
$deleteStmt->bind_param("i", $pid);
$deleteStmt->execute();


// Insert new content

$insertStmt = $con->prepare("INSERT INTO site_data (admin_id, site_id, page_id, data_code, data_css) VALUES (?, ?, ?, ?, ?)");
$insertStmt->bind_param("iiiss", $uid, $sid, $pid, $html, $css);
$insertStmt->execute();


echo json_encode(['success' => true, 'message' => 'Page saved successfully']);
?>
