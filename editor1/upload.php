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

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}

// Settings
$uploadDenyExtensions  = ['php','js','htm','html','pl','py','sql','cgi','cgl','asp','aspx','net','csv','phtml','php5','PHP','PHP5','PHTML'];
$uploadAllowExtensions = ['ico','jpg','jpeg','png','gif','webp','3gp','mp4','avi','mkv'];
$allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/x-icon'];

function showError($error) {
    header($_SERVER['SERVER_PROTOCOL'] . ' 500 Internal Server Error', true, 500);
    echo json_encode(['success' => false, 'message' => $error]);
    exit;
}

function sanitizeFileName($file) {
    return preg_replace('@\?.*$@', '', preg_replace('@\.{2,}@', '', preg_replace('@[^\/\\a-zA-Z0-9\-\._]@', '', $file)));
}

$folder = "data_image";
define('UPLOAD_FOLDER', $folder);
define('UPLOAD_PATH', "../" . UPLOAD_FOLDER);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        showError("File upload error. Code: " . $_FILES['file']['error']);
    }

    $fileName  = $_FILES['file']['name'];
    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $cleanName = sanitizeFileName($fileName);

    // Validate extension and actual image
    if (in_array($extension, $uploadDenyExtensions) || !getimagesize($_FILES['file']['tmp_name'])) {
        showError("Invalid File Type!");
    }

    // Validate MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $_FILES['file']['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedMimeTypes)) {
        showError("Unsupported image MIME type.");
    }

    // Generate new file name
    $uniqueID = time() . uniqid(rand(), true);
    $newFileName = $uniqueID . '_' . $cleanName;
    $destination = UPLOAD_PATH . '/' . $newFileName;

    // Save to database
    $title = "Image File";
    $stmt = $con->prepare("INSERT INTO images (admin_id, site_id, img_manager_id, title, url, root_dir, tag, html_code, dl_key, time_added, uploaded_by, is_locked, is_visible, is_deleted) VALUES (?, ?, '', ?, ?, ?, 'Image File', '', '', ?, ?, 'no', 'yes', 'no')");
    $time = time();
    $stmt->bind_param("iisssii", $uid, $sid, $title, $newFileName, $folder, $time, $uid);

    if ($stmt->execute()) {
        if (move_uploaded_file($_FILES['file']['tmp_name'], $destination)) {
            
            $path = "/".rtrim($folder, '/') . '/' . ltrim($newFileName, '/');
            echo json_encode([
                'src' => $path
            ]);
        } else {
            showError("Failed to move uploaded file.");
        }
    } else {
        showError("Database insert failed.");
    }
}
?>
