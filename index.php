<?php
include_once 'modules/variables.php';
include_once 'modules/header.php';
include_once 'modules/db_module.php'; // Ensure this contains a valid $con connection
include_once 'modules/session1.php';
include_once 'modules/function.php';
session_start();

// Enable error reporting for debugging
//error_reporting(E_ALL);
//ini_set('display_errors', 1);

// Ensure database connection exists
if (!isset($con)) {
    die("Database connection is missing.");
}
/**
 * Function to get the current domain name
 */


// Get domain
$domain = getDomainName();

$sdomain = null;

// If the domain is NOT "extrago.in", fetch the subdomain from the database
if ($domain !== "extrago.in") {
    $domain_sql = "SELECT `subdomain` FROM `sdomain` WHERE `added_domain` = ?";

    // Use prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($con, $domain_sql);
    mysqli_stmt_bind_param($stmt, "s", $domain);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $domain_data = mysqli_fetch_assoc($result);

    $sdomain = $domain_data['subdomain'] ?? null;
}

// If no subdomain is found, try extracting from the URL
if (!$sdomain) {
    $host_parts = explode('.', $_SERVER['HTTP_HOST']);

    if (count($host_parts) > 2) {
        $sdomain = $host_parts[count($host_parts) - 3]; // Get subdomain part
    } elseif (isset($_GET['sdomain'])) {
        $sdomain = htmlentities(trim(addslashes($_GET['sdomain'])));
    }
}

// If the subdomain is "bhatt", load books page
if ($sdomain === "bhatt") {
    include_once 'books/index.php';
    exit;
}

// Check if the subdomain exists in the database
$subdomain_sql = "SELECT `id` FROM `sdomain` WHERE `subdomain` = ?";
$stmt = mysqli_prepare($con, $subdomain_sql);
mysqli_stmt_bind_param($stmt, "s", $sdomain);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$subdomain_data = mysqli_fetch_assoc($result);

$sid = $subdomain_data['id'] ?? null;

