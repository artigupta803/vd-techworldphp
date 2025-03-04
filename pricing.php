<?php include('links.php');?>
<?php include('bottom-header.php');?>

  <section id="pricing">
    <div class="pricing-banner lazy-loading" style="background-image:url('assets/images/pricing/pricing.png');">
      <div class="container">
        <div class="heading wow fadeInDown" data-wow-duration="1s">
          <h2 class="text-center text-white">Pricing</h2>
          <p>
            Developing Core Capabilities across various Travel Business Areas
          </p>
        </div>
      </div>
      <div class="arrow"></div>
    </div>
    <div class="white-bg-section">
      <div class="container">
        <div class="sm-show">
          <div class="sm-buttons tp-hs-btn">
            <div class="btn-group" role="group" aria-label="...">
              <button type="button" class="btn btn-default active">Basic</button>
              <button type="button" class="btn btn-default">Advanced</button>
              <button type="button" class="btn btn-default">Premium</button>
              <button type="button" class="btn btn-default">Platinum</button>
              <button type="button" class="btn btn-default">Enterprise</button>
            </div>
          </div>
        </div>
        <script>
        $(document).ready(function() {
          $(".tp-hs-btn .btn-default").click(function () {
            $(".tp-hs-btn .btn-default").removeClass('active');
            $(this).addClass('active');
            var class_n=$(this).html().toLowerCase();
            if(class_n == "basic"){
              $(".price-table-wraper table .basic").show();
              $(".price-table-wraper table .advanced").hide();
              $(".price-table-wraper table .premium").hide();
              $(".price-table-wraper table .platinum").hide();
              $(".price-table-wraper table .enterprise").hide();
            }
            else if(class_n == "advanced"){
              $(".price-table-wraper table .basic").hide();
              $(".price-table-wraper table .advanced").show();
              $(".price-table-wraper table .premium").hide();
              $(".price-table-wraper table .platinum").hide();
              $(".price-table-wraper table .enterprise").hide();
            }
            else if(class_n == "premium"){
              $(".price-table-wraper table .basic").hide();
              $(".price-table-wraper table .advanced").hide();
              $(".price-table-wraper table .premium").show();
              $(".price-table-wraper table .platinum").hide();
              $(".price-table-wraper table .enterprise").hide();
            }
            else if(class_n == "platinum"){
              $(".price-table-wraper table .basic").hide();
              $(".price-table-wraper table .advanced").hide();
              $(".price-table-wraper table .premium").hide();
              $(".price-table-wraper table .platinum").show();
              $(".price-table-wraper table .enterprise").hide();
            }
            else{
              $(".price-table-wraper table .basic").hide();
              $(".price-table-wraper table .advanced").hide();
              $(".price-table-wraper table .premium").hide();
              $(".price-table-wraper table .platinum").hide();
              $(".price-table-wraper table .enterprise").show();
            }
          });
        });
        </script>
        <div class="price-table-wraper">
            <div class="table-responsive">
          <table class="table table-bordered table-hover price-table">
            <thead>
              <tr>
                <td class="left-menu">

                </td>
                <td class="basic cmn">
                  <span class="plan">Basic</span>
                  <span class="desc">All the basics for starting a new travel business</span>
                </td>
                <td class="advanced cmn">
                  <span class="plan">Advanced</span>
                  <span class="desc">Advanced features for starting a new travel business</span>
                </td>
                <td class="premium cmn">
                  <span class="plan">Premium</span>
                  <span class="desc">Everything you need for a growing travel  business</span>
                </td>
                <td class="platinum cmn">
                  <span class="plan">Platinum</span>
                  <span class="desc">Advanced features for scaling your travel  business</span>
                </td>
                <td class="enterprise cmn">
                  <span class="plan">Enterprise</span>
                  <span class="desc">Enterprise-grade solutions for high volume merchants, and large businesses.</span>
                </td>
              </tr>
			  <tr>
                <td class="left-menu">

                </td>
                <td class="basic cmn" style="vertical-align: top;">
				  <span style="font-weight: 800;">Hotel<span>
                </td>
                <td class="advanced cmn" style="vertical-align: top;">
				  <span style="font-weight: 800;">Hotel + Flight<span>
                </td>
                <td class="premium cmn" style="vertical-align: top;">
				  <span style="font-weight: 800;">Hotel + Flight + Holiday<span>
                </td>
                <td class="platinum cmn" style="vertical-align: top;">
				  <span style="font-weight: 800;">Hotel + Flight + Holiday + Car<span>
                </td>
                <td class="enterprise cmn" style="vertical-align: top;">

				  <span style="font-weight: 800;">To meet customized portal requirements.<span>
                </td>
              </tr>
            </thead>
			            <tbody>
			              <tr>
                <td class="left-menu heading" colspan="6">
                  Features
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Hotel Booking Engine
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Flight Booking Engine
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Holiday Package CRS
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Car Booking Engine
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Secure authentication via HTTPS #
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Advertisement on B2B Dashboard
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Live Chat
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Sightseeing Booking Engine
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Transfers Booking Engine
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Hotel Extranet
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Custom Design & Development*
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <!-- ################################### -->
              <tr>
                <td class="left-menu">
                  Currency Converter Integration*
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  XML/ API Integration of Customer's Preferred Suppliers
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Custom Own Inventory Management System Module [ CRS ]*
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Custom Functionality / Module Development *
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <span class="dash"></span>
                </td>
                <td class="platinum cmn">
                  <span class="dash"></span>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Agents can upload their logo and details
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <!-- ############## ALL ################ -->
              <tr>
                <td class="left-menu">
                  Pre integrated GDS  & API  [ No API or GDS Required  ]
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Vdtech World Platform
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Travel Portal Development with Best Practices
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Booking Engine Development with B2C & B2B
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Admin Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  B2C User Creation
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
			  <tr>
                <td class="left-menu">
                  B2B User Creation
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Central Mid office Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Mark up Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Invoicing Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Home Page & Footer Content Management System
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Reporting Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Analytics
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Web Hosting and Server Maintenance
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  User Management Module
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Responsive Design and Development
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Unlimited Transactions and Users
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Complete Booking Management
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Basic Accounting Features
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Live Voucher
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Agentwise Transaction Reports,
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Web design
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  About Us, Contact Us, Disclaimer, Terms and Conditions
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Payment Gateway Integration
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  TOP Up System / Credit Management
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Booking Cancellations
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Visa Enquiry Form
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Customer Login
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  No Transaction Fee
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Highly secure encryption of Data
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  License to use the application for unlimited set of users.
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Google Map Integration
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Connect to Social Media Pages
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Real Time connectivity with GDS and Other Suppliers
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Online booking engine – Search, review, passenger details , book and confirmation
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Multiple Sales Channels
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Complete Booking Management & fulfilment
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Sub Agent Management with credit policy management
                </td>
                <td class="basic cmn">
                  <span class="dash"></span>
                </td>
                <td class="advanced cmn">
                  <span class="dash"></span>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Manage Mark ups and commission
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Multiple Filter options
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Unique Home Page layout tailored to each company’s image
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Real time inventory constantly updated
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Add unlimited agents or subagents
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Dedicated account Manager
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Personalized service
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Auto emailing to customer
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown wow fadeInDown"></i>
                </td>
              </tr>
              <tr>
                <td class="left-menu">
                  Easy tracking system
                </td>
                <td class="basic cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="advanced cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="premium cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="platinum cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
                <td class="enterprise cmn">
                  <i class="fa fa-check wow fadeInDown"></i>
                </td>
              </tr>
            </tbody>
          </table>
          </div>
        </div>
        <div class="alert alert-success">
          <div class="note">
            <ul>
              <li>
                # Customer to provide us the SSL Certificate
              </li>
              <li>
                * Optional Modules Integrated up on Request with applicable Pricing
              </li>
            </ul>
          </div>
        </div>

         <div class="desc-sec">
          <div class="">
              <h1>Custom Travel Technology Solution For Travel Industry</h1>
              <h2>Vdtech World is #1 Travel Technology Company for Travel Technology solutions. We offer complete travel portal development, travel technology software, booking engines for travel agencies.</h2>
            <p>
              The digital era has greatly revolutionized the way people plan their trip. Due to great competition, viability and success of the <a href="corporate-travel-portal.html" target="_blank" style="text-decoration:underline;">Travel & Hospitality Companies</a> based on personalized service and exceptional customer experience, before, during and after the trip.
            </p>

            <div class="margin-tb">
              <p>
                <b>Some of the key challenges facing the travel and hospitality industry are:</b>
              </p>

              <ul>
                <li>
                  Evaluate the risk in the investment for the travel and hospitality infrastructure
                </li>
                <li>
                  Increased tax rates and a strong impact on global travel
                </li>
                <li>
                  Reduce costs and increase profitability
                </li>
                <li>
                  Meeting the increasing demands and expectations of travelers
                </li>
                <li>
                  Implementing new technology to stay ahead of the competition
                </li>
              </ul>
            </div>
            <br/>
            <h4>World’s Leading Travel Technology Company Provide best Travel Technology Solutions
