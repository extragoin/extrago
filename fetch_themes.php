<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';
include_once 'modules/time_ago.php';

session_start();
if (!isset($_SESSION['uid'])) {
    exit;
}

$uid = intval($_SESSION['uid']);
function renderThemes($con, $cat_id, $isAll, $sid, $subdomain_data, $page = 1) {
    $limit = 5;
    $offset = ($page - 1) * $limit;

    $whereClause = $isAll ? "WHERE is_active = 'yes'" : "WHERE is_active = 'yes' AND cat_id = $cat_id";
    $count_query = "SELECT COUNT(*) AS total FROM theme_cat $whereClause";
    $count_result = mysqli_query($con, $count_query);
    $total_themes = mysqli_fetch_assoc($count_result)['total'];
    $total_pages = ceil($total_themes / $limit);

    $theme_query = "SELECT * FROM theme_cat $whereClause ORDER BY id DESC LIMIT $offset, $limit";
    $theme_result = mysqli_query($con, $theme_query);

    if (mysqli_num_rows($theme_result) > 0) {
        $i = $offset + 1;
        
        ?>
        
        
        <div class="row">
          <div class="col-md-12 text-center" align="center">
            <div class="card mb-6">
              <div style="border:2px solid green;" class="card-body">
                <h5 class="card-title"><b>Start with a blank theme</h5>
                <div class="text-center mb-2">
                  <img width="50" height="50" src="/img/icon.jpg" class="img-thumbnail">
                </div>
                <p>Create new pages by yourself and Add your own code.<br/>
                 (Extrago Tags,HTML,CSS,JS,BOOTSTRAP,TAILWIND ETC...)</p>
               
                <div class="text-center">
                  
                    <a href="add_pages.php?sid=<?= $sid; ?>&uhash=<?= session_id() ?>&submit=submit&blank=true"
                       class="btn btn-success btn-sm">Start with a blank theme</a>
               
                </div>
              </div>
            </div>
          </div>
        </div>
        
        
        <?php
        
        
        
        
        
        echo '<div class="row">';
        while ($theme = mysqli_fetch_assoc($theme_result)) {
            ?>
            <div class="col-md-6">
                <div class="card mb-4 theme-card" data-theme="<?= htmlspecialchars($theme['theme_name']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><b>(<?= $i ?>)</b> <?= htmlspecialchars($theme['theme_name']) ?></h5>
                        <div class="text-center mb-2">
                            <img width="200" height="200" src="theme_image/<?= $theme['theme_img'] ?>" class="img-thumbnail">
                        </div>
                        <p><?= htmlspecialchars($theme['description']) ?></p>
                        <p><strong>Type:</strong> <?= $theme['theme_type'] ?> |
                            <strong>Price:</strong> <?= $theme['price'] ?> <?= $theme['currency'] ?> <?= $theme['payment_type'] ?></p>
                        <div class="text-center">
                            <a href="demo.php?sdomain=<?= $theme['id'] ?>&sid=<?= $sid ?>&uhash=<?= session_id() ?>" target="_blank" class="btn btn-info btn-sm">Demo</a>
                            <a href="apply_theme.php?sid=<?= $sid ?>&uhash=<?= session_id() ?>&tid=<?= $theme['id'] ?>&submit=submit" class="btn btn-success btn-sm">Apply</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            $i++;
        }
        echo '</div>';

        // Pagination
        echo '<nav><ul class="pagination justify-content-center">';
        for ($p = 1; $p <= $total_pages; $p++) {
            echo '<li class="page-item' . ($p == $page ? ' active' : '') . '">';
            echo '<a class="page-link page-number" href="#" data-page="' . $p . '" data-cat="' . ($isAll ? 0 : $cat_id) . '">' . $p . '</a></li>';
        }
        echo '</ul></nav>';
    } else {
        echo '<div class="alert alert-warning text-center">No themes found.</div>';
    }
}

// AJAX parameters
$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$isAll = $cat_id === 0;
$sid = isset($_GET['sid']) ? $_GET['sid'] : '';
$_SESSION['sid'] = $sid;
$page = isset($_GET['seepage']) && is_numeric($_GET['seepage']) ? intval($_GET['seepage']) : 1;

renderThemes($con, $cat_id, $isAll, $sid, [], $page);
?>
