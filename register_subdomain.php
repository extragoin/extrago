<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';
include_once 'modules/time_ago.php';

session_start();
header("Content-Type: application/json; charset=UTF-8");

// Verify login
if (empty($_SESSION['uid'])) {
    echo json_encode(["status" => "unauthorized", "message" => "Session expired. Please log in again."]);
    exit;
}

$uid = intval($_SESSION['uid']);
$sdomain = strtolower(trim($_POST['sdomain'] ?? ''));
$domain1 = trim($_POST['domain'] ?? '');
$domain = $var['app_url'];
$tsp = time();

// Basic validation
if ($sdomain === '' || $domain1 === '') {
    echo json_encode(["status" => "error", "message" => "Please enter a subdomain name."]);
    exit;
}

if (strlen($sdomain) < 3 || strlen($sdomain) > 40) {
    echo json_encode(["status" => "error", "message" => "Subdomain must be between 3–40 characters."]);
    exit;
}

if ($domain1 !== $domain) {
    echo json_encode(["status" => "error", "message" => "Invalid main domain."]);
    exit;
}

if (!preg_match('/^[a-z0-9-]+$/', $sdomain)) {
    echo json_encode(["status" => "error", "message" => "Invalid characters in subdomain. Use a-z, 0-9, and '-' only."]);
    exit;
}

// Fetch user info
$user = $con->prepare("SELECT id, plan_id, expiry_date FROM web_admin WHERE id = ?");
$user->bind_param("i", $uid);
$user->execute();
$udata = $user->get_result()->fetch_assoc();
$user->close();

if (!$udata) {
    echo json_encode(["status" => "error", "message" => "User not found."]);
    exit;
}

// Check plan validity
if ($tsp >= intval($udata['expiry_date'])) {
    echo json_encode(["status" => "error", "message" => "Plan expired. Please renew your account."]);
    exit;
}

// Fetch plan details
$plan = $con->prepare("SELECT sites FROM user_plan WHERE id = ?");
$plan->bind_param("i", $udata['plan_id']);
$plan->execute();
$plandata = $plan->get_result()->fetch_assoc();
$plan->close();

if (!$plandata) {
    echo json_encode(["status" => "error", "message" => "Plan not found."]);
    exit;
}

// Check if subdomain already exists
$check = $con->prepare("SELECT id FROM sdomain WHERE subdomain = ?");
$check->bind_param("s", $sdomain);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "This subdomain '{$sdomain}.{$domain}' is already registered."]);
    $check->close();
    exit;
}
$check->close();

// Check site count
$count = $con->prepare("SELECT COUNT(*) FROM sdomain WHERE admin_id = ?");
$count->bind_param("i", $uid);
$count->execute();
$count->bind_result($num_sites);
$count->fetch();
$count->close();

if ($num_sites >= intval($plandata['sites'])) {
    echo json_encode(["status" => "error", "message" => "Only {$plandata['sites']} websites are allowed in this account."]);
    exit;
}

// Create data managers
$titlePrefix = ucfirst($sdomain);

// Post manager
$stmt = $con->prepare("INSERT INTO data_manager(admin_id, site_id, title, manager_type, time_added, locked, tag, is_visible, is_deleted)
                       VALUES (?, '', ?, 'post', ?, 'yes', ?, 'yes', 'no')");
$title = "$titlePrefix - Post Manager";
$tag = $title;
$stmt->bind_param("isis", $uid, $title, $tsp, $tag);
$stmt->execute();
$pmid = $stmt->insert_id;
$stmt->close();

// Image manager
$stmt = $con->prepare("INSERT INTO data_manager(admin_id, site_id, title, manager_type, time_added, locked, tag, is_visible, is_deleted)
                       VALUES (?, '', ?, 'image', ?, 'yes', ?, 'yes', 'no')");
$title = "$titlePrefix - Image Manager";
$tag = $title;
$stmt->bind_param("isis", $uid, $title, $tsp, $tag);
$stmt->execute();
$imid = $stmt->insert_id;
$stmt->close();

// Insert new subdomain
$insert = $con->prepare("INSERT INTO sdomain(admin_id, pmid, imid, prid, site_catid, theme_id, subdomain, reg_time, domain, added_domain, domain_to_ip, domain_to_sitename, is_active, is_working)
                         VALUES (?, ?, ?, '', '', '', ?, ?, ?, '', '', '', 'yes', '')");
$insert->bind_param("iiisss", $uid, $pmid, $imid, $sdomain, $tsp, $domain);

if ($insert->execute()) {
    $sid = $con->insert_id; // get last inserted ID
    $_SESSION['sid'] = $sid;
    echo json_encode([
        "status" => "success",
        "sid" => $sid,
        "message" => "Subdomain registered successfully."
    ]);

    
    
//to admin
$message = "<div align='center'><b>New Domain Created</b></div><br/>
<table style'border:5px solid green;margin:10px;padding:30px;background:lightblue;'>
<tr><td></td></tr>
<tr><td><b>Domain is:</b></td><td> https://".$sdomain.".extrago.in </td></tr>
</table>
<br/><b>Regards ".$var['app_name']." Admin</b>";


$subject = "New Domain registered at ".$var['app_name']."";

$from = "admin@extrago.in";
$reply = "joinldwap@gmail.com";
$headers  = "From: " . strip_tags($from) . "\r\n";
$headers .= "Reply-To: " . strip_tags($reply) . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$email1 = "joinldwap@gmail.com";

mail($email1,$subject,$message,$headers);



    
    
    
    
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Error creating subdomain: " . $insert->error
    ]);
}
$insert->close();
?>