</h4><br/>
            <p>
              To meet these challenges, we at Vdtech World, develop customized <a href="travel-technology-software.html" target="_blank" style="text-decoration:underline;">travel software solutions</a> using our expertise in the latest technology, social networking, location, mobile and analytics, which enables the company travel & hospitality with several benefits, such as improving the guest experience, improve operations , lowering the cost of <a href="travel-distribution-system.html" target="_blank" style="text-decoration:underline;">travel distribution</a>, generate new revenue streams, improve customer loyalty and more. With our deep knowledge of the Travel & Hospitality industry and technology expertise, we have developed a comprehensive solution for our customers such as <a href="travel-booking-engine.html" target="_blank" style="text-decoration:underline;">travel booking software</a> which has increased direct sales, channel management is simplified, augmented the flow of tourist arrivals registered and revenue, detained customers by superior quality service and better customer service with significant cost savings. </p><p>In addition, the solution that was developed to have both forward and backward integration will streamline the business. Our software is suitable for Travel Agencies, <a href="car-rental-system.html" target="_blank" style="text-decoration:underline;">Car Rental Companies</a>, Tour Operators, coach companies and local DMC’s offering them a booking platform as well as management and the contribution of solution flights, accommodation, transfers, sightseeing, and excursions. Our software solution enables the use of XML data feeds integrated into and beyond.
            </p>

            <p>
              Vdtech World acknowledges that all <a href="travel-business.html" target="_blank" style="text-decoration:underline;">travel businesses</a> have different <a href="about.html" target="_blank" style="text-decoration:underline;">travel technology solutions</a> needs. Therefore, we have developed a strong travel portal software tailored to your needs. Whatever your technical and operational needs, we will provide the best travel portal software at a competitive price.</p><p> Vdtech World provides customized and easy to use end-to-end for business travel. We can create bespoke features to meet your individual needs, including regular updates and developments. The price depends on your business goals, company size and technical features you need. Are you looking for intuitive <a href="travel-software.html" target="_blank" style="text-decoration:underline;">tour software</a> or a <a href="travel-agency-booking-software.html" target="_blank" style="text-decoration:underline;">travel agent software</a> with some smart features, Vdtech World works with clients to provide the best travel solutions for the travel industry. </p><p>We are always happy to discuss your business needs and the solutions will work best for you, helping you to achieve a strong ROI and meet KPI your travel company. Please call ahead to discuss the price and arrange a demo.
            </p>

            <div class="margin-tb">
              <br/><h4>Vdtech World INCORPORATING THE LATEST TECHNOLOGY IN TRAVEL SOFTWARE DEVELOPMENT </h4><br/>

              <p>
                For new companies as well as service providers established travel, we have a <a href="product.html" target="_blank" style="text-decoration:underline;">travel portal solution</a> Everything to meet various needs. Our <a href="https://pt.slideshare.net/JavierGilliam/b2b-travel-portalsVdtech World" target="_blank" style="text-decoration:underline;">travel portal software</a> meets the needs of various software applications also holiday travel. </p><p>Vdtech World presents to develop all kinds of solution website development. We create strong working relationships time adding value to the solutions we offer. Our team has worked with market leaders in both <a href="travel-website.html" target="_blank" style="text-decoration:underline;">B2C and B2B websites</a> and have capacities travel portal offering world-class software solution. </p><p>Our team has worked with travel technologies for many years around the world and has a deep understanding of the needs of the travel industry. We not only offer ready-made products but also offers solutions customized travel solution according to the needs of the client that is integrated with various suppliers and also offers management systems inventory hotels, attractions, activities, transportation services, travel insurance and more. We provide solutions for travel portal and software solutions from travel websites, <a href="travel-portals.html" target="_blank" style="text-decoration:underline;">online travel portals</a>, booking engines, hotel websites, <a href="b2c-white-label-travel-portal.html" target="_blank" style="text-decoration:underline;">white-label software solutions</a>, travel mobile apps, <a href="travel-crm-software.html" target="_blank" style="text-decoration:underline;">digital marketing solutions</a>, XML / API integrations, transport services, <a href="inventory-management-system.html" target="_blank" style="text-decoration:underline;">inventory management systems</a> & travel CRM software. </p><p>Our solutions are best suited for all sizes of businesses small travel agencies and medium to large travel agents, hoteliers, B2B travel agents, B2C travel agents, DMC, consolidators and online travel agents. We understand each client's vision for their business, before designing and developing the solution to achieve this vision.
              </p>
              <p>
                Vdtech World is a <a href="index.html" target="_blank" style="text-decoration:underline;">travel software development company</a> offering a wide range of travel solutions based on the web in all sectors of the travel industry. </p><p>As advanced software, secure, scalable travel software designed for B2B and B2C travel companies of all sizes, Vdtech World has been developed with several years of vast experience in the travel industry and technology. Built from scratch in speed and security, our feature-rich product will help you manage your business online travel smoothly. Vdtech World advanced automation ensures that all processes are managed effectively and efficiently allowing you to concentrate on the important aspects of your travel business. </p><p>Our deep knowledge of the travel industry, together with highly skilled and dedicated professionals and pure passion for travel technology allows us to provide quality service and support. Vdtech World customers can benefit from all over the world, by combining the two types of rates, payment methods and types of providers within a single solution. </p><p>This approach addresses the needs of online travel agencies, corporate management companies, and tour operators alike. With a single access point through numerous interfaces (B2B, B2C), our clients can be sure they are always offering the best rates available.
              </p>
              <br/>
              <h4>Why Work with Vdtech World - Online Travel Technology Company?
