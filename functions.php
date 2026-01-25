<?php



include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';
include_once 'modules/time_ago.php';

function renderPosts($matches) {
    global $con;

    $manager_id = (int)$matches[1];
    $limit      = (int)$matches[2];
    $template   = trim($matches[3]);

    $pageParam = 'page' . $manager_id;
    $page      = isset($_GET[$pageParam]) && $_GET[$pageParam] > 0 ? (int)$_GET[$pageParam] : 1;
    $offset    = ($page - 1) * $limit;

    $stmt = $con->prepare("
        SELECT id, title, description, img, root_dir, visits, time_added
        FROM posts
        WHERE post_manager_id = ?
        ORDER BY id DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("iii", $manager_id, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    $output = '';

    while ($row = $result->fetch_assoc()) {
        $item = $template;

        foreach ($row as $key => $value) {

            // ✅ INT UNIX timestamp handling
            if ($key === 'time_added') {

                $ts = (int)$value;

                if ($ts > 0) {
                    $formatted = date('d M Y, h:i A', $ts);
                    $date      = date('d M Y', $ts);
                    $time      = date('h:i A', $ts);
                } else {
                    $formatted = '<!-- no time -->';
                    $date = $time = '';
                }

                $item = str_replace('@time_added@', $formatted, $item);
                $item = str_replace('@time_added_date@', $date, $item);
                $item = str_replace('@time_added_time@', $time, $item);

                continue;
            }

            // normal fields
            $item = str_replace(
                '@' . $key . '@',
                htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'),
                $item
            );
        }

        $output .= $item;
    }

    return $output;
}


/*
function renderPostPagination($matches) {
    global $con;

    $manager_id = intval($matches[1]);
    $template = trim($matches[2]);
    $limit = 5;

    $stmt = $con->prepare("SELECT COUNT(*) as total FROM posts WHERE post_manager_id=?");
    $stmt->bind_param("i", $manager_id);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];

    $pages = ceil($total / $limit);
    $output = '';

    $pageParam = 'page' . $manager_id;

    for ($i = 1; $i <= $pages; $i++) {
        $item = str_replace('@page@', $i, $template);
        $item = str_replace('@param@', $pageParam, $item);
        $output .= $item;
    }

    return $output;
}
*/


//new test
function renderPostPagination($matches) {
    global $con;

    $manager_id = intval($matches[1]);
    $limit      = isset($matches[2]) ? intval($matches[2]) : 5;
    $template   = trim($matches[3]);

    // --- Get total posts ---
    $stmt = $con->prepare("SELECT COUNT(*) AS total FROM posts WHERE post_manager_id=?");
    $stmt->bind_param("i", $manager_id);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $pages     = max(1, ceil($total / $limit));
    $pageParam = 'page' . $manager_id;

    // --- Current page ---
    $current = isset($_GET[$pageParam]) ? max(1, intval($_GET[$pageParam])) : 1;
    if ($current > $pages) $current = $pages;

    // --- Calculate key page numbers ---
    $first = 1;
    $last  = $pages;
    $prev  = ($current > 1) ? $current - 1 : 1;
    $next  = ($current < $pages) ? $current + 1 : $pages;

    // --- Replace single-value placeholders ---
    $replaced = str_replace(
        ['@param@', '@firstpage@', '@lastpage@', '@currentpage@', '@prevpage@', '@nextpage@', '@totalpages@'],
        [$pageParam, $first, $last, $current, $prev, $next, $pages],
        $template
    );

    // --- Loop pages (@loop@ ... @endloop@) ---
    if (preg_match('/@loop@(.*?)@endloop@/s', $replaced, $loopMatch)) {
        $loopTemplate = $loopMatch[1];
        $loopOutput   = '';

        for ($i = 1; $i <= $pages; $i++) {
            $item = str_replace(
                ['@page@', '@param@', '@iscurrent@'],
                [$i, $pageParam, ($i == $current ? 'active' : '')],
                $loopTemplate
            );
            $loopOutput .= $item;
        }

        $replaced = preg_replace('/@loop@.*?@endloop@/s', $loopOutput, $replaced);
    }

    return $replaced;
}


function renderCategories($matches) {
    global $con;

    $manager_id = intval($matches[1]);
    $limit = intval($matches[2]);
    $template = trim($matches[3]);

    $pageParam = 'cat_page' . $manager_id;
    $page = isset($_GET[$pageParam]) ? intval($_GET[$pageParam]) : 1;
    $offset = ($page - 1) * $limit;

    $stmt = $con->prepare("SELECT cat_name AS category_name, id 
                           FROM cat WHERE manager_id=? AND manager_type='post' 
                           ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("iii", $manager_id, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    $output = '';
    while ($row = $result->fetch_assoc()) {
        $item = $template;
        foreach ($row as $key => $value) {
            $item = str_replace('@' . $key . '@', htmlspecialchars($value), $item);
        }
        $output .= $item;
    }
    return $output;
}

//new
function renderCategoryPagination($matches) {
    global $con;

    $manager_id = intval($matches[1]);
    $limit      = isset($matches[2]) ? intval($matches[2]) : 10;
    $template   = trim($matches[3]);

    // --- Get total categories ---
    $stmt = $con->prepare(
        "SELECT COUNT(*) AS total 
         FROM cat 
         WHERE manager_id=? AND manager_type='post'"
    );
    $stmt->bind_param("i", $manager_id);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $pages     = max(1, ceil($total / $limit));
    $pageParam = 'cat_page' . $manager_id;

    // --- Current page ---
    $current = isset($_GET[$pageParam]) ? max(1, intval($_GET[$pageParam])) : 1;
    if ($current > $pages) $current = $pages;

    // --- Page helpers ---
    $first = 1;
    $last  = $pages;
    $prev  = ($current > 1) ? $current - 1 : 1;
    $next  = ($current < $pages) ? $current + 1 : $pages;

    // --- Replace static placeholders ---
    $replaced = str_replace(
        ['@param@', '@firstpage@', '@lastpage@', '@currentpage@', '@prevpage@', '@nextpage@', '@totalpages@'],
        [$pageParam, $first, $last, $current, $prev, $next, $pages],
        $template
    );

    // --- Loop section ---
    if (preg_match('/@loop@(.*?)@endloop@/s', $replaced, $loopMatch)) {
        $loopTemplate = $loopMatch[1];
        $loopOutput   = '';

        for ($i = 1; $i <= $pages; $i++) {
            $item = str_replace(
                ['@page@', '@param@', '@iscurrent@'],
                [$i, $pageParam, ($i == $current ? 'active' : '')],
                $loopTemplate
            );
            $loopOutput .= $item;
        }

        $replaced = preg_replace('/@loop@.*?@endloop@/s', $loopOutput, $replaced);
    }

    return $replaced;
}

function renderImages($matches) {
    global $con;

    $manager_id = intval($matches[1]);
    $limit = intval($matches[2]);
    $template = trim($matches[3]);

    $pageParam = 'img_page' . $manager_id;
    $page = isset($_GET[$pageParam]) ? intval($_GET[$pageParam]) : 1;
    $offset = ($page - 1) * $limit;

    $stmt = $con->prepare("SELECT id, cat_id, subcat_id, title, url, root_dir, time_added
                           FROM images
                           WHERE img_manager_id=? AND is_visible='yes'
                           ORDER BY id DESC
                           LIMIT ? OFFSET ?");
    $stmt->bind_param("iii", $manager_id, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    $output = '';
    while ($row = $result->fetch_assoc()) {
        $item = $template;
        foreach ($row as $key => $value) {
            $item = str_replace('@' . $key . '@', htmlspecialchars($value), $item);
        }
        $output .= $item;
    }
    return $output;
}



/*
function renderImagePagination($matches) {
    global $con;

    $manager_id = intval($matches[1]);
    $template = trim($matches[2]);
    $limit = 12;

    $stmt = $con->prepare("SELECT COUNT(*) AS total FROM images WHERE img_manager_id=? AND is_visible='yes'");
    $stmt->bind_param("i", $manager_id);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];

    $pages = ceil($total / $limit);
    $output = '';
    $pageParam = 'img_page' . $manager_id;

    for ($i = 1; $i <= $pages; $i++) {
        $item = str_replace('@page@', $i, $template);
        $item = str_replace('@param@', $pageParam, $item);
        $output .= $item;
    }

    return $output;
}
*/


//new test
function renderImagePagination($matches) {
    global $con;

    $manager_id = intval($matches[1]);
    $limit      = intval($matches[2]);
    $template   = trim($matches[3]);


    // --- Get total images ---
    $stmt = $con->prepare("SELECT COUNT(*) AS total FROM images WHERE img_manager_id=? AND is_visible='yes'");
    $stmt->bind_param("i", $manager_id);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $pages     = max(1, ceil($total / $limit));
    $pageParam = 'img_page' . $manager_id;

    // --- Current page ---
    $current = isset($_GET[$pageParam]) ? max(1, intval($_GET[$pageParam])) : 1;
    if ($current > $pages) $current = $pages;

    // --- Calculate key page numbers ---
    $first = 1;
    $last  = $pages;
    $prev  = ($current > 1) ? $current - 1 : 1;
    $next  = ($current < $pages) ? $current + 1 : $pages;

    // --- Replace special tags (single values) ---
    $replaced = str_replace(
        ['@param@', '@firstpage@', '@lastpage@', '@currentpage@', '@prevpage@', '@nextpage@', '@totalpages@'],
        [$pageParam, $first, $last, $current, $prev, $next, $pages],
        $template
    );

    // --- Generate loop pages (if @loop@...@endloop@ exists) ---
    // Allows you to define a section in your HTML to repeat for each page
    if (preg_match('/@loop@(.*?)@endloop@/s', $replaced, $loopMatch)) {
        $loopTemplate = $loopMatch[1];
        $loopOutput   = '';

        for ($i = 1; $i <= $pages; $i++) {
            $item = str_replace(
                ['@page@', '@param@', '@iscurrent@'],
                [$i, $pageParam, ($i == $current ? 'active' : '')],
                $loopTemplate
            );
            $loopOutput .= $item;
        }

        // Replace the loop section with all pages
        $replaced = preg_replace('/@loop@.*?@endloop@/s', $loopOutput, $replaced);
    }

    return $replaced;
}




function renderImageCategories($matches) {
    global $con;

    $manager_id = intval($matches[1]);
    $limit = intval($matches[2]);
    $template = trim($matches[3]);

    $pageParam = 'imgcat_page' . $manager_id;
    $page = isset($_GET[$pageParam]) ? intval($_GET[$pageParam]) : 1;
    $offset = ($page - 1) * $limit;

    $stmt = $con->prepare("SELECT cat_name AS category_name, id 
                           FROM cat WHERE manager_id=? AND manager_type='image' 
                           ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("iii", $manager_id, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    $output = '';
    while ($row = $result->fetch_assoc()) {
        $item = $template;
        foreach ($row as $key => $value) {
            $item = str_replace('@' . $key . '@', htmlspecialchars($value), $item);
        }
        $output .= $item;
    }
    return $output;
}


function renderImageCategoryPagination($matches) {
    global $con;

    $manager_id = intval($matches[1]);
    $limit      = isset($matches[2]) ? intval($matches[2]) : 10;
    $template   = trim($matches[3]);

    // --- Get total image categories ---
    $stmt = $con->prepare(
        "SELECT COUNT(*) AS total 
         FROM cat 
         WHERE manager_id=? AND manager_type='image'"
    );
    $stmt->bind_param("i", $manager_id);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $pages     = max(1, ceil($total / $limit));
    $pageParam = 'imgcat_page' . $manager_id;

    // --- Current page ---
    $current = isset($_GET[$pageParam]) ? max(1, intval($_GET[$pageParam])) : 1;
    if ($current > $pages) $current = $pages;

    // --- Calculate key page numbers ---
    $first = 1;
    $last  = $pages;
    $prev  = ($current > 1) ? $current - 1 : 1;
    $next  = ($current < $pages) ? $current + 1 : $pages;

    // --- Replace single-value placeholders ---
    $replaced = str_replace(
        ['@param@', '@firstpage@', '@lastpage@', '@currentpage@', '@prevpage@', '@nextpage@', '@totalpages@'],
        [$pageParam, $first, $last, $current, $prev, $next, $pages],
        $template
    );

    // --- Generate loop pages ---
    if (preg_match('/@loop@(.*?)@endloop@/s', $replaced, $loopMatch)) {
        $loopTemplate = $loopMatch[1];
        $loopOutput   = '';

        for ($i = 1; $i <= $pages; $i++) {
            $item = str_replace(
                ['@page@', '@param@', '@iscurrent@'],
                [$i, $pageParam, ($i == $current ? 'active' : '')],
                $loopTemplate
            );
            $loopOutput .= $item;
        }

        // Replace loop section
        $replaced = preg_replace('/@loop@.*?@endloop@/s', $loopOutput, $replaced);
    }

    return $replaced;
}


/*
function renderImageCategoryPagination($matches) {
    global $con;

    $manager_id = intval($matches[1]);
    $template = trim($matches[2]);
    $limit = 10;

    $stmt = $con->prepare("SELECT COUNT(*) as total FROM cat WHERE manager_id=? AND manager_type='image'");
    $stmt->bind_param("i", $manager_id);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];

    $pages = ceil($total / $limit);
    $output = '';
    $pageParam = 'imgcat_page' . $manager_id;

    for ($i = 1; $i <= $pages; $i++) {
        $item = str_replace('@page@', $i, $template);
        $item = str_replace('@param@', $pageParam, $item);
        $output .= $item;
    }

    return $output;
}
*/

function renderPostsByCat($matches) {
    global $con;

    $cat_id     = (int)$matches[1];
    $manager_id = (int)$matches[2];
    $limit      = (int)$matches[3];
    $template   = trim($matches[4]);

$pageParam = 'pmbycat_page' . $manager_id . '_' . $cat_id;

    $page      = isset($_GET[$pageParam]) && $_GET[$pageParam] > 0 ? (int)$_GET[$pageParam] : 1;
    $offset    = ($page - 1) * $limit;

    $stmt = $con->prepare("
        SELECT id, title, description, img, root_dir, visits, time_added
        FROM posts
        WHERE cat_id = ? AND post_manager_id = ?
        ORDER BY id DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("iiii", $cat_id, $manager_id, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    $output = '';

    while ($row = $result->fetch_assoc()) {
        $item = $template;

        foreach ($row as $key => $value) {

            // time formatting
            if ($key === 'time_added') {
                $ts = (int)$value;

                if ($ts > 0) {
                    $item = str_replace('@time_added@', date('d M Y, h:i A', $ts), $item);
                    $item = str_replace('@time_added_date@', date('d M Y', $ts), $item);
                    $item = str_replace('@time_added_time@', date('h:i A', $ts), $item);
                } else {
                    $item = str_replace('@time_added@', '<!-- no time -->', $item);
                    $item = str_replace('@time_added_date@', '', $item);
                    $item = str_replace('@time_added_time@', '', $item);
                }

                continue;
            }

            $item = str_replace(
                '@' . $key . '@',
                htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'),
                $item
            );
        }

        $output .= $item;
    }

    return $output;
}


function renderPostsByCatPagination($matches) {
    global $con;

    $cat_id     = (int)$matches[1];
    $manager_id = (int)$matches[2];
    $limit      = isset($matches[3]) ? (int)$matches[3] : 10;
    $template   = trim($matches[4]);

    // --- Get total posts for category + manager ---
    $stmt = $con->prepare("
        SELECT COUNT(*) AS total
        FROM posts
        WHERE cat_id = ? AND post_manager_id = ?
    ");
    $stmt->bind_param("ii", $cat_id, $manager_id);
    $stmt->execute();
    $total = (int)$stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    if ($total <= $limit) {
        return ''; // no pagination needed
    }

    $pages     = max(1, ceil($total / $limit));
    $pageParam = 'pmbycat_page' . $manager_id . '_' . $cat_id;

    // --- Current page ---
    $current = isset($_GET[$pageParam]) ? max(1, (int)$_GET[$pageParam]) : 1;
    if ($current > $pages) $current = $pages;

    // --- Page numbers ---
    $first = 1;
    $last  = $pages;
    $prev  = ($current > 1) ? $current - 1 : 1;
    $next  = ($current < $pages) ? $current + 1 : $pages;

    // --- Replace single placeholders ---
    $replaced = str_replace(
        [
            '@param@',
            '@firstpage@',
            '@lastpage@',
            '@currentpage@',
            '@prevpage@',
            '@nextpage@',
            '@totalpages@'
        ],
        [
            $pageParam,
            $first,
            $last,
            $current,
            $prev,
            $next,
            $pages
        ],
        $template
    );

    // --- Loop pages ---
    if (preg_match('/@loop@(.*?)@endloop@/s', $replaced, $loopMatch)) {
        $loopTemplate = $loopMatch[1];
        $loopOutput   = '';

        for ($i = 1; $i <= $pages; $i++) {
            $item = str_replace(
                ['@page@', '@param@', '@iscurrent@'],
                [$i, $pageParam, ($i === $current ? 'active' : '')],
                $loopTemplate
            );
            $loopOutput .= $item;
        }

        $replaced = preg_replace('/@loop@.*?@endloop@/s', $loopOutput, $replaced);
    }

    return $replaced;
}




function parseCustomTags($html) {
    // --- POSTS ---
    $html = preg_replace_callback('/\[pm-(\d+)-(\d+)\](.*?)\[\/pm\]/s', 'renderPosts', $html);
    $html = preg_replace_callback('/\[pmpages-(\d+)-(\d+)\](.*?)\[\/pmpages\]/s', 'renderPostPagination', $html);

    // --- POST CATEGORIES ---
    $html = preg_replace_callback('/\[cat-(\d+)-(\d+)\](.*?)\[\/cat\]/s', 'renderCategories', $html);
    $html = preg_replace_callback('/\[catpages-(\d+)-(\d+)\](.*?)\[\/catpages\]/s', 'renderCategoryPagination', $html);

    // --- IMAGES ---
    $html = preg_replace_callback('/\[im-(\d+)-(\d+)\](.*?)\[\/im\]/s', 'renderImages', $html);
    $html = preg_replace_callback('/\[impages-(\d+)-(\d+)\](.*?)\[\/impages\]/s', 'renderImagePagination', $html);

    // --- IMAGE CATEGORIES ---
    $html = preg_replace_callback('/\[imgcat-(\d+)-(\d+)\](.*?)\[\/imgcat\]/s', 'renderImageCategories', $html);
    $html = preg_replace_callback('/\[imgcatpages-(\d+)-(\d+)\](.*?)\[\/imgcatpages\]/s', 'renderImageCategoryPagination', $html);
    
     // ✅ POSTS BY CATEGORY (NEW)
    $html = preg_replace_callback(
        '/\[pmbycat-(\d+)-(\d+)-(\d+)\](.*?)\[\/pmbycat\]/is',
        'renderPostsByCat',
        $html
    );
    $html = preg_replace_callback(
    '/\[pmbycatpages-(\d+)-(\d+)-(\d+)\](.*?)\[\/pmbycatpages\]/is',
    'renderPostsByCatPagination',
    $html
);


    return $html;
}
?>
