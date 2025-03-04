

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/fontawesome.min.css" integrity="sha512-v8QQ0YQ3H4K6Ic3PJkym91KoeNT5S3PnDKvqnwqFD1oiqIl653crGZplPdU5KKtHjO0QKcQ2aUlQZYjHczkmGw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  
  <?php include('links.php');?>
  
<?php include('bottom-header.php');?>

<!-- carousel section  -->
<section id="contact">
    <div class="contact-banner" style="background-image:url('assets/images/contact/contact.jpg');">
      <div class="container">
        <div class="main-heading wow fadeInDown" data-wow-duration="1s">
          <h2 class="text-center text-white">Contact US</h2>
          <p>
            <?= $website_name  ?> delivers digital transformation and technology services from ideation to execution, enabling our clients to outperform the competition
          </p>
        </div>
      </div>
    </div>
	 <!-- craousel section end/ -->

   

<div class="container contact-section">
    <div class="row">
        <div class="col-md-6 info-section">
            <h4><strong style="color: navy;">OUR</strong> INFORMATION</h4>
            <p>We provide knowledge with the personal touch of the students. We're here for you forever.</p> 
			<!-- <br> -->
            <p> <i class="fa-solid fa-location-dot"> </i><strong >ADDRESS</strong><br><?= $website_address?></p> 
			<!-- <br> -->
            <p> <i class="fa-solid fa-envelope"></i> <strong>EMAIL</strong><br> <?= $contact_email?></p> 
			<!-- <br> -->
            <p> <i class="fa-solid fa-phone"></i> <strong>PHONE</strong><br><?=  $contact_phone ?><br><?= $contact_phone ?></p>
        </div>

        <div class="col-md-6">
            <h4><strong style="color: navy;">ASK</strong> YOUR QUERY</h4>
            <form>
                <input type="text" class="form-control" placeholder="NAME" required>
                <input type="email" class="form-control" placeholder="EMAIL" required>
                <input type="text" class="form-control" placeholder="CONTACT" required>
                <textarea class="form-control" rows="4" placeholder="MESSAGE" required></textarea>
                <button type="submit" class="btn btn-primary w-100 form-control">Submit</button>
            </form>
        </div>
    </div>
</div>

<!-- <button class="enquiry-btn">ENQUIRY NOW</button> -->




	<!-- form section end -->
 



    <div class="paralax-section" style="background-image:url('assets/images/contact/world_map.png');">
      <div class="container">
        <div class="row">
          <div class="col-lg-3 col-md-3 col-sm-6">
            <div class="company-address">
              <h4><?= $website_address?></h4>
              			  <div class="address-content">
                <i class="fa fa-phone"></i>
                <?=  $contact_phone ?>
                <div class="clearfix"></div>
              </div>
              <p class="email">
                <span>Email: </span><a href="mailto:support@<?= $website_name  ?>.com?" target="_top"><?=  $contact_email ?>
              </p>
            </div>
          </div>
          <div class="col-lg-3 col-md-3 col-sm-6">
            <div class="company-address">
              <h4><?= $website_address?></h4>
              <div class="address-content">
                <i class="fa fa-map-marker"></i> <?= $website_address?>
                <div class="clearfix"></div>
              </div>
              <div class="address-content">
                <i class="fa fa-phone"></i> <?= $contact_phone?>
                <div class="clearfix"></div>
              </div>
              <p class="email">
                <span>Email: </span><a href="mailto:support@<?= $website_name  ?>.com" target="_top"><?= $contact_email?></a>
              </p>
            </div>
          </div>
		  <!--  -->
		  <div class="col-lg-3 col-md-3 col-sm-6">
            <div class="company-address">
              <h4><?= $website_address?></h4>
             
              <p class="email">
                <span>Email: </span><a href="mailto:support@<?= $website_name  ?>.com" target="_top"><?= $contact_email?></a>
              </p>
            </div>
          </div>

		  <!--  -->

		  <div class="col-lg-3 col-md-3 col-sm-6">
            <div class="company-address">
              <h4><?= $website_address?> </h4>
             
              <p class="email">
                <span>Email: </span><a href="mailto:support@<?= $website_name  ?>.com" target="_top"><?= $contact_phone?></a>
              </p>
            </div>
          </div>

        </div>
      </div>
    </div>

	</section>
    
 <?php include('footer.php');?>
	




