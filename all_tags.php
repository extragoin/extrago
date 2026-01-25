<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/time_ago.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$cid = isset($_GET['cid']) ? (int)$_GET['cid'] : 0;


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

    // Decode HTML entities so <br> renders as HTML
    $post['description'] = showBBcodes(htmlspecialchars_decode($post['description'], ENT_QUOTES));
}
$cid = isset($_GET['cid']) ? (int)$_GET['cid'] : 0;

$cat = null;

if ($cid > 0) {

    $stmt = $con->prepare("
        SELECT 
            id,
            cat_name,
            tag,
            manager_id,
            manager_type,
            time_added
        FROM cat
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->bind_param("i", $cid);
    $stmt->execute();
    $result = $stmt->get_result();
    $cat = $result->fetch_assoc();
    $stmt->close();
}

if ($cat) {

    $cat['cat_name'] = htmlspecialchars($cat['cat_name'], ENT_QUOTES, 'UTF-8');
    $cat['tag']      = htmlspecialchars($cat['tag'], ENT_QUOTES, 'UTF-8');
    $cat['time']     = htmlspecialchars(ago($cat['time_added']));

}






/* ===============================
   🔹 TAG PLACEHOLDERS (STAG)
   =============================== */

$stag = [

/* SITE & DOMAIN */
'::sdomain::','::domain::','::site_domain::','::base_url::',
'::full_url::','::current_url::','::protocol::','::host::',

/* DATE & TIME */
'::year::','::month::','::day::','::date::','::time::',
'::datetime::','::timestamp::','::ctime::','::week::','::timezone::',

/* PAGE DATA */
'::page_id::','::page_title::','::page_slug::','::page_type::',
'::page_url::','::pmid::','::imid::','::page_status::',
'::page_created::','::page_updated::',

/* SITE BRANDING */
'::sitename::','::sitename_upper::','::sitename_lower::',
'::tagline::','::logo::','::favicon::','::copyright::','::author::',

/* USER & SESSION */
'::user_id::','::username::','::user_email::','::user_role::',
'::is_logged_in::','::session_id::','::login_time::',
'::user_status::','::last_login::','::account_type::',

/* VISITOR */
'::ip::','::user_agent::','::browser::','::os::',
'::referrer::','::device::','::language::',

/* SECURITY */
'::csrf_token::','::auth_hash::','::uhash::','::nonce::',
'::random_6::','::random_10::','::md5_time::','::sha1_time::',

/* CMS / POST CONTENT */
'::post_count::','::page_count::','::comment_count::',
'::today_visits::','::total_visits::','::category::',
'::tags::','::search_query::',
'::post_id::','::post_title::','::post_time::','::post_visits::',
'::post_dir::','::post_img::','::post_description::','::cat_name::','::catid::'
];


/* ===============================
   🔹 TAG VALUES (RTAG)
   =============================== */

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? '';
$uri      = $_SERVER['REQUEST_URI'] ?? '';

$rtag = [

/* SITE & DOMAIN */
$subdomain_data['subdomain'] ?? '',
$subdomain_data['domain'] ?? '',
($subdomain_data['subdomain'] ?? '').'.'.($subdomain_data['domain'] ?? ''),
"$protocol://$host",
"$protocol://$host$uri",
$uri,
$protocol,
$host,

/* DATE & TIME */
date('Y'), date('m'), date('d'), date('d-m-Y'), date('H:i:s'),
date('Y-m-d H:i:s'), time(), date('h:i A'), date('W'), date_default_timezone_get(),

/* PAGE DATA */
$pid ?? 0,
$page_title ?? '',
$page_slug ?? '',
$page_type ?? '',
$page_url ?? '',
$pmid ?? 0,
$imid ?? 0,
$page_status ?? '',
$page_created ?? '',
$page_updated ?? '',

/* SITE BRANDING */
$sitename ?? '',
strtoupper($sitename ?? ''),
strtolower($sitename ?? ''),
$tagline ?? '',
$logo ?? '',
$favicon ?? '',
'© '.date('Y').' '.($sitename ?? ''),
$author ?? '',

/* USER & SESSION */
$_SESSION['uid'] ?? 0,
$_SESSION['username'] ?? '',
$_SESSION['email'] ?? '',
$_SESSION['role'] ?? '',
isset($_SESSION['uid']) ? 'yes' : 'no',
session_id(),
$_SESSION['login_time'] ?? '',
$_SESSION['status'] ?? '',
$_SESSION['last_login'] ?? '',
$_SESSION['account_type'] ?? '',

/* VISITOR */
$_SERVER['REMOTE_ADDR'] ?? '',
$_SERVER['HTTP_USER_AGENT'] ?? '',
$browser ?? '',
$os ?? '',
$_SERVER['HTTP_REFERER'] ?? 'direct',
($is_mobile ?? false) ? 'mobile' : 'desktop',
$_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '',

/* SECURITY */
$_SESSION['csrf'] ?? '',
md5(session_id()),
session_id(),
bin2hex(random_bytes(8)),
random_int(100000, 999999),
bin2hex(random_bytes(5)),
md5(time()),
sha1(time()),

/* CMS / POST CONTENT */
$post_count ?? 0,
$page_count ?? 0,
$comment_count ?? 0,
$today_visits ?? 0,
$total_visits ?? 0,
$category ?? '',
$tags ?? '',
$_GET['q'] ?? '',
$id,
$post['title'] ?? '',
$post['time'] ?? '',
$post['visits'] ?? 0,
$post['root_dir'] ?? '',
$post['img'] ?? '',
$post['description'] ?? '',
$cat['cat_name'] ?? '',
$cid
];


/* ===============================
   🔹 SAFE HTML REPLACEMENT
   =============================== */

$rtag = array_map(
    static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'),
    $rtag
);

//$content = str_replace($stag, $rtag, $html);
