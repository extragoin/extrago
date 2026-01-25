<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';

$site_cat_id = isset($_GET['cat_id']) ? (int)$_GET['cat_id'] : 0;
$sid = isset($_GET['sid']) ? $_GET['sid'] : '';
$page = isset($_GET['seepage']) && is_numeric($_GET['seepage']) ? (int)$_GET['seepage'] : 1;

$sql = "SELECT * FROM `theme_cat` WHERE `is_active` = 'yes' AND `cat_id` = '$site_cat_id' ORDER BY `id` DESC";
$result = mysqli_query($con, $sql);
$total_rows = mysqli_num_rows($result);

$page_rows = 20;
$last = ceil($total_rows / $page_rows);
$page = max(1, min($page, $last));
$max = 'LIMIT ' . ($page - 1) * $page_rows . ', ' . $page_rows;

$sql_paginated = "$sql $max";
$result_paginated = mysqli_query($con, $sql_paginated);
$i = (($page - 1) * $page_rows) + 1;
?>

<div class="row">
<?php while ($info = mysqli_fetch_array($result_paginated)): ?>
    <!-- THEME CARD (same as your original block) -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><b>(<?= $i; ?>): </b> <?= $info['theme_name']; ?> </h5>
                <div id="carousel<?= $info['id']; ?>" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner text-center">
                        <div class="carousel-item active">
                            <img width="200" height="200" src="theme_image/<?= $info['theme_img']; ?>" />
                            <p><?= $info['description']; ?></p>
                            <span class="text-success fw-bold">
                                Type: <?= $info['theme_type']; ?> || Price: <?= $info['price']; ?> <?= $info['currency']; ?> <?= $info['payment_type']; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <?php if ($subdomain_data['theme_id'] == $info['id']): ?>
                        <button disabled class='btn btn-primary btn-sm'>Applied</button>
                        <button type="button" class='btn btn-danger btn-sm' data-bs-toggle="modal" data-bs-target="#data3Modal<?= $info['id']; ?>">Remove This Applied Theme</button>
                    <?php else: ?>
                        <a href="demo.php?sdomain=<?= $info['id']; ?>&sid=<?= $sid; ?>&uhash=<?= session_id(); ?>" target="_blank" class='btn btn-primary btn-sm'>Demo</a>
                        <a href="apply_theme.php?sid=<?= $sid; ?>&uhash=<?= session_id(); ?>&tid=<?= $info['id']; ?>&submit=submit" class='btn btn-primary btn-sm'>Apply</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php ++$i; ?>
<?php endwhile; ?>
</div>

<!-- PAGINATION -->
<?php if ($total_rows > 0): ?>
    <div class="row">
        <div class="col-lg-12">
            <nav class="text-center">
                <ul class="pagination justify-content-center">
                    <?php
                    $base_url = htmlspecialchars($_SERVER['PHP_SELF']) . "?uhash=" . session_id() . "&sid=$sid&cat_id=$site_cat_id";
                    if ($page > 1) echo "<li class='page-item'><a class='page-link' href='$base_url&seepage=" . ($page - 1) . "'>« Previous</a></li>";
                    if ($page > 1) echo "<li class='page-item'><a class='page-link' href='$base_url&seepage=" . ($page - 1) . "'>" . ($page - 1) . "</a></li>";
                    echo "<li class='page-item active'><a class='page-link' href='#'>$page</a></li>";
                    if ($page < $last) echo "<li class='page-item'><a class='page-link' href='$base_url&seepage=" . ($page + 1) . "'>" . ($page + 1) . "</a></li>";
                    if ($page < $last) echo "<li class='page-item'><a class='page-link' href='$base_url&seepage=" . ($page + 1) . "'>Next »</a></li>";
                    ?>
                </ul>
            </nav>
        </div>
    </div>
<?php else: ?>
    <p class="text-center">No themes available in this category.</p>
<?php endif; ?>
