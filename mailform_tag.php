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

  <title>MailForm Tags</title>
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

</head>

<body>

    <!-- ======= Header ======= -->
<?php include("header.php");?>

  <!-- ======= Sidebar ======= -->
  <?php include("sidebar.php");?>
  <!-- End Sidebar-->


  
  
  
  <main id="main" class="main">



    <div class="pagetitle">
      <h1>Mailform Tags</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="cpanel.php?uhash=<?=session_id();?>">Dashboard</a></li>
          <li class="breadcrumb-item active">Mailform Tags</li>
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

               
<h5><b><span style="color: black;">Info: You can use these tags in your Website for mailform submission. just edit your html with these (name="attributes") as following.</b></h5>


</div></div>
</div>

<div class="position-relative bg-dark border border-info rounded p-4 text-light small overflow-auto">

    <!-- Copy Button -->
    <button onclick="copyCode()"
        class="btn btn-info btn-sm position-absolute top-0 end-0 m-3">
        Copy
    </button>

<pre class="mb-0 text-light" style="background:#000;">
<code id="codeBlock" class="text-light" style="color:#fff;">&lt;form method="post"
      action="mailform.php?sdomain=::sdomain::"
      class="bg-dark p-4 rounded shadow border border-info"&gt;

    &lt;div class="row g-3"&gt;

        &lt;div class="col-md-6"&gt;
            &lt;label&gt;Name&lt;/label&gt;
            &lt;input type="text" name="username" placeholder="Your Name" required&gt;
        &lt;/div&gt;

        &lt;div class="col-md-6"&gt;
            &lt;label&gt;Email&lt;/label&gt;
            &lt;input type="email" name="email" placeholder="Your Email" required&gt;
        &lt;/div&gt;

    &lt;/div&gt;

    &lt;input type="tel" name="mobile" placeholder="Your Mobile Number" required&gt;

    &lt;input type="text" name="subject" placeholder="Subject" required&gt;

    &lt;textarea name="message" rows="5" placeholder="Your Message" required&gt;&lt;/textarea&gt;

    &lt;input type="submit" name="submit" value="Send Message"&gt;

&lt;/form&gt;</code>
</pre>

</div>

<script>
function copyCode() {
    const text = document.getElementById("codeBlock").innerText;
    navigator.clipboard.writeText(text);
    alert("Code copied successfully!");
}
</script>

<div class="table-responsive mt-4">
  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
      <tr>
        <th style="width:25%">Item</th>
        <th style="width:30%">Value / Field Name</th>
        <th>Description</th>
      </tr>
    </thead>
    <tbody>

      <tr>
        <td><strong>Form Method</strong></td>
        <td>POST</td>
        <td>Securely sends form data to the server.</td>
      </tr>

      <tr>
        <td><strong>Form Action</strong></td>
        <td>mailform.php?sdomain=::sdomain::</td>
        <td>PHP handler that processes the form and identifies the source domain.</td>
      </tr>

      <tr>
        <td><strong>Name Field</strong></td>
        <td><code>username</code></td>
        <td>Captures the user's full name.</td>
      </tr>

      <tr>
        <td><strong>Email Field</strong></td>
        <td><code>email</code></td>
        <td>Used for reply and contact confirmation.</td>
      </tr>

      <tr>
        <td><strong>Mobile Field</strong></td>
        <td><code>mobile</code></td>
        <td>Stores the user's phone number for direct contact.</td>
      </tr>

      <tr>
        <td><strong>Subject Field</strong></td>
        <td><code>subject</code></td>
        <td>Short topic or purpose of the message.</td>
      </tr>

      <tr>
        <td><strong>Message Field</strong></td>
        <td><code>message</code></td>
        <td>Detailed message or inquiry from the user.</td>
      </tr>

      <tr>
        <td><strong>Submit Button</strong></td>
        <td><code>submit</code></td>
        <td>Triggers form submission to the PHP backend.</td>
      </tr>

      <tr>
        <td><strong>Design</strong></td>
        <td>Tailwind CSS</td>
        <td>Modern dark UI, fully responsive on all devices.</td>
      </tr>

      <tr>
        <td><strong>Compatibility</strong></td>
        <td>ExtraGo Mail System</td>
        <td>Works perfectly with your existing <code>mailform.php</code> logic.</td>
      </tr>

    </tbody>
  </table>
</div>

<br />
</div>
<hr />

    </section>

  </main><!-- End #main -->
   
  <!-- ======= Footer ======= -->
<?php include("footer.php");?>    
</body>

</html>