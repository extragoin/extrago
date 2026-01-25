  
  <?php
  mysqli_close($con);
  ?>
  <footer id="footer" class="footer dark-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">ExtraGo.iN</span>
          </a>
          <div class="footer-contact pt-3">
           
            <p> Uttarakhand,India</p>
            <p><strong>Email:</strong> <span>info@extrago.in</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href="https://www.facebook.com/extragoin"><i class="bi bi-facebook"></i></a>
            <a href="https://instagram.com/extrago_in"><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About us</a></li>
            <li><a href="login.php">Login</a></li>
              <li><a href="signup.php">Sign Up</a></li>
         
            <li><a href="terms.php">Terms of service</a></li>
            <li><a href="privacy.php">Privacy policy</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#">Auto Web Design</a></li>
            <li><a href="#">Auto Web Development</a></li>
            <li><a href="#">Auto Product Management</a></li>
            <li><a href="#">Auto Marketing</a></li>
            <li><a href="#">Auto Seo</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-newsletter">
          <h4>Our Newsletter</h4>
          <p>Subscribe to our newsletter and receive the latest news about our products and services!</p>
          <form action="#" method="post" class="php-email-form">
            <div class="newsletter-form"><input type="email" name="email"><input type="submit" value="Subscribe"></div>
            <div class="loading">Loading</div>
            <div class="error-message"></div>
            <div class="sent-message">Your subscription request has been sent. Thank you!</div>
          </form>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">ExtraGo.iN</strong>
       <span>All Rights Reserved</span></p>

    </div>

  </footer>