// If subdomain exists, show home.php
if ($sid && $sdomain !== 'extrago') {
    include_once 'home.php';
    exit;
} else {
    // If subdomain doesn't exist, redirect to the default page
  //  header("Location: https://extrago.in/");
 //   exit;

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

<title>Extrago.in | Website Builder with Hosting, Domain & SEO</title>
<meta name="title" content="Extrago.in | Free Website Builder with Hosting, Domain & SEO">
<meta name="description" content="Build your website for free with Extrago.in. Enjoy free hosting, free .in domain, automatic SEO, responsive Bootstrap templates, and dynamic features. No coding needed. Start now!">
<meta name="keywords" content="free website builder, ai website builder, free hosting, free domain, free .in domain, automatic SEO, SEO tools, responsive website, dynamic website, website builder India, bootstrap website templates, bootstrap themes, no coding website, drag and drop builder, mobile-friendly website, create website free, personal website builder, business website builder, blog website, free portfolio site, fast website hosting, secure website hosting, launch website free, free website creation, start website free, custom domain, Indian website builder, Extrago.in, beginner friendly website builder, easy website builder, web development free, website design free, online presence free, create website 2025">
<meta name="author" content="Extrago.in">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="https://extrago.in/">
<meta property="og:title" content="Extrago.in | Free Website Builder with Hosting, Domain & SEO">
<meta property="og:description" content="Create a free dynamic website with Extrago.in. Get hosting, a domain, SEO tools, and beautiful Bootstrap themes—completely free.">
<meta property="og:image" content="https://extrago.in/img/extrago.jpg" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="https://extrago.in/">
<meta name="twitter:title" content="Extrago.in | Free Website Builder with Hosting, Domain & SEO">
<meta name="twitter:description" content="Launch your free website with Extrago.in. Free hosting, free domain, SEO automation, Bootstrap themes, and more. Perfect for beginners.">
<meta name="twitter:image" content="https://extrago.in/img/extrago.jpg">
<link rel="canonical" href="/index.php" />
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assetsfront/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assetsfront/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assetsfront/vendor/aos/aos.css" rel="stylesheet">
  <link href="assetsfront/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assetsfront/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assetsfront/css/main.css" rel="stylesheet">

</head>

<body class="index-page">


<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="index.php" class="logo d-flex align-items-center">
        <!-- Uncomment the line below if you also wish to use an image logo -->
         <img src="/img/icon.jpg" alt="logo">
        <h1 class="sitename">ExtraGo</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero">Home</a></li>
          <li><a href="#about">About Us</a></li>
      
         <!-- <li><a href="#gallery">Gallery</a></li> -->
        
          <li><a href="#pricing">Pricing</a></li>
          
          <li><a href="#contact">Contact</a></li>
          <li><a href="login.php">Login</a></li>
              <li><a href="signup.php">Sign Up</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>




  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">
      <img src="assetsfront/img/hero-bg-2.jpg" alt="" class="hero-bg">

      <div class="container">
        <div class="row gy-4 justify-content-between">
          <div class="col-lg-4 order-lg-last hero-img" data-aos="zoom-out" data-aos-delay="100">
            <img src="assetsfront/img/hero-img.png" class="img-fluid animated" alt="">
          </div>

          <div class="col-lg-6  d-flex flex-column justify-content-center" data-aos="fade-in">
            <h1>Build Your Own Website or Blog With <span>ExtraGo.iN</span></h1>
            <p>ExtraGo is a premium online website builder with Free Hosting, Domain and SEO.</p>
            <div class="d-flex">
              <a href="signup.php" class="btn-get-started">Create Account</a>
              <a href="login.php" class="btn-get-started">Login</a>
              
            
            </div>
          </div>

        </div>
      </div>

      <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28 " preserveAspectRatio="none">
        <defs>
          <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"></path>
        </defs>
        <g class="wave1">
          <use xlink:href="#wave-path" x="50" y="3"></use>
        </g>
        <g class="wave2">
          <use xlink:href="#wave-path" x="50" y="0"></use>
        </g>
        <g class="wave3">
          <use xlink:href="#wave-path" x="50" y="9"></use>
        </g>
      </svg>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-xl-center gy-5">

          <div class="col-xl-5 content">
            <h3>About Us</h3>
            <h2>ExtraGo.in — Web Builder & Website Creation Platform</h2>
            <p>
                <p>
  ExtraGo is a powerful, easy-to-use web builder that lets anyone create
  <strong>professional, responsive websites without coding</strong>. Built on
  <strong>Bootstrap 5</strong>, it offers a modern <strong>drag-and-drop page builder</strong>,
  ready-made templates, an <strong>SEO-friendly structure</strong>, and fast performance
  across all devices. ExtraGo includes <strong>built-in content management</strong>,
  user login and plan management, trial and subscription support, and
  <strong>security features</strong> such as captcha and session protection, along with
  flexible customization using <strong>HTML, CSS, and JavaScript</strong>.
  Whether you’re building a business website, blog, portfolio, or landing page,
  ExtraGo helps you <strong>launch, manage, and grow your online presence quickly and reliably</strong>.
</p>
<br><br>

                
            
<p>
  You can quickly design and customize <strong>responsive, mobile-first websites with ExtraGo</strong>, making website creation fast, simple, and efficient. ExtraGo enables <strong>easy front-end and back-end development without any programming knowledge</strong>, allowing anyone to build professional websites effortlessly. It features <strong>dynamic variables</strong>, a fully <strong>responsive front end</strong>, an intuitive <strong>drag-and-drop editor</strong>, and <strong>multiple ready-to-use themes</strong> that can be installed instantly. With powerful customization options and built-in management tools, ExtraGo helps you get your website <strong>ready and live within minutes</strong>.
</p>




                
            </p>
            <a href="about.php" class="read-more"><span>Read More</span><i class="bi bi-arrow-right"></i></a>
          </div>

          <div class="col-xl-7">
            <div class="row gy-4 icon-boxes">

              <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="icon-box">
                  <i class="bi bi-buildings"></i>
                  <h3>Free Hosting</h3>
                  <p>With Extrago website creation tool, you will get free hosting
                  on our cloud server.</p>
                </div>
              </div> <!-- End Icon Box -->

              <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="icon-box">
                  <i class="bi bi-clipboard-pulse"></i>
                  <h3>Unlimited Premium Themes</h3>
                  <p>Install any theme of your choice for your website from
                  unlimited premium themes.

                  </p>
                </div>
              </div> <!-- End Icon Box -->

              <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="icon-box">
                  <i class="bi bi-command"></i>
                  <h3>Own Domain and Subdomain</h3>
                  <p>
                     You can add your own domain or Subdomain of extrago for your
                      website.


                  </p>
                </div>
              </div> <!-- End Icon Box -->

              <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="icon-box">
                  <i class="bi bi-graph-up-arrow"></i>
                  <h3>Variable System and UI Editor</h3>
                  <p>
                  Easy Variable system to ready your website right from
                  your android mobile and drag & drop editor for PC to
                  customize themes.

                  </p>
                </div>
              </div> <!-- End Icon Box -->

            </div>
          </div>

        </div>
      </div>

    </section><!-- /About Section -->
    
    
    <!-- Features Section -->
    <section id="features" class="features section">

      <div class="container">
        <h3 style="padding: 1px;color:green;">Top Trending Websites</h3>
        <div class="row gy-4">

          <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="features-item">
              <i class="bi bi-shuffle" style="color: #ffbb2c;"></i>
              <h3><a target="_blank" href="https://news.extrago.in" class="stretched-link">Dynamic News</a></h3>
            </div>
          </div><!-- End Feature Item -->
          
          
          <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="features-item">
              <i class="bi bi-shuffle" style="color: #5578ff;"></i>
              <h3><a target="_blank" href="https://watchmart.extrago.in" class="stretched-link"> Watchmart E-commerce</a></h3>
            </div>
          </div><!-- End Feature Item -->
          
          
          
          <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="features-item">
              <i class="bi bi-infinity" style="color: #5578ff;"></i>
              <h3><a target="_blank" href="https://cozy.extrago.in" class="stretched-link"> Restaurant </a></h3>
            </div>
          </div><!-- End Feature Item -->

          <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="features-item">
              <i class="bi bi-infinity" style="color: #5578ff;"></i>
              <h3><a target="_blank" href="https://ngo.extrago.in" class="stretched-link"> NGO Site </a></h3>
            </div>
          </div><!-- End Feature Item -->

          <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="300">
            <div class="features-item">
              <i class="bi bi-mortarboard" style="color: #e80368;"></i>
              <h3><a target="_blank" href="https://champawat.extrago.in" class="stretched-link">Champawat Landing Page</a></h3>
            </div>
          </div><!-- End Feature Item -->
          
          
          <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="features-item">
              <i class="bi bi-infinity" style="color: #5578ff;"></i>
              <h3><a target="_blank" href="https://himalayakrantiparty.extrago.in" class="stretched-link"> Himalaya Kranti Party</a></h3>
            </div>
          </div><!-- End Feature Item -->

          <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="400">
            <div class="features-item">
              <i class="bi bi-nut" style="color: #e361ff;"></i>
              <h3><a target="_blank" href="https://landingpage.extrago.in" class="stretched-link">One Pager Landing Page</a></h3>
            </div>
          </div><!-- End Feature Item -->



        </div>

      </div>

    </section><!-- /Features Section -->

    
    <!-- Pricing Section -->
    <section id="pricing" class="pricing section">



      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Pricing</h2>
        <div><span>Check Our</span> <span class="description-title">Pricing</span></div>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="pricing-item">

              <h3>Free/trial Plan</h3>
              <p class="description">You can create your own website with our trial
              plan. One Month Trial for all features. </p>
              <h4><sup>₹</sup>0<span> / month</span></h4>
              <a href="signup.php?pid=1" class="cta-btn">Start a free trial</a>
              <p class="text-center small">Do it Yourself Plan</p>
              <ul>
                <li><i class="bi bi-check"></i> <span>1 Website.</span></li>
                <li><i class="bi bi-check"></i> <span>1 GB Disc Space.</span></li>
                <li><i class="bi bi-check"></i> <span>Unmetered Bandwidth.</span></li>
                <li><i class="bi bi-check"></i> <span>Responsive Design.</span></li>
                <li><i class="bi bi-check"></i> <span>Free SSL</span></li>
                <li><i class="bi bi-check"></i> <span>Free SubDomain</span></li>

                <li class="na"><i class="bi bi-x"></i> <span>Free Premium Themes.</span></li>
                <li class="na"><i class="bi bi-x"></i> <span>Dynamic Website</span></li>
                <li class="na"><i class="bi bi-x"></i> <span>Free Domain</span></li>
                <li class="na"><i class="bi bi-x"></i> <span>Free Support</span></li>

              </ul>
            </div>
          </div><!-- End Pricing Item -->

          <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="pricing-item featured">
              <p class="popular">Popular</p>
              <h3>Business Plan</h3>
              <p class="description">Create your own website for your small business.</p>
              <h4><sup>₹</sup>399<span> / month</span></h4>
              <a href="signup.php?pid=2" class="cta-btn">Get Started Now</a>
              <p class="text-center small">Paid Annually</p>

              <ul>
              <li><i class="bi bi-check"></i> <span>1 Website.</span></li>
                <li><i class="bi bi-check"></i> <span>3 GB Disc Space.</span></li>
                <li><i class="bi bi-check"></i> <span>Unmetered Bandwidth.</span></li>
                <li><i class="bi bi-check"></i> <span>Responsive Design.</span></li>
                <li><i class="bi bi-check"></i> <span>Free SSL</span></li>
                <li><i class="bi bi-check"></i> <span>Free Premium Themes.</span></li>
                <li><i class="bi bi-check"></i> <span>Dynamic Website</span></li>
                <li><i class="bi bi-check"></i> <span>Free SubDomain</span></li>

                <li><i class="bi bi-check"></i> <span>Free Support</span></li>
                <li class="na"><i class="bi bi-x"></i> <span>Free Domain</span></li>

              </ul>
            </div>
          </div><!-- End Pricing Item -->

          <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="300">
            <div class="pricing-item">
              <h3>Developer Plan</h3>
              <p class="description">Create 5 websites in a single account</p>
              <h4><sup>₹</sup>999<span> / month</span></h4>
              <a href="signup.php?pid=3" class="cta-btn">Get Started Now</a>
              <p class="text-center small">Best for Developers, Paid Annually</p>
              <ul>
                    <li><i class="bi bi-check"></i> <span>5 Website.</span></li>
                <li><i class="bi bi-check"></i> <span>15 GB Disc Space.</span></li>
                <li><i class="bi bi-check"></i> <span>Unmetered Bandwidth.</span></li>
                <li><i class="bi bi-check"></i> <span>Responsive Design.</span></li>
                <li><i class="bi bi-check"></i> <span>Free SSL</span></li>
                <li><i class="bi bi-check"></i> <span>Free Premium Themes.</span></li>
                <li><i class="bi bi-check"></i> <span>Dynamic Website</span></li>
                <li><i class="bi bi-check"></i> <span>Free SubDomain</span></li>

                <li><i class="bi bi-check"></i> <span>Free Support</span></li>
                <li><i class="bi bi-check"></i> <span>1 .in Free Domain</span></li>

              </ul>
            </div>
          </div><!-- End Pricing Item -->

        </div>

      </div>

    </section><!-- /Pricing Section -->


    
    <!-- Stats Section -->
    <section id="stats" class="stats section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="bi bi-emoji-smile"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="1" class="purecounter"></span>
              <p>Happy Clients</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="bi bi-journal-richtext"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="521" data-purecounter-duration="1" class="purecounter"></span>
              <p>Projects</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="bi bi-headset"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="1463" data-purecounter-duration="1" class="purecounter"></span>
              <p>Hours Of Support</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="bi bi-people"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="15" data-purecounter-duration="1" class="purecounter"></span>
              <p>Hard Workers</p>
            </div>
          </div><!-- End Stats Item -->

        </div>

      </div>

    </section><!-- /Stats Section -->

    <!-- Details Section -->
    <section id="details" class="details section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Details</h2>
        <div><span>Check Our</span> <span class="description-title">Details</span></div>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4 align-items-center features-item">
          <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="100">
            <img src="assetsfront/img/details-1.png" class="img-fluid" alt="">
          </div>
          <div class="col-md-7" data-aos="fade-up" data-aos-delay="100">
            <h3>Effortless Website design with Drag and Drop Editor</h3>
            <p class="fst-italic">
            Extrago.in offers a next-generation WYSIWYG
            (What You See Is What You Get) editor that allows users to
            add elements to their websites easily. With pre-coded
            design sets, you can have your website live within minutes
            without any programming knowledge.
            </p>
            <ul>
              <li><i class="bi bi-check"></i><span>Free Themes</span></li>
              <li><i class="bi bi-check"></i> <span>Drag and Drop Editor</span></li>
              <li><i class="bi bi-check"></i> <span>Mobile First Websites</span></li>
            </ul>
          </div>
        </div><!-- Features Item -->

        <div class="row gy-4 align-items-center features-item">
          <div class="col-md-5 order-1 order-md-2 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
            <img src="assetsfront/img/details-2.png" class="img-fluid" alt="">
          </div>
          <div class="col-md-7 order-2 order-md-1" data-aos="fade-up" data-aos-delay="200">
            <h3>Dynamic Websites Without Coding</h3>
            <p class="fst-italic">
              Extrago.in enables users to create dynamic websites without any
              coding skills. The simple tags and variable system allow for the
              development of dynamic sites effortlessly. ​
            </p>
            <ul>
              <li><i class="bi bi-check"></i> <span>Variable System.</span></li>
              <li><i class="bi bi-check"></i><span>Tag System.</span></li>
              <li><i class="bi bi-check"></i> <span>Dynamic Data System.</span></li>
            </ul>
          </div>
        </div><!-- Features Item -->

        <div class="row gy-4 align-items-center features-item">
          <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out">
            <img src="assetsfront/img/details-3.png" class="img-fluid" alt="">
          </div>
          <div class="col-md-7" data-aos="fade-up">
            <h3>Responsive Design, Mobile, Tablet and Desktop Friendly</h3>
            <p>
              All websites created with Extrago.in are responsive,
              ensuring they are mobile-first and compatible with both computers and
               mobile devices. This guarantees an optimal viewing experience across
               various devices. ​

              </p>
            <ul>
              <li><i class="bi bi-check"></i> <span>Mobile Friendly.</span></li>
              <li><i class="bi bi-check"></i><span>Desktop Friendly.</span></li>
              <li><i class="bi bi-check"></i> <span>Tablet Friendly.</span></li>
            </ul>
          </div>
        </div><!-- Features Item -->


      </div>

    </section><!-- /Details Section -->

    <!-- Gallery Section     -->


    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section dark-background">

      <img src="assetsfront/img/testimonials-bg.jpg" class="testimonials-bg" alt="">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assetsfront/img/testimonials/logoukhs.jpg" class="testimonial-img" alt="">
                <h3>Suraj Ladwal</h3>
                <h4>Ceo &amp; Founder, UKHS</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>
                  Extrago is a good plateform for new businesses to get their website at low cost.

                  </span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assetsfront/img/testimonials/logocpt.png" class="testimonial-img" alt="">
                <h3>Deepak Joshi</h3>
                <h4>CEO, Champawat News</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>
                      I created my website with extrago and I am very satisfied with their
                      Services.
                  </span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assetsfront/img/testimonials/logoujala.png" class="testimonial-img" alt="">
                <h3>Vidya Sagar</h3>
                <h4>News Portal Owner</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>
                      Overall good tool for new website designers and developers.
                  </span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->


          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Testimonials Section -->

    <!-- Team Section -->
   <!--  <section id="team" class="team section">

     
      <div class="container section-title" data-aos="fade-up">
        <h2>Team</h2>
        <div><span>Check Our</span> <span class="description-title">Team</span></div>
      </div>

      <div class="container">

        <div class="row gy-5">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="member">
              <div class="pic"><img src="assetsfront/img/team/admin.jpg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>LD Bhatt</h4>
                <span>Chief Executive Officer</span>
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="member">
              <div class="pic"><img src="assetsfront/img/team/team-2.jpg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Dheeraj Tiwari</h4>
                <span>Product Manager</span>
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="member">
              <div class="pic"><img src="assetsfront/img/team/team-3.jpg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Lalit Dev</h4>
                <span>SEO Expert</span>
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div>
          

        </div>

      </div>

    </section>
    -->
    
    <!-- /Team Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <div><span>Check Our</span> <span class="description-title">Contact</span></div>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Address</h3>
                <p> Uttarakhand, INDIA.</p>
              </div>
            </div><!-- End Info Item -->


            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p>info@extrago.in</p>
              </div>
            </div><!-- End Info Item -->

          </div>

          <div class="col-lg-8">


          <form action="contact.php" method="post" data-aos="fade-up" data-aos-delay="200">
  <div class="row g-4">

    <div class="col-md-6">
      <input type="text" name="fname" class="form-control" placeholder="Your Name" required>
    </div>

    <div class="col-md-6">
      <input type="email" name="email" class="form-control" placeholder="Your Email" required>
    </div>

    <div class="col-md-12">
      <textarea name="message" rows="6" class="form-control" placeholder="Message" required></textarea>
    </div>

    <div class="col-md-12 text-center">
      
      <input type="submit" name="submit" value="Send Message" class="btn btn-primary px-4">
    </div>

  </div>
</form>



          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>


<?php
include('footer1.php');
?>



  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assetsfront/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assetsfront/vendor/php-email-form/validate.js"></script>
  <script src="assetsfront/vendor/aos/aos.js"></script>
  <script src="assetsfront/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assetsfront/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assetsfront/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assetsfront/js/main.js"></script>

</body>

</html>
<?php
}
?>