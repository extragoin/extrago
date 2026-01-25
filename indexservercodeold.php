<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php';
include_once 'modules/session1.php';
session_start();



/*
$websql = "SELECT * FROM `sdomain` WHERE 'theme_id' != '0' order by `id` DESC";


//$websql1 = "SELECT * FROM `sdomain` order by `id` DESC";

$websql2 = "SELECT site_id, count(site_id) AS frequency FROM total_visitors GROUP BY site_id ORDER BY frequency DESC limit 10";
$query_result = mysqli_query($con,$websql2);
$results = array();
while($row = mysqli_fetch_assoc($query_result)) 
{
   $results[] = "{$row['site_id']}";
   // repeat for however many results you want
}


$websql1 = 'SELECT * FROM `sdomain` WHERE `id` IN (' . implode(',', array_map('intval', $results)) . ')';
*/



function getDomainName() {
    $host = $_SERVER['HTTP_HOST']; // Get the current host
    $host = preg_replace('/^www\./', '', $host); // Remove "www."

    $parts = explode('.', $host); // Split by "."
    $count = count($parts);

    // Check if it's at least a domain with TLD (e.g., example.com)
    if ($count >= 2) {
        $domain = $parts[$count - 2] . '.' . $parts[$count - 1]; // Get the last two parts
    } else {
        $domain = $host; // Fallback if there's no valid domain structure
    }

    return $domain;
}



// Example usage
$domain = getDomainName();

if(isset($domain) && $domain != "extrago.in")
{
    
$domain_sql = "SELECT `subdomain` FROM `sdomain` WHERE `added_domain` = '".$domain."'";
$domain_data = mysqli_fetch_array(mysqli_query($con,$domain_sql));
$sdomain = $domain_data['subdomain'];
$setsd ="yes";
}
else
{
$setsd ="no";
}


if(isset($setsd) && $setsd == "no")
{
$sdomain = join('.', explode('.', $_SERVER['HTTP_HOST'], -2));




$sd = explode(".", $sdomain);

//echo "sd0= ".$sd[0]." ;";
//echo "sd1= ".$sd[1]." ;";

if(isset($sd[0]) && isset($sd[1]))
{
    $sdomain = $sd[1];
}
elseif(isset($sdomain) && $sdomain != "extrago")
{
    $sdomain = $sd[0];
}
elseif(isset($_GET['sdomain']))
{
    $sdomain =  htmlentities(trim(addslashes($_GET['sdomain'])));
}
else
{
    
}

}
else
{
$sdomain = $domain_data['subdomain'];
}

if(isset($sdomain) && $sdomain == "bhatt")
{
    include_once 'books/index.php';
    //header("location: http://".$sdomain.".extrago.in/index.html");
    exit;   
}






$subdomain_sql = "SELECT `id` FROM `sdomain` WHERE `subdomain` = '".$sdomain."'";
$subdomain_data = mysqli_fetch_array(mysqli_query($con,$subdomain_sql));
$sid = $subdomain_data['id'];

