<?php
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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo json_encode(['error' => 'Invalid ID']);
    exit;
}

$stmt = $con->prepare("SELECT title, description, img, root_dir, visits, time_added FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();
$stmt->close();

if ($post) {
    $post['title'] = htmlspecialchars($post['title']);
    $post['img'] = htmlspecialchars($post['img']);
    $post['visits'] = htmlspecialchars($post['visits']);
    $post['time'] = htmlspecialchars(ago($post['time_added']));
    $post['full_description'] = showBBcodes(nl2br($post['description']));
    echo json_encode(['post' => $post]);
} else {
    echo json_encode(['error' => 'Post not found']);
}

$con->close();
?>