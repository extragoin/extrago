<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';

header('Content-Type: application/json');
session_start();

$response = ["status" => "error", "message" => "Invalid request."];

// --- Validate session ---
if (!isset($_SESSION['uid']) || !isset($_POST['uhash']) || $_POST['uhash'] !== session_id()) {
    $response['message'] = "Unauthorized access. Please login again.";
    echo json_encode($response);
    exit;
}

$uid = htmlentities(trim(addslashes($_SESSION['uid'])));

// --- Validate Site ID ---
if (!isset($_POST['sid']) || !is_numeric($_POST['sid'])) {
    $response['message'] = "Invalid Site ID.";
    echo json_encode($response);
    exit;
}
$sid = intval($_POST['sid']);

// --- Validate Variable ID ---
if (!isset($_POST['vid']) || !is_numeric($_POST['vid'])) {
    $response['message'] = "Invalid Variable ID.";
    echo json_encode($response);
    exit;
}
$vid = intval($_POST['vid']);

// --- Validate file ---
if (!isset($_FILES['img1']) || $_FILES['img1']['error'] !== UPLOAD_ERR_OK) {
    $response['message'] = "No image selected or upload error.";
    echo json_encode($response);
    exit;
}

// --- Validate site ownership ---
$subdomain_sql = "SELECT id FROM `sdomain` WHERE `id` = '$sid' AND `admin_id` = '$uid' LIMIT 1";
$subdomain_result = mysqli_query($con, $subdomain_sql);
if (!$subdomain_result || mysqli_num_rows($subdomain_result) != 1) {
    $response['message'] = "Site not found or access denied.";
    echo json_encode($response);
    exit;
}

// --- Validate variable ownership ---
$vstore_sql = "SELECT `var_value`, `is_locked` FROM `vstore` 
               WHERE `id` = '$vid' AND `admin_id` = '$uid' AND `site_id` = '$sid' AND `var_type`='image' LIMIT 1";
$vstore_result = mysqli_query($con, $vstore_sql);
if (!$vstore_result || mysqli_num_rows($vstore_result) != 1) {
    $response['message'] = "Invalid variable or unauthorized access.";
    echo json_encode($response);
    exit;
}

$vdata = mysqli_fetch_assoc($vstore_result);
$old_image = $vdata['var_value'];
$is_locked = $vdata['is_locked'];

// --- Validate file type ---
$ext = strtolower(pathinfo($_FILES['img1']['name'], PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
if (!in_array($ext, $allowed)) {
    $response['message'] = "Invalid file type. Allowed: jpg, jpeg, png, gif, webp.";
    echo json_encode($response);
    exit;
}

// --- Prepare upload directory ---
$upload_dir = "logo/";
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

// --- Create unique filename ---
$clean_name = preg_replace("/[^a-zA-Z0-9_\.-]/", "_", basename($_FILES['img1']['name']));
$newName = "var_{$vid}_" . time() . "_" . $clean_name;
$target_path = $upload_dir . $newName;

// --- Upload file ---
if (move_uploaded_file($_FILES['img1']['tmp_name'], $target_path)) {
    // Delete old file if not locked
    if ($is_locked === "no" && !empty($old_image) && file_exists($upload_dir . $old_image)) {
        @unlink($upload_dir . $old_image);
    }

    // Update database
    $update_sql = "UPDATE `vstore` SET `var_value`='$newName', `is_locked`='no' WHERE `id`='$vid' LIMIT 1";
    if (mysqli_query($con, $update_sql)) {
        $response = [
            "status" => "success",
            "message" => "Image updated successfully.",
            "filename" => $newName
        ];
    } else {
        $response['message'] = "Database update failed.";
    }
} else {
    $response['message'] = "Failed to move uploaded file.";
}

echo json_encode($response);
exit;
?>