$db->query($subdomain_sql);
if($db->num_rows() == 1 && $sdomain != 'extrago')
{
    include_once 'home.php';
    //header("location: http://".$sdomain.".extrago.in/index.html");
    exit;   
}
else
{


$srow = mysqli_num_rows(mysqli_query($con,$subdomain_sql));


if($srow == 0 && !empty($sdomain))
{

    header("location: https://extrago.in/");
    exit();

}
    
?>

<!DOCTYPE html>
<html lang="en">

<head>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-ZQ7CJ7ZF0R"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-ZQ7CJ7ZF0R');
</script>

  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <link href="/assets/img/favicon.png" rel="icon">
  <link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <title>ExtraGo.in - Websites in Minutes</title>

    <link href="css/tailwind.min.css" rel="stylesheet"/>
<style>
body {
  font-family: 'Gill Sans', sans-serif;
}
.b-example-divider {
  height: 3rem;
  background-color: rgba(0, 0, 0, .1);
  border: solid rgba(0, 0, 0, .15);
  border-width: 1px 0;
  box-shadow: inset 0 .5em 1.5em rgba(0, 0, 0, .1), inset 0 .125em .5em rgba(0, 0, 0, .15);
}

@media (min-width: 992px) {
  .rounded-lg-3 { border-radius: .3rem; }
}

      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
      
      


a:hover {
  color: red;
  background-color: transparent;
  text-decoration: underline;
}

.footer a {
    color: white;background-color: transparent;
  text-decoration: underline;
}
</style>



<link rel="stylesheet" href="b5/bootstrap.min.css"/>
<script src="assets/bootstrap.min.js"></script>

<link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link href="https://fonts.googleapis.com/css?family=Roboto:400,100,300,700" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="b5/font-awesome.min.css">
<link rel="stylesheet" href="b5/style.css">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

<meta name="robots" content="max-snippet:320,max-image-preview:standard,max-video-preview:-1" />
<meta name="description" content="Create Beautiful Responsive Websites in Minutes, Free subdomain and hosting - <?=$var['app_name']; ?>,
 Get your own website in just few clicks. No domain and hosting charges, Sign up now." />
<meta property="og:image" content="https://extrago.in/img/extrago.jpg" />
<meta property="og:image:width" content="597" />
<meta property="og:image:height" content="313" />
<meta property="og:locale" content="en_GB" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Create Beautiful Responsive Websites in Minutes - <?=$var['app_name']; ?>" />
<meta property="og:description" content="Create Beautiful Responsive Websites in Minutes, Free subdomain and hosting - <?=$var['app_name']; ?>,
 Get your own website in just few clicks. Sign up now." />
<meta property="og:url" content="https://extrago.in/" />
<meta property="og:site_name" content="ExtraGo.iN - Websites within minutes" />
<meta property="fb:app_id" content="" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:site" content="@LalitDevBhatt1" />
<meta name="twitter:title" content="Create Beautiful Responsive Websites in Minutes for Free - <?=$var['app_name']; ?>" />
<meta name="twitter:description" content="Create Beautiful Responsive Websites in Minutes, Free domain and hosting - <?=$var['app_name']; ?>,
 Get your own website in just few clicks. No domain and hosting charges, Sign up now." />
<meta name="twitter:image" content="https://extrago.in/img/extrago.jpg" />
<meta name="twitter:image:width" content="597" />
<meta name="twitter:image:height" content="313" />
<link rel="canonical" href="/assets/img/favicon.png" />
</head>


<body style="border: solid grey; margin: 3px;">

<main>
  
  
  <?php include('header1.php'); ?>  
 

<div class="container col-xxl-12 px-3 py-3">
<div class="px-1 py-3 my-4 text-center">
     
    <h2 class="display-5 fw-bold"><span style="color: blue;">Extra</span><span style="color: red;">Go</span> -Websites in minutes</h2>
    <div class="col-lg-12 mx-auto">
      <p style="text-align: center;" class="lead mb-4">
      
      "Welcome to Extrago.in, your go-to destination for effortless web design. 

With Extrago, creating stunning websites takes mere minutes." 
      
      You can Quickly design and customize responsive mobile-first sites with ExtraGo.iN,
       Very Easy front-end and Backend Development without any Programming,
        featuring dynamic variables and tokens, responsive front end, drag and drop editor,
         many themes to install and get your websites ready in minutes.</p>
         
    </div>
    
    
         
         <button style="width: 200px;color: white;margin-top: 5px;" type="button" class="btn-lg btn-primary">
         <a style="color: white;" href="signup.php">Register Now</a></button>
   
     
    
  
    
  </div>
  
  
  
</div>
<hr />
<div style="padding: 20px;" align="center" class="row col-xxl-12 px-3 py-3">
          <div style="padding: 20px;" class="col-lg-4">
            <img class="rounded-circle" src="b5/drag-and-drop.png" alt="Generic placeholder image" width="140" height="140">
            <h2>Drag and Drop Editor</h2>
            <p>
            The next generation drag and drop WYSIWYG editor is here. Add what you want in your website with the 
            help of ExtraGo Editor. Pre-Coded design set inside of editor will make your website live within 
            minutes. 
            
            </p>
            
          </div><!-- /.col-lg-4 -->
          <div style="padding: 20px;" class="col-lg-4">
            <img class="rounded-circle" src="b5/themes-icon.png" alt="Generic placeholder image" width="140" height="140">
            <h2>Free Themes to install</h2>
            <p>
            At ExtraGo.iN there are many pre-designed themes to make your website instantly. Register a 
            subdomain first and install theme of your choice from themes option. You can customize installed 
            theme in ExtraGo Editor.
            </p>
          
          </div><!-- /.col-lg-4 -->
          <div style="padding: 20px;" class="col-lg-4">
            <img class="rounded-circle" src="b5/earth-icon.png" alt="Generic placeholder image" width="140" height="140">
            <h2>Dynamic site without code</h2>
            <p>
            At ExtraGo.iN you can create dynamic website without any code. you do not need any programming 
            language knowledge to develop website. Simple Tags and variable system will make you create dynamic 
            site without code.  
            </p>
         
          </div><!-- /.col-lg-4 -->
        </div><!-- /.row -->




  <div class="b-example-divider"></div>



    <div class="pricing-header p-3 pb-md-4 mx-auto text-center col-xxl-12">
      <h1 class="display-4 fw-normal">Pricing and Plans</h1>
       </div>
 


    <div style="margin-left: 5px;margin-right: 5px;" class="row row-cols-1 row-cols-md-3 mb-3 text-center col-xxl-12">
      <div class="col">
        <div class="card mb-4 rounded-3 shadow-sm border-primary">
          <div class="card-header py-3 border-primary">
            <h4 class="my-0 fw-normal">Basic/Trial</h4>
          </div>
          <div class="card-body">
           <p style="text-decoration: line-through;color: red;font-size: 20px;">&#8377; 4999/year</p>
            
           
            <h1 class="card-title pricing-card-title">&#8377; 799<small class="text-muted fw-light">/year</small></h1>
            <ul style="text-align: left;list-style-type:disc;">
              <span style="padding: 3px; background: lightgreen;color: black;">First month free</span>
              <li>1 website.</li>
              
              <li>512 mb Disc Space.</li>
              <li>Unmetered Bandwidth.</li>
              <li>Responsive design.</li>
              <li>Computer and Mobile friendly.</li>
              <li>Maximum 20 pages.</li>
              <li>Maximum 20 Image Files Upload.</li>
              <li>1 Post manager with 50 posts.</li>
              <li>Drag and Drop Editor.</li>
              <li>1 Free subdomain.</li>
              
              <li>Free SSL.</li>
              <li>1 Contact Form.</li>
              <li>Recieve Query from visitors in Whatsapp.</li>
              
              <li>Free Theme Choice.</li>
     
              <li>1 click theme install.</li>
              <li>Admin Dashboard.</li>
              <li>Website Traffic Stastics.</li>
              <li>Live Chat integration.</li>
              <li>Social Media Links.</li>
              <li>Live online Visitors Stastics.</li>
              <li>Image gallery.</li>
              <li>Email support.</li>
              <li>Whatsapp Support.</li>
              <li>Custom domain option.</li>
            </ul>
            <a href="signup.php?plan=QmFzaWMgUGxhbiBmb3Igb25lIHdlYnNpdGUu&pid=1&details=QmFzaWMgUGxhbiBmb3Igb25lIHdlYnNpdGUu">
            <button type="button" class="w-100 btn btn-lg btn-outline-primary">Sign up for free</button>
          </a>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card mb-4 rounded-3 shadow-sm border-primary">
          <div style="background: lightblue;" class="card-header py-3 border-primary">
            <h4 class="my-0 fw-normal">Advance</h4>
          </div>
          <div class="card-body">
          
           <p style="text-decoration: line-through;color: red;font-size: 20px;">&#8377; 19999/year</p>
            
           
            <h1 class="card-title pricing-card-title">&#8377; 4999<small class="text-muted fw-light">/year</small></h1>
            <ul style="text-align: left;list-style-type:disc;">
              
              
              <li>5 website,</li>
               <li>3 GB Disc Space,</li>
              <li>Unmetered Bandwidth,</li>
              <li>Responsive design,</li>
              <li>Computer and Mobile friendly,</li>
              <li>Maximum 120 pages,</li>
              <li>Premium Theme Choice,</li>
              <li>5 Post Manager,</li>
              <li>5 Image Manager,</li>
              <li>Dynamic Data,</li>
              <li>Custome Code Option,</li>
              <li>Maximum 200 Image Files Upload,</li>
              <li>Drag and Drop Editor,</li>
              <li>5 Free subdomain,</li>
              
              <li>Free SSL,</li>
              <li>20 Contact Form,</li>
              <li>Recieve Query from visitors in Whatsapp,</li>
              
              <li>Free Theme Choice,</li>
     
              <li>1 click theme install,</li>
              <li>Admin Dashboard,</li>
              <li>Website Traffic Stastics,</li>
              <li>Live Chat integration,</li>
              <li>Social Media Links,</li>
              <li>Live online Visitors Stastics,</li>
              <li>Image gallery,</li>
              <li>Video gallery,</li>
              <li>Email support,</li>
              <li>Whatsapp Support,</li>
              <li>Custom domain option.</li>
            </ul>
     
            <a href="signup.php?plan=QmFzaWMgUGxhbiBmb3Igb25lIHdlYnNpdGUu&pid=2&details=QmFzaWMgUGxhbiBmb3Igb25lIHdlYnNpdGUu">
            <button type="button" class="w-100 btn btn-lg btn-primary">Get started</button>
            </a>
          </div>
        </div>
      </div>
      
            <div class="col">
        <div class="card mb-4 rounded-3 shadow-sm border-primary">
          <div style="background: lightblue;" class="card-header py-3 border-primary">
            <h4 class="my-0 fw-normal">Advance Pro</h4>
          </div>
          <div class="card-body">
           
           <p style="text-decoration: line-through;color: red;font-size: 20px;">&#8377; 49999/year</p>
            
           
            <h1 class="card-title pricing-card-title">&#8377; 9999<small class="text-muted fw-light">/year</small></h1>
            <ul style="text-align: left;list-style-type:disc;">
                               
              <li>10 website,</li>
               <li>15 GB Disc Space,</li>
              <li>Unmetered Bandwidth,</li>
              <li>Responsive design,</li>
              <li>Computer and Mobile friendly,</li>
              
              <li>Maximum 500 pages,</li>
              <li>Premium Theme Choice,</li>
              <li>10 Post Manager,</li>
              <li>10 Image Manager,</li>
              <li>Dynamic Data,</li>
              <li>Custome Code Option,</li>
              <li>Professional Email,</li>
              <li>Maximum 500 Image File Upload,</li>
              <li>Drag and Drop Editor,</li>
              <li>10 Free subdomain,</li>
              
              <li>Free SSL,</li>
              <li>20 Contact Form,</li>
              <li>Recieve Query from visitors in Whatsapp,</li>
              
              <li>Free Theme Choice,</li>
     
              <li>1 click theme install,</li>
              <li>Admin Dashboard,</li>
              <li>Website Traffic Stastics,</li>
              <li>Live Chat integration,</li>
              <li>Social Media Links,</li>
              <li>Live online Visitors Stastics,</li>
              <li>Image gallery,</li>
              <li>Video gallery,</li>
              <li>Email support,</li>
              <li>Whatsapp Support,</li>
              <li>Custom domain option.</li>
            </ul>
           
           <a href="signup.php?plan=QmFzaWMgUGxhbiBmb3Igb25lIHdlYnNpdGUu&pid=3&details=QmFzaWMgUGxhbiBmb3Igb25lIHdlYnNpdGUu">
             <button type="button" class="w-100 btn btn-lg btn-primary">Get started</button>
          </a>
          </div>
        </div>
      </div>
      
      <div class="col">
        <div class="card mb-4 rounded-3 shadow-sm border-primary">
          <div style="background: lightblue;" class="card-header py-3 text-white border-primary">
            <h4 class="my-0 fw-normal">Enterprise</h4>
          </div>
          <div class="card-body">
          
           <p style="text-decoration: line-through;color: red;font-size: 20px;">&#8377; 149000/year</p>
            
           
            <h1 class="card-title pricing-card-title">&#8377; 29999<small class="text-muted fw-light">/year</small></h1>
            <ul style="text-align: left;list-style-type:disc;">
                          
              <li>Unlimited website,</li>
              <li>Unlimited Disc Space,</li>
              <li>Unlimited Bandwidth,</li>
              <li>Responsive design,</li>
              <li>Computer and Mobile friendly,</li>
              
              <li>Unlimited pages,</li>
              <li>Premium Theme Choice,</li>
              <li>Unlimited Post Manager,</li>
              <li>Unlimited Image Manager,</li>
              <li>Dynamic Data,</li>
              <li>Custome Code Option,</li>
              <li>Professional Email,</li>
              
              <li>Unlimited Image File Upload,</li>
              <li>Drag and Drop Editor,</li>
              <li>Unlimited Free subdomain,</li>
              
              <li>Free SSL,</li>
              <li>Unlimited Contact Form,</li>
              <li>Recieve Query from visitors in Whatsapp,</li>
              
              <li>Free Theme Choice,</li>
     
              <li>1 click theme install,</li>
              <li>Admin Dashboard,</li>
              <li>Website Traffic Stastics,</li>
              <li>Live Chat integration,</li>
              <li>Social Media Links,</li>
              <li>Live online Visitors Stastics,</li>
              <li>Image gallery,</li>
              <li>Video gallery,</li>
              <li>Email support,</li>
              <li>Whatsapp Support,</li>
              <li>Unlimited Custom domain option.</li>
            </ul>
            
            <a href="signup.php?plan=QmFzaWMgUGxhbiBmb3Igb25lIHdlYnNpdGUu&pid=4&details=QmFzaWMgUGxhbiBmb3Igb25lIHdlYnNpdGUu">
            <button type="button" class="w-100 btn btn-lg btn-primary">Get started</button>
            </a>
          </div>
        </div>
      </div>
       </div>  
        <p align="center" class="fs-5 text-muted">
      For custom pricing or Enquiry <a href="contact.php">Contact Us</a>
       </p>
   
        
      
   



  <div class="b-example-divider"></div>

  
  <div class="container col-xl-10 col-xxl-8 px-4 py-5">
    <div class="row align-items-center g-lg-5 py-5">
      <div class="col-lg-7 text-center text-lg-start">
        <h1 class="display-4 fw-bold lh-1 mb-3">Sign Up Now to build your first Website.</h1>
        <p class="col-lg-10 fs-4">
        Easy drag and drop website builder, Secure Connection with SSL, Free Subdomain, Many themes,
        Landing page of your choice, Dynamic News or blogs option, Multiple Image Manager. Multiple 
        Post Manager, Many Websites in single account and much more.
        </p>
      </div>
      <div class="col-md-10 mx-auto col-lg-5">
      
        <form method="post" action="signup.php" class="p-4 p-md-5 border rounded-3 bg-light">
         
         <span style="color: black;"><b>Sign up Now:</b></span>
         <div style="padding-top: 5px;" class="form-floating mb-3">
            <input name="fname" type="text" required="" maxlength="50" class="form-control" id="floatingInput" placeholder="Full Name">
            <label for="floatingInput">Full Name</label>
          </div>
          <div style="padding-top: 5px;" class="form-floating mb-3">
            <input maxlength="100" name="email" required="" type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
            <label for="floatingInput">Email address</label>
          </div>
          <div style="padding-top: 5px;" class="form-floating mb-3">
            <input maxlength="10" name="mobile" required="" type="number" class="form-control" id="floatingInput" placeholder="mobile number">
            <label for="floatingInput">10 digit mobile number</label>
          </div>
          <div class="form-floating mb-3">
            <input maxlength="30" name="password" required="" type="password" class="form-control" id="floatingPassword" placeholder="Password">
            <label for="floatingPassword">Password</label>
          </div>
           <div class="form-floating mb-3">
            <input maxlength="30" name="password1" required="" type="password" class="form-control" id="floatingPassword" placeholder="Confirm Password">
            <label for="floatingPassword">Confirm Password</label>
          </div>
          <table>
          <tr>
          <td style="color: blue;">Captcha Text is : </td><td> <img src="captcha1.php" /></td>
          </tr>
          
          </table>
          <div class="form-floating mb-3">
            <input maxlength="30" name="captcha" required="" type="text" class="form-control" id="captcha" placeholder="Enter Captcha Text">
            <label for="floatingPassword">Enter Captcha Text</label>
          </div>
          
          
          <button name="submit" class="w-100 btn btn-lg btn-primary" type="submit">Sign up</button>
          <hr class="my-4">
          <small class="text-muted">By clicking Sign up, you agree to the <a href="privacy.php">Terms</a> and <a href="privacy.php">Privacy Policy</a></small>
        </form>
      </div>
    </div>
  </div>

 

  <div class="b-example-divider"></div>

  
  <div class="container col-xl-10 col-xxl-8 px-4 py-5">
    <div class="row align-items-center g-lg-5 py-5">
      <div class="col-lg-7 text-center text-lg-start">
        <h1 class="display-4 fw-bold lh-1 mb-3">Login to your account</h1>
        <p class="col-lg-10 fs-4">
      Login from here to manage your website 
        </p>
      </div>
      <div class="col-md-10 mx-auto col-lg-5">
        <form method="post" action="login.php" class="p-4 p-md-5 border rounded-3 bg-light">
         
         <span style="color: black;"><b>Login:</b></span>
         
          <div style="padding-top: 5px;" class="form-floating mb-3">
            <input maxlength="100" required="" name="email" type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
            <label for="floatingInput">Email address</label>
          </div>
          <div class="form-floating mb-3">
            <input maxlength="100" required="" name="password" type="password" class="form-control" id="floatingPassword" placeholder="Password">
            <label for="floatingPassword">Password</label>
          </div>
            <table>
          <tr>
          <td style="color: blue;">Captcha Text is : </td><td> <img src="captcha.php" /></td>
          </tr>
          
          </table>
          <div class="form-floating mb-3">
            <input maxlength="30" name="captcha" required="" type="text" class="form-control" id="captcha" placeholder="Enter Captcha Text">
            <label for="floatingPassword">Enter Captcha Text</label>
          </div>
          
          
          <button name="submit" class="w-100 btn btn-lg btn-primary" type="submit">Login</button>
          <hr class="my-4">
          <small class="text-muted">Forgot Password -  <a href="lost.php">Click Here</a></small>
        </form>
      </div>
    </div>
  </div>


</main>
<?php include('footer1.php'); ?>  

  </body>
</html>
<?php
}
?>