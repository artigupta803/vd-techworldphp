
  <?php include('links.php');?>
  <?php include('bottom-header.php');?>

<!-- carousel section  -->
<section id="home">
  <div class="tp-banner-container">
    <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
      <ol class="carousel-indicators">
        <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
        <li data-target="#carousec:\Users\IT\Downloads\www.travelopro.com\www.travelopro.com\public\images\my-icons-collection\25.pngl-example-generic" data-slide-to="1"></li>
        <li data-target="#carousel-example-generic" data-slide-to="2"></li>
        <li data-target="#carousel-example-generic" data-slide-to="3"></li>
      </ol>
      <div class="carousel-inner" role="listbox">
        
        <div class="item active">
          <img src="assets/images/travelpro.jpg" alt="<?= $website_name  ?>, Leading Travel Technology provider">
          <div class="carousel-caption center-mid">
            <h3 data-animation="animated slideInLeft"><?= $website_name  ?> Powers the Technology of Travel Websites</h3>
            <p data-animation="animated slideInRight">Innovate with our Solution for your Online Travel Agency</p>
            
          </div>          
        </div>
        <div class="item">
          <img src="assets/images/take-your-online-travel-business-to-the-next-leavel.jpg" alt="<?= $website_name  ?>, Leading Travel Technology provider">
          <div class="carousel-caption center-mid">
            <h3 data-animation="animated slideInLeft">Take your online travel business<br /> TO THE NEXT LEVEL</h3>
            <p data-animation="animated slideInRight">Join <?= $website_name  ?>'s travel technology platform to build your Travel Portal.</p>
           
          </div>          
        </div>
        <div class="item">
          <img src="assets/images/travel-website-solution.1.jpg" alt="<?= $website_name  ?>, Leading Travel Technology provider">
          <div class="carousel-caption center-mid">
            <h3 data-animation="animated slideInLeft"># 1 Travel Website Solution</h3>
            <p data-animation="animated slideInRight">Powering Global Online Travel Agents</p>
            
          </div>
        </div>
        <div class="item">
          <img src="assets/images/technology-for-online-travel-agencies.jpg" alt="<?= $website_name  ?>, Leading Travel Technology provider">
          <div class="carousel-caption left-top">
            <h3 data-animation="animated slideInDown">Technology For Online Travel Agencies</h3>                        
          </div>
        </div>

        
        </div>

      </div>

      <!-- Controls -->
      <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
        <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
        <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
        <span class="sr-only"></span>
      </a>
    </div>
  </div>
  <script>
    (function($) {

      //Function to animate slider captions
      function doAnimations(elems) {
        //Cache the animationend event in a variable
        var animEndEv = 'webkitAnimationEnd animationend';

        elems.each(function() {
          var $this = $(this),
            $animationType = $this.data('animation');
          $this.addClass($animationType).one(animEndEv, function() {
            $this.removeClass($animationType);
          });
        });
      }

      //Variables on page load
      var $myCarousel = $('#carousel-example-generic'),
        $firstAnimatingElems = $myCarousel.find('.item:first').find("[data-animation ^= 'animated']");

      //Initialize carousel
      $myCarousel.carousel();

      //Animate captions in first slide on page load
      doAnimations($firstAnimatingElems);

      //Pause carousel
      $myCarousel.carousel('pause');


      //Other slides to be animated on carousel slide event
      $myCarousel.on('slide.bs.carousel', function(e) {
        var $animatingElems = $(e.relatedTarget).find("[data-animation ^= 'animated']");
        doAnimations($animatingElems);
      });

    })(jQuery);
  </script>
  </section>
  <!-- Banner ends here -->
  <!-- Second section -->
  <div class="get-agency">
    <div class="container">
      <div class="main-header">
        <h1>GET YOUR ONLINE TRAVEL AGENCY IN JUST 2 WEEKS !</h1>
        <div class="border-500">
          <div class="tp-border"></div>
        </div>
      </div>
      <div class="get-agency-content border-bottom">
        <div class="row">
          <div class="col-md-3 col-sm-6 col-xs-12 border-right ">
            <div class="get-agency-wraper ">
              <div class="icon-div">
                <img src="assets/images/biggest-inventory.png" alt="Inventory" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">
                  Biggest Inventory </p>
                <p>
                  Over 800,000 Hotels, 900+ Airlines Special discounts and much more! </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12 border-right">
            <div class="get-agency-wraper ">
              <div class="icon-div">
                <img src="assets/images/travel-portal-solution-development.png" alt="Layers" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">
                  Turnkey Travel Portal Solutions Development from scratch to Live! </p>
                <p>
                  Next generation <a href="travel-technology-company.php" target="_blank" style="text-decoration:underline;">Travel technology platform</a>, Speed, and Performance </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12 border-right">
            <div class="get-agency-wraper ">
              <div class="icon-div">
                <img src="assets/images/custom-development.png" alt="Advanced Travel Technology" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">
                  Advanced Travel Technology </p>
                <p>
                  <a href="travel-portal-development/travel-booking-software.php" target="_blank" style="text-decoration:underline;">Custom Development</a>, Responsive Design, Flexible solutions
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="get-agency-wraper ">
              <div class="icon-div">
                <img src="assets/images/marketing-and-technology.png" alt="Dedicated account" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">
                  Dedicated account Management </p>
                <p>

                  <a href="business-development.php" target="_blank" style="text-decoration:underline;">Business development</a>, Marketing and Technology Support
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="get-agency-content second">
        <div class="row">
          <div class="col-md-3 col-sm-6 col-xs-12 border-right">
            <div class="get-agency-wraper padding-top-30">
              <div class="icon-div">
                <img src="assets/images/customer-analytics.png" alt="Customer Analytics and Dashboards" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">
                  Customer Analytics and Dashboards </p>
                <p>
                  Gain insight into your business, make smart decisions, maximize your profit. </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12 border-right">
            <div class="get-agency-wraper padding-top-30">
              <div class="icon-div">
                <img src="assets/images/booking-engine-development-with-b2b.png" alt="Advanced Travel Technology" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">
                  Booking Engine Development with B2C and B2B Booking Interface </p>
                <p>
                  <a href="travel-portal-development.php" target="_blank" style="text-decoration:underline;">Online Travel Portal Development</a> with Best Practices
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12 border-right">
            <div class="get-agency-wraper padding-top-30">
              <div class="icon-div">
                <img src="assets/images/complete-admin-central-mid-office-module.png" alt="Advanced Travel Technology" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">Complete Admin & Central Mid office Module</p>
                <p>
                  <a href="content-management-system-cms.php" target="_blank" style="text-decoration:underline;">Content Management System</a>, Reporting Module, Analytics, and More
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="get-agency-wraper padding-top-30 ">
              <div class="icon-div">
                <span class="globe"></span>
                <img src="assets/images/global-content-and-best-proce-guarantee.png" alt="Advanced Travel Technology" class="wow pulse" />
              </div>
              <div class="content">
                <p class="head">Global Content and Best Price Guarantee</p>
                <p>
                  Access global content from multiple <a href="suppliers.php" target="_blank" style="text-decoration:underline;">travel suppliers</a> with the best price guaranteed.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="travelbusiness">
    <div class="container">
      <div class="sub_heading">
        <h4>Sell entire range of travel products under your Brand </h4>
      </div>
      <div class="icon-container">
        <ul class="icon_wraper">
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.05s">
            <span class="sprite sprite-flight"></span>
            <p class="name">
              Flight </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.1s">
            <span class="sprite sprite-hotel"></span>
            <p class="name">
              Hotels </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.15s">
            <span class="sprite sprite-car"></span>
            <p class="name">
              Cars </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.20s">
            <span class="sprite sprite-taxi"></span>
            <p class="name">
              Transfers </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.25s">
            <span class="sprite sprite-cycle"></span>
            <p class="name">
              Sightseeing </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.30s">
            <span class="sprite sprite-holiday"></span>
            <p class="name">
              Holiday </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.35s">
            <span class="sprite sprite-bus"></span>
            <p class="name">
              Bus </p>
          </li>
          <li class="wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.40s">
            <span class="sprite sprite-cruise"></span>
            <p class="name">
              Cruise </p>
          </li>

        </ul>
      </div>
    </div>
  </div>
  <div class="tech-provider">
    <div class="container">
      <div class="row">
        <div class="col-md-5">
          <div class="tech-provide-content">
            <div class="header wow fadeInLeft" ata-wow-duration="1s" data-wow-delay="0.0s">
            </div>
            <div class="content">
              <p class="wow fadeInLeft" ata-wow-duration="1s" data-wow-delay="0.1s">
                We are the Leading Technology provider to the travel industry and we are opening this power to you.
                We have great APIs ready to work under your own Brand.
                As well as a complete White Label portal solution ready to use. </p>
              <p class="wow fadeInLeft" ata-wow-duration="1s" data-wow-delay="0.2s">
                Lastly, Smart Booking Engine for all of your customer’s and Agents booking needs on your own website. </p>
              

            </div>
          </div>
        </div>
        <div class="col-md-7">
          <div class="tech-provider-img">
            <img src="assets/images/lap_travel.png" class="img-lap" alt="Laptop">
          </div>
        </div>
      </div>
    </div>
  </div>
  <!---->     
  <div class="middle-carousel">
    <div class="tp-home-carousel">
      <div class="item color3">
        <div class="container">
          <div class="header main-head">
            <h2>Get your Online Travel Brand Started Today ! </h2>
            <p class="sub-head">
              Find out about our Innovative solutions below! </p>
          </div>
        </div>
      </div>
      <div class="item">
        <div class="container">
          <div class="header">
            <h4><a href="best-travel-API.php" target="_blank" style="text-decoration:underline;">API Integration</a></h4>
            <div class="border-100">
              <div class="tp-black-border"></div>
            </div>
            <div class="clearfix">

            </div>
          </div>
          <div class="content_wraper">
            <div class="same-height-sm">
              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single right">
                <div class="img-div wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.1s">
                  <img src="assets/images/api-integrations.png" class="img-responsive" alt="All device">
                </div>
              </div>
              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single">
                <div class="text-div wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.1s">
                  <p class="quote">
                    Flight, Hotel, car, Transfers, and <a href="sightseeing-api.php" target="_blank" style="text-decoration:underline;">sightseeing API Integrations</a> – Unique API for each of these products to choose what to include in your travel portal. </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="item img-bg" style="background-image:url('assets/images/white-lable (2).jpg');">
        <div class="container">
          <div class="header">
            <h4 class="text-white">White Label</h4>
            <div class="border-100">
              <div class="tp-white-border"></div>
            </div>
            <div class="clearfix"></div>
          </div>
          <div class="content_wraper">
            <div class="same-height-sm">
              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single">
                <div class="text-div wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.1s">
                  <p class="quote">
                    Get our <a href="white-label-travel-portal.php" target="_blank" style="text-decoration:underline;">white label travel portal</a> to fit your brand, and benefit from our worldwide Inventory
                  </p>
                </div>
              </div>
              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single right">
                <div class="img-div wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.1s">
                  <img src="assets/images/whiite-label--pc.png" class="img-responsive" alt="All device">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="item">
        <div class="container">
          <div class="header">
            <h4>Booking Engines </h4>
            <div class="border-100">
              <div class="tp-black-border"></div>
            </div>
            <div class="clearfix">

            </div>
          </div>
          <div class="content_wraper">
            <div class="same-height-sm">

              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single right">
                <div class="img-div wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.1s">
                  <img src="assets/images/white/lap-trav.png" class="img-responsive" alt="All device">
                </div>
              </div>
              <div class="col-md-6 col-sm-6 col-xs-12 same-height-single">
                <div class="text-div wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.1s">
                  <p class="quote">
                    Most advanced <a href="b2c-travel-booking.php" target="_blank" style="text-decoration:underline;">Travel Booking Solutions</a> to go live on your site in just 3 weeks </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div><!---->
  <div class="diamond more-profit">
    <div class="container">
      <div class="header">
        <h2 class="main">More profit for you, More savings for your customers</h2>
        <p class="sub">
          <?= $website_name  ?> delivers the best priced global travel content while reducing the overall search and book time, helping drive new sales to your company, better profits, and satisfied customers. </p>
      </div>
    </div>
  </div> 


<?php include('footer.php'); ?>