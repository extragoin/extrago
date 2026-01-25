<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/time_ago.php';

//BBCode Parser function
	function showBBcodes($text) {
	// NOTE : I had to update this sample code with below line to prevent obvious attacks as pointed out by many users.
	// Always ensure that user inputs are scanned and filtered properly.
	$text = $text;
	// BBcode array
	$find = array(
	'~\[b\](.*?)\[/b\]~s',
	'~\[i\](.*?)\[/i\]~s',
	'~\[u\](.*?)\[/u\]~s',
	'~\[quote\](.*?)\[/quote\]~s',
	'~\[size=(.*?)\](.*?)\[/size\]~s',
	'~\[color=(.*?)\](.*?)\[/color\]~s',
	'~\[url\]((?:ftp|https?)://.*?)\[/url\]~s',
	'~\[img\](https?://.*?\.(?:jpg|jpeg|gif|png|bmp))\[/img\]~s',
    '~\[br\](.*?)\[/br\]~s',
    '~\[hr\](.*?)\[/hr\]~s',
    '~\[h2\](.*?)\[/h2\]~s',
    '~\[h1\](.*?)\[/h1\]~s'
	);
	// HTML tags to replace BBcode
	$replace = array(
	'<b>$1</b>',
	'<i>$1</i>',
	'<span style="text-decoration:underline;">$1</span>',
	'<pre>$1</'.'pre>',
	'<span style="font-size:$1px;">$2</span>',
	'<span style="color:$1;">$2</span>',
	'<a target="_blank" href="$1"><b>$1</b></a>',
	'<img src="$1" alt=""/>',
    '<br/>',
    '<hr/>',
    '<h2 style="font-weight: bold;">$1</h2>',
    '<h1 style="font-weight: bold;">$1</h1>'
	);
	// Replacing the BBcodes with corresponding HTML tags
	return preg_replace($find,$replace,$text);
	}
	

// Input
$managerId = isset($_GET['manager_id']) ? (int)$_GET['manager_id'] : 0;
$categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Fetch categories for post manager
$catStmt = $con->prepare("SELECT id, cat_name FROM cat WHERE manager_id = ? AND manager_type = 'post'");
$catStmt->bind_param("i", $managerId);
$catStmt->execute();
$catResult = $catStmt->get_result();
$categories = [];
while ($row = $catResult->fetch_assoc()) {
    $categories[] = $row;
}
$catStmt->close();

// Count total posts
if ($categoryId > 0) {
    $totalQuery = $con->prepare("SELECT COUNT(*) FROM posts WHERE post_manager_id = ? AND cat_id = ?");
    $totalQuery->bind_param("ii", $managerId, $categoryId);
} else {
    $totalQuery = $con->prepare("SELECT COUNT(*) FROM posts WHERE post_manager_id = ?");
    $totalQuery->bind_param("i", $managerId);
}
$totalQuery->execute();
$totalQuery->bind_result($total);
$totalQuery->fetch();
$totalQuery->close();

$totalPages = ceil($total / $limit);

// Fetch posts
if ($categoryId > 0) {
    $stmt = $con->prepare("SELECT id, title, description, img, root_dir, visits, time_added FROM posts WHERE post_manager_id = ? AND cat_id = ? ORDER BY id DESC LIMIT ?, ?");
    $stmt->bind_param("iiii", $managerId, $categoryId, $offset, $limit);
} else {
    $stmt = $con->prepare("SELECT id, title, description, img, root_dir, visits, time_added FROM posts WHERE post_manager_id = ? ORDER BY id DESC LIMIT ?, ?");
    $stmt->bind_param("iii", $managerId, $offset, $limit);
}
$stmt->execute();
$result = $stmt->get_result();

$posts = [];
while ($row = $result->fetch_assoc()) {
    $row['title'] = htmlspecialchars($row['title']);
    $row['visits'] = htmlspecialchars($row['visits']);
    $row['img'] = htmlspecialchars($row['img']);
    $row['root_dir'] = htmlspecialchars($row['root_dir']);
    $row['time'] = htmlspecialchars(ago($row['time_added']));

    $fullDescription = showBBcodes($row['description']);
    $shortDescription = mb_substr(strip_tags($fullDescription), 0, 150) . '...';

    $row['description'] = $shortDescription;
    $row['full_description'] = $fullDescription;

    $posts[] = $row;
}
$stmt->close();

// Pagination
$pagination = '<nav><ul class="pagination justify-content-center align-items-center">';
$prev = $page - 1;
$pagination .= '<li class="page-item' . ($page <= 1 ? ' disabled' : '') . '">';
$pagination .= '<a class="page-link" href="#" data-page="' . $prev . '">Previous</a></li>';
$pagination .= '<li class="page-item disabled"><span class="page-link">Page ' . $page . ' of ' . $totalPages . '</span></li>';
$next = $page + 1;
$pagination .= '<li class="page-item' . ($page >= $totalPages ? ' disabled' : '') . '">';
$pagination .= '<a class="page-link" href="#" data-page="' . $next . '">Next</a></li>';
$pagination .= '</ul></nav>';

echo json_encode([
    'posts' => $posts,
    'pagination' => $pagination,
    'categories' => $categories
]);

mysqli_close($con);
?>