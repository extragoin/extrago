<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/time_ago.php';

// Inputs: imid = image manager ID, limit = per page, page = current page
$imid  = isset($_GET['imid']) ? (int)$_GET['imid'] : 0;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Get total number of images
$total = 0;
$stmt = $con->prepare("SELECT COUNT(*) FROM images WHERE img_manager_id = ?");
$stmt->bind_param("i", $imid);
$stmt->execute();
$stmt->bind_result($total);
$stmt->fetch();
$stmt->close();

// Get images with pagination
$images = [];
$stmt = $con->prepare("SELECT url, root_dir FROM images WHERE img_manager_id = ? AND is_visible = 'yes' ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bind_param("iii", $imid, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $images[] = [
        'img' => $row['url'],
        'root_dir' => $row['root_dir']
    ];
}
$stmt->close();

// Output JSON
echo json_encode([
    'images' => $images,
    'total' => $total
]);

$con->close();
?>