</h4>
<br/>
              <p>
                Vdtech World is a leading travel <a href="travel-website-development.html" target="_blank" style="text-decoration:underline;">Web Development company</a> offers web site development solutions for the travel industry since its inception. We provide travel website development that empowers companies to provide online travel booking sites which fully exceeds customer expectations. </p><p>Our Award-winning online booking engine offers a complete solution for online travel agencies, hotels, vacation packages and more. With a large number of people booking and shopping on the internet, it is very important to have travel website development software with a wide range of travel products. With Vdtech World, you can enjoy fast and easy implementation online. </p><p>No other travel technology solutions provider offers such a variety of bookable solutions for Travel Agencies with the most affordable package in the industry. With the latest developing technology, we have developed our <a href="flight-booking-engine.html" target="_blank" style="text-decoration:underline;">Flight Booking System</a> that takes advantage and our expertise in the travel industry makes us stay ahead of our competitors. Vdtech World car rental system is suitable for all kinds of customers, from smaller travel agencies for large-scale travel companies. </p><p>Our professional team provides high-quality service that is perfectly adapted and designed for online booking and information. We develop innovative integrated <a href="best-travel-API.html" target="_blank" style="text-decoration:underline;">Travel API</a> to create a complete tourist guide as well as customized applications based on need. We understand in providing the best services, and effective marketing strategies. We provide the best advice and valuable tips for the perfect Website in mounting your business to success.
              </p>
            </div>

            <div class="margin-tb">
              <h4>INTELLIGENT TECHNOLOGY TO DRIVE YOUR BUSINESS STRATEGY</h4>
              <p>
                Vdtech World knows that anticipating your customers’ needs drives your business strategy and we strive to help you create productive and rewarding relationships as your business strategy evolves. </p><p>The team at Vdtech World has a strong knowledge base built by interacting with our customers for over a decade. Working with the world's top TMCs has enriched our experience and combined with our quality process we ensure the delivery of value-added products and services to our customers.
              </p>

              <ul>
                <li>
                  <b>Benefit from fast solutions and support : </b>
                  We work in an agile and responsive manner to ensure that our customers are always supported at all times. We effectively integrate many different major Self Booking Tools, GDSs, and non-GDS channels, as well as back-office systems ensuring that the myriad of different processes works harmoniously. Our troubleshooting team takes pride in their ticket turnaround time and it is the one feature of working with Vdtech World that ensures our long-term, productive relationships with our customers. We endeavor to keep our clients satisfied, always.
                </li>
                <li>
                  <b>Secure better quality and reliability : </b>
                  We have a tried and tested system that is stable and secure to the most rigorous global standards. Our systems are frequently exhaustively reviewed internally and by our customers to ensure that it is robust, reliable and secure. The technology is cutting edge, and our cloud-based SAAS (software as a service) solution means you always have the latest version.
                </li>
                <li>
                  <b>Gain value for the money : </b>
                  Transparency and personalized service mean that you are always in control of focus and project expenses. The benefit of our developments leading to more efficient and intelligent processes in your business. We focus on areas for continuous process improvement requires us to lower default rates and reworks on projects, resulting in huge savings to our customers.
                </li>
                <li>
                  <b>Achieve continuous process improvement : </b>
                  Our systems and processes are based on high-quality practices in the industry, which help our clients to adapt faster to the rapidly changing business requirements worldwide. We are leading the way in innovative responsive and intelligent hotel booking software worldwide. Continuous improvement initiative processes help our customers plan for better use of resources resulting in reduced operating costs.
                </li>
              </ul>
            </div>

            <div class="margin-tb">
              <h4>Vdtech World – THE MOST TRUSTED TRAVEL TECHNOLOGY COMPANY </h4>
              <p>
                Vdtech World is the trusted technology provider of travel technology products and services for travel businesses of all sizes. Vdtech World is a one-stop solution provider for all the technology needs of travel agents, consolidators, corporate travel consultants, hoteliers, and tour operators. Our customers benefit greatly from expanding their business by utilizing our technological solutions and services specific to their growing needs. </p><p>Our solutions are based on SaaS (Software as a Service) which saves huge costs in hardware/software costs and is tailored to the specific needs of various travel companies that deal in flight bookings, hotel reservations, car rentals, corporate booking, etc. </p><p>Our market-leading platforms and services combine industry expertise with a strong foundation of proven technology together for a variety of business models. With several year track record Vdtech World delivers and manages business-critical applications and infrastructures. Vdtech World 's extensive industry experience and pragmatic delivery models enable customers to meet business goals, timescales and service levels. </p><p>So, if you are thinking of either starting a travel business or if you already have an established business and are looking for technology partners to meet the growing needs of your business. Look no further. Vdtech World is the answer.
              </p>
              <ul>
                <li>
                  <b>45+ Travel Clients Globally Trust Vdtech World : </b>
                  With clients in more than 22 countries around the world, we provide premium corporate software solutions travel and online travel booking engines to more than 45 global travel management company. </p><p>We have earned a valuable reputation in the travel technology domain by relentlessly pursuing perfection and client satisfaction. Our rapid and steady growth, as well as that of our clients, is a testament to the relationship we share with our clients and any organization we partner with.
                </li>
                <li>
                  <b>Unprecedented Experience in the Travel Technology Space : </b>
                  Being in the travel business for over 12 years, we bring value to the table as the lastest travel technology innovations as well as user interface design and UX solutions for online travel portals for various brands in the travel industry.
                </li>
                <li>
                  <b>Always Innovating : </b>
                  At Vdtech World, we believe in innovation both externally and internally, as a result of which we always ensure the travel technology solutions we license are advanced and provide the highest competitive advantage and value to our customers.
                </li>
                <li>
                  <b>Exceptional After-Sales Service : </b>
                  We believe that after-sales support and training is key to the effective use of online travel booking software. Training programs and support systems to make sure that travel professionals use our online travel software has the tools and training they need to bring your online travel business for optimal efficiency.
                </li>

              </ul>
            </div>

  <div class="margin-tb">
    <h4>STREAMLINE THE TRAVEL PROCESSES WITH Vdtech World</h4>
    <p>
      If you're looking for online travel portal development for your ingenious business idea, we are here to help. We streamline the Travel Business Process for the growing business needs of our clients in the travel industry. The following is our Embraced Domains:
    </p>
    <ul>
      <li>
        <b>Flight Booking Engine : </b> Vdtech World develops a booking engine for flights, with integrated GDS's such as Amadeus, Worldspan, Sabre, Galileo, and consolidators such as Riya, Akbar, and TBO. Vdtech World provides booking engine for travel business players where our aim is not only about to sell more and more tickets, but also to increase the brand value of a business to maximize the profit and customer satisfaction from new and retained customers.</p><p> Our flight booking engine with attractive designs provide all the services to our clients. Direct flight booking engine connects you with GDS through API to take complete online inventory information of all the flights and fares airline networks. It also provides the integration of secure payment gateway.
      </li>
      <li>
        <b>Hotel Booking Engine : </b> Vdtech World develops booking engine for hotels, travel agencies, tour operators, travel corporate and travel companies from where they do direct bookings through their own travel portal 24*7*365. </p><p>The hotel booking engine is connected to almost all major hotel suppliers providers convert customer demand on your travel booking portal and generate higher revenue in bookings. It helps travel agencies to save their time in minimizing their time for the phone calls to hotel management and the confirmation of their bookings. </p><p>Our booking engine offers the most dynamic modules from where travel agencies can easily manage all hotel transactions. Our hotel booking engine is integrated with advanced XML and APIs. The software helps customers search for the premium and budget hotel's lowest tariffs available across global destinations. Once selection completes, the system takes a customer through a payment gateway for payment processing based on the accommodation chosen. Single interface for all hotel related inventory bookings.
      </li>
      <li>
        <b>Car Booking Engine : </b> Vdtech World provides the most advanced car booking engine solutions for travel agencies, travel agents, car rental agencies, etc. When Vdtech World develops the design and architecture of our online travel portal there is no feature was left out which our business analytics has mentioned the same is about car booking engine.</p><p> Vdtech World goal is to offer our customers a complete car booking software engine that impaneled with different car rental suppliers from where car booking engine fetch real-time inventory with best fares to end customers and best commission to clients. Vdtech World car booking engine is designed for all types of clients from smaller travel agencies to large scale travel companies. The admin panel of the car booking engine provides complete control of the commissions, markup, discount for clients and their channel partner which our sub-agents enable you to fetch the details of your customers and create a loyal clientage for car reservations.
      </li>
      <li>
        <b>Bus Booking Engine : </b> Vdtech World offers XML services based bus booking engine. Now with Vdtech World you can also make bus booking in easy steps. Simply select the "from" to "destination" and there you go. We are contracted with all major bus transporters which allow our guests to book bus tickets from mostly globally. All the destinations are mentioned in the booking engine.</p><p> Users can search routes, compare rates and confirm the reservation in real-time. Bus booking engine software can be easily constructed with a website as a white-label booking engine. The system is also able to access the inventory of other bus operators along with its own inventory and shows the aggregated results. Customers can book bus inventory across the globe as per his/her preference. Vdtech World provides, bus booking software with the best fares and commissions. This bus booking engine is easily integrated with our online travel portal products to allow our clients to enjoy the cheap convenience of bus tickets. </p><p>Vdtech World is a leading travel technology company which has vast experience in developing online travel booking engine for the domestic and global clients across all continents. Bus reservation software is designed to manage all types of bookings and includes more than 65000+ routes. The booking engine module is easy to use and highly customizable. If you booked your own travel agency domain then also you can add our bus booking engine to your own travel website. We provide complete booking engine solutions for tour operators, travel agents, travel companies, travel agencies, etc. Bus booking software allows you to define the mark-up, commissions, discount, and cashback option from their online travel portal admin panel.
      </li>
      <li>
        <b>Travel Agent Portal : </b> Vdtech World facilitates B2B or B2C Travel Portal Development for your Travel Agency comprising of advanced Hotel XML, Airline GDS, Taxi or Bus Booking API, and other APIs.The portal facilitates customers to make secure payments by integrating payment gateways. It is always the goal of travel agencies to increase their profits to improve customer service.</p><p> Our travel agent portal greatly helps travel agencies to do so. It is a cost-efficient, fast and accurate online booking engine. The benefit of this facility is to get instant purchase of services, auto-general email confirmation, and availability check. CRM, accounting and back-office tasks booking work a better way with this software through a central reservation system. Another major benefit that travel agencies get with the use of a travel agent portal is to manage contracts well. </p><p>They can even get good connectivity with the systems of different suppliers. It is very easy to get a business information system through the Travel Agent Portal. Our Travel Agency Software can improve the client’s travel processes & reduce their operational costs. Sophisticated Travel Agency software for Tour Operator and Travel Agencies to automate their sales, marketing, operations, and finances.
      </li>
      <li>
        <b>API/GDS/XML Integration : </b> Vdtech World offers a wide range of travel and hospitality/air ticketing technology solutions to global clients. Travel portal development holds various online reservation systems & online booking applications such as hotel reservation systems, airline reservation systems, & and other travel booking engines. </p><p>We have developed many types of travel portal modules like b2b travel portal development, b2b2b travel agency module, b2c, b2b2c travel portal development. B2b & b2b2b module is specially designed to the travel agents to do the business with travel portals, whereas in the b2c module the end-users directly book air tickets, hotels, cars, and buses online travel portal and take a print, manage to book, etc. </p><p>Vdtech World fully specialized in travel portal development, offering travel software, travel agency software, tourism portal development with the integration of GDS, XML, API for hotel booking engines, flight booking portals, and car booking engine. Our GDS integrated services helping 100+ travel agencies to book hassle-free thousands of airlines, hotel rooms and holidays online every day.
      </li>
      <li>
        <b>Holiday Packages : </b> Integrate efficient XML to access a wide array of online hotel inventory and secure payment gateways. Build hotel packages portals that support b2c and b2b functions. The holiday booking engine developed by Vdtech World is a fully customized tool and allows travelers to make quicker, easier and more practice reservations directly from the website. </p><p>Once a reservation is made, our booking management tool allows easy additions, modifications, and cancellations, along with notes and special standards to enhance your customer service.
      </li>
    </ul>
  </div>

  <div class="margin-tb">
    <h4>TAKE YOUR TRAVEL BUSINESS TO THE NEXT LEVEL WITH OUR TOP-NOTCH TRAVEL AND TOURISM INDUSTRY SOLUTIONS </h4>
    <p>
      Vdtech World solutions are deeply into developing smart software for the agencies, travel companies, and tour operators to assist them in centralizing their business, increase client engagement and perk up the marketing strategies. We understand the fact that any business that is run by the profit motive. Getting the trust of customers is the key to a very large surplus. </p><p>Vdtech World allows your business known among a larger audience. While you are a startup or an established travel company; you just need to get your travel business online for better business growth. Our online travel engine is a modern and scalable online booking and reservation system that has driven high-performance growth to our travel customers including travel consolidators, wholesalers, destination management companies (DMC), b2b and b2c online travel companies, and online travel agencies (OTAs). </p><p>Available as a licensed customisable and turnkey product, Vdtech World is a complete online travel software solution complete with a travel booking website, secure mid-office for operations and revenue management, and back-office accounting system that integrates a variety of travel services - flights, hotels, transfers, tours, car rental, packages, etc in a single console for b2b and b2c customers.</p><p> We deliver innovative travel technology solutions by providing you world-class b2b / b2c / corporate travel booking software with the admin panel to complete your business goals. The best part is that it’s affordable, profitable and easy to use.
    </p>
  </div>




          </div>
        </div>
      </div>
    </div>

  </section>
<?php include('footer.php');?>