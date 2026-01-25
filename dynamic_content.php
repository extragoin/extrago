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
$msg = isset($msg) ? $msg : '';



if(!isset($page))
{
    $page = 1;
}

if(!isset($last))
{
    $last = 1;
}



$usql = "SELECT * FROM `web_admin` WHERE `id` = '".$uid."'";
$udata = mysqli_fetch_array(mysqli_query($con,$usql));
$db->query($usql);
if($db->num_rows() != 1)
{
    header("location: cpanel.php?uhash=".session_id()."");
    exit;
}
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

  <title>ExtraGo Dynamic Content</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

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

  <style>
    body { background:#f8f9fa; }
    .section-title {
      background:#0d6efd;
      color:#fff;
      padding:12px;
      border-radius:6px;
      margin-bottom:25px;
    }
    pre {
      background:#212529;
      color:#f8f9fa;
      padding:15px;
      border-radius:6px;
      font-size:14px;
    }
  </style>
<style>
.copy-btn {
  position:absolute;
  top:8px;
  right:8px;
  font-size:12px;
}
.code-box {
  position:relative;
}
</style>

</head>

<body>

    <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->


  
  
  
  <main id="main" class="main">



    <div class="pagetitle">
      <h1>ExtraGo Dynamic Content</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item active">ExtraGo Dynamic Content</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <!-- Button trigger modal -->
      
         
  <section class="section">
      
   
    <?=$msg;?>
      
      </section>                
      
  <section class="section">
     
<div align="center" class="col-lg-12">
<div class="row">

<!-- Sales Card -->
            <div class="col-xxl-12 col-md-12">
              <div style="margin: 0px; padding: 30px; border: 2px solid black; background: lightyellow;color: green;font-weight: bold;" class="card info-card sales-card">

               
<h5>
  <b>
    <span style="color:black;">
      Info: Use these dynamic tags inside your HTML to load live data.
      You can freely edit the HTML written between the tags to design your layout.
    </span>
  </b>
</h5>



</div></div>
</div>





<div class="container my-5">
<!-- POSTS -->
<div class="section-title">Posts Listing (pm-managerID-LIMIT)</div>
<div class="code-box">
<button class="btn btn-sm btn-outline-primary copy-btn" onclick="copyCode(this)">Copy</button>
<pre>
[pm-::pmid::-5]
&lt;div class="row"&gt;
  &lt;article class="col-12 col-md-6 col-lg-4 mb-4"&gt;
    &lt;div class="card"&gt;
      &lt;img src="/@root_dir@/@img@" class="img-fluid"&gt;
      &lt;h5&gt;@title@&lt;/h5&gt;
      &lt;p&gt;@description@&lt;/p&gt;
    &lt;/div&gt;
  &lt;/article&gt;
&lt;/div&gt;
[/pm]
</pre>
</div>

<!-- POSTS PAGINATION -->
<div class="section-title">Posts Pagination</div>
<div class="code-box">
<button class="btn btn-sm btn-outline-primary copy-btn" onclick="copyCode(this)">Copy</button>
<pre>
[pmpages-::pmid::-5]
&lt;nav&gt;
  &lt;ul class="pagination"&gt;
    &lt;li class="page-item"&gt;
      &lt;a class="page-link" href="?@param@=@prevpage@"&gt;Prev&lt;/a&gt;
    &lt;/li&gt;

    @loop@
    &lt;li class="page-item @iscurrent@"&gt;
      &lt;a class="page-link" href="?@param@=@page@"&gt;@page@&lt;/a&gt;
    &lt;/li&gt;
    @endloop@

    &lt;li class="page-item"&gt;
      &lt;a class="page-link" href="?@param@=@nextpage@"&gt;Next&lt;/a&gt;
    &lt;/li&gt;
  &lt;/ul&gt;
&lt;/nav&gt;
[/pmpages]
</pre>
</div>
<hr/>
<!-- POST CATEGORIES -->
<div class="section-title">Post Categories (cat-managerID-LIMIT)</div>
<div class="code-box">
<button class="btn btn-sm btn-outline-primary copy-btn" onclick="copyCode(this)">Copy</button>
<pre>
[cat-::pmid::-5]
&lt;div class="col-12 col-sm-6 col-lg-3 mb-3"&gt;
  &lt;div class="card text-center"&gt;
    &lt;a href="category.html?id=@id@" class="text-decoration-none"&gt;
      @category_name@
    &lt;/a&gt;
  &lt;/div&gt;
&lt;/div&gt;
[/cat]
</pre>
</div>

<!-- CATEGORY PAGINATION -->
<div class="section-title">Post Category Pagination</div>
<div class="code-box">
<button class="btn btn-sm btn-outline-primary copy-btn" onclick="copyCode(this)">Copy</button>
<pre>
[catpages-::pmid::-5]
&lt;nav&gt;
  &lt;ul class="pagination"&gt;
    @loop@
    &lt;li class="page-item @iscurrent@"&gt;
      &lt;a class="page-link" href="?@param@=@page@"&gt;@page@&lt;/a&gt;
    &lt;/li&gt;
    @endloop@
  &lt;/ul&gt;
&lt;/nav&gt;
[/catpages]
</pre>
</div>
<hr/>
<!-- IMAGES -->
<div class="section-title">Images Listing (im-managerID-LIMIT)</div>
<div class="code-box">
<button class="btn btn-sm btn-outline-primary copy-btn" onclick="copyCode(this)">Copy</button>
<pre>
[im-::imid::-12]
&lt;div class="col-6 col-md-4 col-lg-3 mb-3"&gt;
  &lt;img src="/@root_dir@/@img@" class="img-fluid rounded"&gt;
&lt;/div&gt;
[/im]
</pre>
</div>

<!-- IMAGE PAGINATION -->
<div class="section-title">Image Pagination</div>
<div class="code-box">
<button class="btn btn-sm btn-outline-primary copy-btn" onclick="copyCode(this)">Copy</button>
<pre>
[impages-::imid::-12]
&lt;nav&gt;
  &lt;ul class="pagination"&gt;
    @loop@
    &lt;li class="page-item @iscurrent@"&gt;
      &lt;a class="page-link" href="?@param@=@page@"&gt;@page@&lt;/a&gt;
    &lt;/li&gt;
    @endloop@
  &lt;/ul&gt;
&lt;/nav&gt;
[/impages]
</pre>
</div>
<hr/>
<!-- IMAGE CATEGORIES -->
<div class="section-title">Image Categories (imgcat-managerID-LIMIT)</div>
<div class="code-box">
<button class="btn btn-sm btn-outline-primary copy-btn" onclick="copyCode(this)">Copy</button>
<pre>
[imgcat-::imid::-8]
&lt;div class="col-12 col-md-4 col-lg-3 mb-3"&gt;
  &lt;div class="card text-center"&gt;
    &lt;a href="image-category.html?id=@id@" class="text-decoration-none"&gt;
      @category_name@
    &lt;/a&gt;
  &lt;/div&gt;
&lt;/div&gt;
[/imgcat]
</pre>
</div>

<!-- IMAGE CATEGORY PAGINATION -->
<div class="section-title">Image Category Pagination</div>
<div class="code-box">
<button class="btn btn-sm btn-outline-primary copy-btn" onclick="copyCode(this)">Copy</button>
<pre>
[imgcatpages-::imid::-8]
&lt;nav&gt;
  &lt;ul class="pagination"&gt;
    @loop@
    &lt;li class="page-item @iscurrent@"&gt;
      &lt;a class="page-link" href="?@param@=@page@"&gt;@page@&lt;/a&gt;
    &lt;/li&gt;
    @endloop@
  &lt;/ul&gt;
&lt;/nav&gt;
[/imgcatpages]
</pre>
</div>
<hr/>
</div>

<br />
</div>
<hr />

    </section>

  </main><!-- End #main -->
   
  <!-- ======= Footer ======= -->
<?php include("footer.php");?> 



<script>
function decodeHtml(html) {
  const txt = document.createElement("textarea");
  txt.innerHTML = html;
  return txt.value;
}

function copyCode(btn) {
  const pre = btn.closest('.code-box').querySelector('pre');
  const decoded = decodeHtml(pre.innerHTML);

  navigator.clipboard.writeText(decoded).then(() => {
    btn.innerText = "Copied!";
    setTimeout(() => btn.innerText = "Copy", 1500);
  });
}
</script>

</body>

</html>