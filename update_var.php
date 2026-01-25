<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';

header('Content-Type: application/json');
session_start();

$response = ["status" => "error", "message" => "Invalid request."];

// --- Validate session ---
if (!isset($_SESSION['uid']) || !isset($_POST['uhash']) || $_POST['uhash'] != session_id()) {
    $response['message'] = "Unauthorized access. Please login again.";
    echo json_encode($response);
    exit;
}

$uid = htmlentities(trim(addslashes($_SESSION['uid'])));

// --- Validate site ID ---
if (isset($_POST['sid']) && is_numeric($_POST['sid'])) {
    $sid = htmlentities(trim(addslashes($_POST['sid'])));
} else {
    $response['message'] = "Invalid Site ID.";
    echo json_encode($response);
    exit;
}

// --- Validate variable ID ---
if (isset($_POST['vid']) && is_numeric($_POST['vid'])) {
    $vid = intval($_POST['vid']);
} else {
    $response['message'] = "Invalid Variable ID.";
    echo json_encode($response);
    exit;
}

// --- Variable data ---
$vdata = isset($_POST['vdata']) ? $con->real_escape_string(trim($_POST['vdata'])) : "";

// --- Check subdomain ownership ---
$subdomain_sql = "SELECT * FROM `sdomain` WHERE `id` = '$sid' AND `admin_id` = '$uid'";
$subdomain_result = mysqli_query($con, $subdomain_sql);

if (!$subdomain_result || mysqli_num_rows($subdomain_result) != 1) {
    $response['message'] = "Site not found or access denied.";
    echo json_encode($response);
    exit;
}

// --- Validate variable ownership ---
$vstore_sql = "SELECT id FROM `vstore` WHERE `id` = '$vid' AND `admin_id` = '$uid' AND `site_id` = '$sid'";
$vstore_result = mysqli_query($con, $vstore_sql);

if (!$vstore_result || mysqli_num_rows($vstore_result) != 1) {
    $response['message'] = "Invalid variable or unauthorized access.";
    echo json_encode($response);
    exit;
}

// --- Update variable ---
$update_sql = "UPDATE `vstore` SET `var_value` = '$vdata' WHERE `id` = '$vid'";
if (mysqli_query($con, $update_sql)) {
    $response = ["status" => "success", "message" => "Variable updated successfully."];
} else {
    $response['message'] = "Database error occurred. Please try again later.";
}

echo json_encode($response);
exit;
?>
