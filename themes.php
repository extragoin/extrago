<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';
include_once 'modules/time_ago.php';
session_start();

if(!isset($_SESSION['uid']) || $_REQUEST['uhash'] != session_id())
{
header("location: logout.php");
exit;
}
else
{ 
    $uid = htmlentities(trim(addslashes($_SESSION['uid'])));
}



if(isset($_REQUEST['sid']) && is_numeric($_REQUEST['sid']))
{
    $sid =  htmlentities(trim(addslashes($_REQUEST['sid'])));
}
else
{
header("location: logout.php");
exit;
}

$sql = "SELECT * FROM `theme_cat` WHERE `is_active` = 'yes' order by `id` DESC";
$result = mysqli_query($con,$sql);




if(!isset($page))
{
    $page = 1;
}
if(!isset($last))
{
    $last = 1;
}


$subdomain_sql = "SELECT * FROM `sdomain` WHERE `id` = '".$sid."' AND `admin_id` = '".$uid."'";
$subdomain_data = mysqli_fetch_array(mysqli_query($con,$subdomain_sql));
$db->query($subdomain_sql);
if($db->num_rows() != 1)
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
}

$msg = isset($msg) ? $msg : '';

?>



<!DOCTYPE html>
<html lang="en">

<head>


<script src="assets/js/jquery-1.9.1.js"></script>
<link rel="stylesheet" href="assets/bootstrap.min.css"/>
<script src="assets/bootstrap.min.js"></script>
<script src="assets/jquery-3.3.1.slim.min.js"></script>
<script src="assets/popper.min.js"></script>




  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Themes - <?=$var['app_name']; ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .tab-content { margin-top: 20px; }
    .card { margin-bottom: 20px; }
  </style>

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  	<link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">
  <!-- =======================================================
  * Template Name: NiceAdmin - v2.2.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->


  
  
  
  <main id="main" class="main">


    <div class="pagetitle">
      <h1>Themes Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Home</a></li>
          <li class="breadcrumb-item active">Themes Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->    

<div>

<?php
if(isset($_GET['rstatus']) && $_GET['rstatus']==1)
{
?>
<div style='border: 3px solid black;margin:10px;padding:30px;color:white;background-color: lightgreen;color:black;' align='center'>
Website Domain Registered Successfully. Now Apply a Theme</div>
<?php
}
?>

<h3 style="color: black;background: lightblue;font-weight: bold;border: 1px solid black;text-align: center;padding: 15px;">
Apply a Theme from Following
</h3>
</div>



         
  <section class="section">
      
   
    <?=$msg;?>
 
      
      </section>                
      

    <section style="background-color: #d4f2fc;" class="section">
        
        
        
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
                  
                    <a href="add_pages.php?sid=<?= $sid ?>&uhash=<?= session_id() ?>&submit=submit&blank=true"
                       class="btn btn-success btn-sm">Start with a blank theme</a>
               
                </div>
              </div>
            </div>
          </div>
        </div>
        
        
        
        
  
