<?php
// Error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

// Includes and session
include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session1.php';
include_once '../modules/db_module.php';
session_start();

// Validate session
if (!isset($_SESSION['uid']) || $_REQUEST['uhash'] !== session_id()) {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access. Please login again.'
    ]);
    exit;
}

$uid = intval($_SESSION['uid']);

// Validate SID
if (!isset($_REQUEST['sid']) || !is_numeric($_REQUEST['sid'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid SID.'
    ]);
    exit;
}
$sid = intval($_REQUEST['sid']);

try {
    // Validate user
    $usql = $con->prepare("SELECT * FROM web_admin WHERE id = ?");
    $usql->bind_param("i", $uid);
    $usql->execute();
    $userResult = $usql->get_result();

    if ($userResult->num_rows !== 1) {
        throw new Exception("User not found.");
    }

    $udata = $userResult->fetch_assoc();

    if (time() >= intval($udata['expiry_date'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Your plan has expired. Please renew to continue.'
        ]);
        exit;
    }

    // Validate domain ownership
    $vsql = $con->prepare("SELECT theme_id FROM sdomain WHERE id = ? AND admin_id = ?");
    $vsql->bind_param("ii", $sid, $uid);
    $vsql->execute();
    $domainResult = $vsql->get_result();

    if ($domainResult->num_rows !== 1) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid domain or unauthorized access.'
        ]);
        exit;
    }

    $domainData = $domainResult->fetch_assoc();
    $_SESSION['sid'] = $sid;

    // Get paginated results
    $page = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 ? intval($_GET['page']) : 1;
    $limit = isset($_GET['limit']) && is_numeric($_GET['limit']) && $_GET['limit'] > 0 ? intval($_GET['limit']) : 20;
    $offset = ($page - 1) * $limit;

    // Fetch images
    
    
    $imgSql = $con->prepare("SELECT url, root_dir FROM images WHERE admin_id = ? ORDER BY id DESC");
    $imgSql->bind_param("i", $uid);
    
    
    $imgSql->execute();
    $res = $imgSql->get_result();

    $images = [];

    while ($row = $res->fetch_assoc()) {
        // Combine root_dir and url to get the full image path
        $path = "/".rtrim($row['root_dir'], '/') . '/' . ltrim($row['url'], '/');
        // Only add src and name to the array, as per GrapesJS requirement
        $images[] = [
            'src' => $path,    // Full URL to image
        ];
    }

    // Send JSON response with only 'src' and 'name'
    echo json_encode($images);
    exit;

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
    exit;
}
?>
