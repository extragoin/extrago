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

// Validate PID
if (!isset($_REQUEST['pid']) || !is_numeric($_REQUEST['pid'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid PID.'
    ]);
    exit;
}
$pid = intval($_REQUEST['pid']);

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

    // Fetch HTML and CSS from site_data
    $stmt = $con->prepare("SELECT data_code, data_css FROM site_data WHERE page_id = ?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $dataResult = $stmt->get_result();

    $html = '';
    $css = '';

    while ($row = $dataResult->fetch_assoc()) {
        $html .= $row['data_code'] ?? '';
        $css  .= $row['data_css'] ?? '';
    }

    // Decode HTML and CSS
    $htm = htmlspecialchars_decode($html);
    $cs  = htmlspecialchars_decode($css);

    // Fetch head_code separately
    $headStmt = $con->prepare("SELECT data_code FROM head_data WHERE theme_id = ?");
    $headStmt->bind_param("i", $domainData['theme_id']);
    $headStmt->execute();
    $headResult = $headStmt->get_result();

    $head_code = '';
    while ($headRow = $headResult->fetch_assoc()) {
        $head_code .= htmlspecialchars_decode($headRow['data_code']);
    }
    
    
        
//custom head data
$html_sql = "SELECT `custom_head_code` FROM `pages` WHERE `id` = '".$pid."'";
$html_result = mysqli_query($con,$html_sql);
while($html_data = mysqli_fetch_array($html_result))
{
$head_code .= htmlspecialchars_decode($html_data['custom_head_code']);
}




$head_ssql = "SELECT `data_code_footer` FROM `head_data` WHERE `theme_id` = '".$domainData['theme_id']."'";
$head_sresult = mysqli_query($con,$head_ssql);
while($head_sdata = mysqli_fetch_array($head_sresult))
{
$htm .= htmlspecialchars_decode($head_sdata['data_code_footer']);
}


    
//custom head data
$html_sql = "SELECT `custom_foot_code` FROM `pages` WHERE `id` = '".$pid."'";
$html_result = mysqli_query($con,$html_sql);
while($html_data = mysqli_fetch_array($html_result))
{
$htm .= htmlspecialchars_decode($html_data['custom_foot_code']);
}



    // Send final response
    echo json_encode([
        'success' => true,
        'html' => $htm,
        'css' => $cs,
        'head_code' => $head_code
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>