<div class="container mt-4">
  <h2 class="mb-4">Browse Themes by Category</h2>

  <?php
  // Fetch tabs (site categories)
  $tabs = mysqli_query($con, "SELECT * FROM site_cat ORDER BY id ASC");
  ?>

  <!-- Nav Tabs -->
  <ul class="nav nav-tabs" id="themeTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="tab-all-tab" data-bs-toggle="tab"
              data-bs-target="#tab-all" type="button" role="tab"
              aria-controls="tab-all" aria-selected="true">All</button>
    </li>
    <?php while ($tab = mysqli_fetch_assoc($tabs)): ?>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-<?= $tab['id'] ?>-tab" data-bs-toggle="tab"
                data-bs-target="#tab-<?= $tab['id'] ?>" type="button" role="tab"
                aria-controls="tab-<?= $tab['id'] ?>" aria-selected="false">
          <?= htmlspecialchars($tab['cat_name']) ?>
        </button>
      </li>
    <?php endwhile; ?>
  </ul>

  <!-- Tab Content -->
  <div class="tab-content" id="themeTabsContent">
    <?php
    // Helper function to render theme cards
    function renderThemes($con, $cat_id, $isAll, $sid, $subdomain_data, $pageParam = 'seepage') {
      $page = isset($_GET[$pageParam]) && is_numeric($_GET[$pageParam]) ? (int)$_GET[$pageParam] : 1;
      $limit = 20;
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
        echo '<div class="row">';
        while ($theme = mysqli_fetch_assoc($theme_result)) {
          ?>
          <div class="col-md-6">
            <div class="card mb-4">
              <div class="card-body">
                <h5 class="card-title"><b>(<?= $i ?>)</b> <?= htmlspecialchars($theme['theme_name']) ?></h5>
                <div class="text-center mb-2">
                  <img width="200" height="200" src="theme_image/<?= $theme['theme_img'] ?>" class="img-thumbnail">
                </div>
                <p><?= htmlspecialchars($theme['description']) ?></p>
                <p><strong>Type:</strong> <?= $theme['theme_type'] ?> |
                  <strong>Price:</strong> <?= $theme['price'] ?> <?= $theme['currency'] ?> <?= $theme['payment_type'] ?></p>
                <div class="text-center">
                  <?php if ($subdomain_data['theme_id'] == $theme['id']): ?>
                    <button class="btn btn-secondary btn-sm" disabled>Applied</button>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                            data-bs-target="#removeThemeModal<?= $theme['id'] ?>">Remove</button>
                  <?php else: ?>
                    <a href="demo.php?sdomain=<?= $theme['id'] ?>&sid=<?= $sid ?>&uhash=<?= session_id() ?>"
                       target="_blank" class="btn btn-info btn-sm">Demo</a>
                    <a href="apply_theme.php?sid=<?= $sid ?>&uhash=<?= session_id() ?>&tid=<?= $theme['id'] ?>&submit=submit"
                       class="btn btn-success btn-sm">Apply</a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>

          <!-- Remove Modal -->
          <div class="modal fade" id="removeThemeModal<?= $theme['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
              <form method="GET" action="delete_theme.php" class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Remove Applied Theme</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                  <p>Are you sure to remove this theme? Site pages and data will be deleted.</p>
                  <h4 class="text-success"><?= htmlspecialchars($theme['theme_name']) ?></h4>
                  <input type="hidden" name="uhash" value="<?= session_id() ?>">
                  <input type="hidden" name="tid" value="<?= $theme['id'] ?>">
                  <input type="hidden" name="sid" value="<?= $sid ?>">
                  <input type="hidden" name="do" value="delete">
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" name="submit" class="btn btn-danger">Remove</button>
                </div>
              </form>
            </div>
          </div>
          <?php $i++;
        }
        echo '</div>';

        // Pagination
        echo '<nav><ul class="pagination justify-content-center">';
        for ($p = 1; $p <= $total_pages; $p++) {
          echo '<li class="page-item' . ($p == $page ? ' active' : '') . '">';
          echo '<a class="page-link" href="?sid=' . $sid . '&uhash=' . session_id() . '&' . $pageParam . '=' . $p . '">' . $p . '</a></li>';
        }
        echo '</ul></nav>';
      } else {
        echo '<div class="alert alert-warning text-center">No themes found.</div>';
      }
    }
    ?>

    <!-- All Tab -->
    <div class="tab-pane fade show active" id="tab-all" role="tabpanel" aria-labelledby="tab-all-tab">
      <?php renderThemes($con, null, true, $sid, $subdomain_data, 'seepage_all'); ?>
    </div>

    <?php
    // Reset tabs for content loop
    $tabs = mysqli_query($con, "SELECT * FROM site_cat ORDER BY id ASC");
    while ($tab = mysqli_fetch_assoc($tabs)): ?>
      <div class="tab-pane fade" id="tab-<?= $tab['id'] ?>" role="tabpanel" aria-labelledby="tab-<?= $tab['id'] ?>-tab">
        <?php renderThemes($con, $tab['id'], false, $sid, $subdomain_data, 'seepage_' . $tab['id']); ?>
      </div>
    <?php endwhile; ?>
  </div>
</div>
  
  
  
  
  

    </section>






  </main><!-- End #main -->


  <!-- ======= Footer ======= -->
<?php include("footer.php");?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>