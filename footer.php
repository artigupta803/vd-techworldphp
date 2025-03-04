
<footer class="footer">
  <div class="footer-bg lazy-loading">
    <div class="container">
      <div class="row">
        <div class="col-lg-3 col-md-3 col-sm-6">
          <div class="footer-logo">
            <div class="f-logo">
              <img src="assets/images/vdt-logo-png.png" class="" alt="vdTech world Footer Logo">
            </div>
            <div class="footer-decript">
              <p>
                <?= $website_name  ?> is an International Travel Technology and Travel Software Development Company and we partner with our Clients to provide strong online distribution capabilities.
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6">
          <div class="footer-link-wraper">
            <div class="link-heading">
              <h4>About <?= $website_name  ?></h4>
            </div>
            <ul class="footer-link">
              <li>
                <a href="about.php">About Us</a>
              </li>
              <li>
                <a href="contact.php">Contact Us</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-lg-2 col-md-2 col-sm-6">
          <div class="footer-link-wraper">
            <div class="link-heading">
              <h4>Product</h4>
            </div>
            <ul class="footer-link">
              <li>
                <a href="best-travel-API.php">API</a>
              </li>
              <li>
                <a href="features.php">Features</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-lg-2 col-md-2 col-sm-6">
          <div class="footer-link-wraper">
            <div class="link-heading">
              <h4>Legal</h4>
            </div>
            <ul class="footer-link">
              <li>
                <a href="terms-use.php">Terms and Conditions</a>
              </li>
              <li>
                <a href="policy.php">Policy</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-lg-2 col-md-2 col-sm-6">
          <div class="footer-link-wraper">
            <div class="link-heading">
              <h4>Contact</h4>
            </div>
            <ul class="footer-link">
              <li>
                <a href="mailto:support@<?= $website_name  ?>@gmail.com"><?php echo $contact_email?></a>
              </li>
              <li>
                <a><?php echo  $contact_phone ?></a>
              </li>
              <li>
                <a><?php echo $contact_phone ?></a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- <div class="copy-right">
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <p>Copyright © 2020 <?= $website_name  ?>All rights reserved.</p>
        </div>
        <div class="col-md-8">
          <ul class="social-footer">
            <li>
              <a href="#" target="_blank" title="Facebook">
                <span class="one"><i class="fa fa-facebook"></i></span>
                <span class="two"><i class="fa fa-facebook"></i></span>
              </a>
            </li>
            <li>
              <a href="#" target="_blank" title="Twitter">
                <span class="one"><i class="fa fa-twitter"></i></span>
                <span class="two"><i class="fa fa-twitter"></i></span>
              </a>
            </li>
            <li>
              <a href="#" target="_blank" title="Tumblr">
                <span class="one"><i class="fa fa-tumblr"></i></span>
                <span class="two"><i class="fa fa-tumblr"></i></span>
              </a>
            </li>
            <li>
              <a href="#" target="_blank" title="Pinterest">
                <span class="one"><i class="fa fa-pinterest"></i></span>
                <span class="two"><i class="fa fa-pinterest"></i></span>
              </a>
            </li>
            <li>
              <a href="#" target="_blank" title="Flicr">
                <span class="one"><i class="fa fa-flickr"></i></span>
                <span class="two"><i class="fa fa-flickr"></i></span>
              </a>
            </li>
            <li>
              <a href="#" target="_blank" title="Instagram">
                <span class="one"><i class="fa fa-instagram"></i></span>
                <span class="two"><i class="fa fa-instagram"></i></span>
              </a>
            </li>
            <li>
              <a href="#" target="_blank" title="Myspace">
                <span class="one"><i class="fa fa-foursquare"></i></span>
                <span class="two"><i class="fa fa-foursquare"></i></span>
              </a>
            </li>
            <li>
              <a href="#" target="_blank" title="Linkedin">
                <span class="one"><i class="fa fa-linkedin"></i></span>
                <span class="two"><i class="fa fa-linkedin"></i></span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div> -->
</footer>

<a href="#" id="toTop"><i class="fa fa-angle-up"></i></a>
<!--Start of Tawk.to Script-->


<script type="text/javascript" src="assets/js/lozad.min.js"></script>
<!-- SLIDER SCRIPTS  -->
  <script src="assets/js/slider/owl.carousel.min.js"></script>
  <script type="text/javascript" src="assets/js/slider/jquery.event.move.js"></script>
  <script type="text/javascript" src="assets/js/slider/responsive-slider.min.js"></script>
  <script>
    $(function(){
     var shrinkHeader = 100;
      $(window).scroll(function() {
        var scroll = getCurrentScroll();
          if ( scroll >= shrinkHeader ) {
               $('.navbar-travelopro').addClass('shrink');
            }
            else {
                $('.navbar-travelopro').removeClass('shrink');
            }
      });
    function getCurrentScroll() {
        return window.pageYOffset || document.documentElement.scrollTop;
        }
    });
  </script>
 
</body>
</html>
