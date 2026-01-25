<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/time_ago.php';

$manager_id = isset($_GET['manager_id']) ? intval($_GET['manager_id']) : 0;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 50;
$offset = ($page - 1) * $limit;

// Count total
$countStmt = $con->prepare("SELECT COUNT(*) FROM cat WHERE manager_id = ? AND manager_type = 'post'");
$countStmt->bind_param("i", $manager_id);
$countStmt->execute();
$countStmt->bind_result($totalCategories);
$countStmt->fetch();
$countStmt->close();

// Fetch paginated categories
$stmt = $con->prepare("SELECT id, cat_name FROM cat WHERE manager_id = ? AND manager_type = 'post' ORDER BY cat_name LIMIT ? OFFSET ?");
$stmt->bind_param("iii", $manager_id, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

$totalPages = ceil($totalCategories / $limit);

echo json_encode([
    'categories' => $categories,
    'total_pages' => $totalPages,
    'current_page' => $page
]);

mysqli_close($con);
?>