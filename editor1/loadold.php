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

// Validate sid
if (!isset($_REQUEST['sid']) || !is_numeric($_REQUEST['sid'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid SID.'
    ]);
    exit;
}
$sid = intval($_REQUEST['sid']);

// Validate pid
if (!isset($_REQUEST['pid']) || !is_numeric($_REQUEST['pid'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid PID.'
    ]);
    exit;
}
$pid = intval($_REQUEST['pid']);

try {
    // Check user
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

    // Check domain ownership
    $vsql = $con->prepare("SELECT * FROM sdomain WHERE id = ? AND admin_id = ?");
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

    $_SESSION['sid'] = $sid;

    // Fetch HTML and CSS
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
$htm = htmlspecialchars_decode(base64_decode($html));
$cs = htmlspecialchars_decode(base64_decode($css));


$subdomain_sql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."'";
$subdomain_data = mysqli_fetch_array(mysqli_query($con,$subdomain_sql));


$head_sql = "SELECT `data_code` FROM `head_data` WHERE `theme_id` = '".$subdomain_data['theme_id']."'";
$head_sresult = mysqli_query($con,$head_sql);
while($head_sdata = mysqli_fetch_array($head_sresult))
{
$cs .= htmlspecialchars_decode(base64_decode($head_sdata['data_code']));
}







    echo json_encode([
        'success' => true,
        'html' => $htm,
        'css' => $cs
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>
