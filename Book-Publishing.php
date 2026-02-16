<?php
ob_start();
require __DIR__ . '/includes/header.php';
$pg = ob_get_contents();
$pageTitle = 'Book Publishing | My Website';
$description = 'Book publishing company, Book writing services, sell your Books & eBooks easily and become the next Bestseller. We will publish your story into your LEGACY 24/7';
$author = 'Stone Bridge Publication';
$keywords = "book writing company, writing services, writing services, Top Book Publisher, book writing Services, Story publishing, Book Publishing Company, book writing Services,Story publishing";
$canonical = "https://StoneBridgePublication.com/";
$pg = str_replace('content=""', '', $pg);
$pg = str_replace('name="description"', 'name="description" content="'.$description.'"', $pg);
$pg = str_replace('name="author"', 'name="author" content="'.$author.'"', $pg);
$pg = str_replace('name="keywords"', 'name="keywords" content="'.$keywords.'"', $pg);
$pg = str_replace('rel="canonical"', 'rel="canonical" href="'.$canonical.'"', $pg);
ob_end_clean();
echo str_replace('%TITLE%', $pageTitle, $pg);
?>


<section class="pricing-section">
  <div class="container text-center">

    <h1 class="pricing-title">
      Choose the Plan<br>That's Right for You
    </h1>

    <p class="pricing-subtitle">
      Giving you access to essential features and over 1,000 creative tools.
      Upgrade to the Pro plan to unlock powerful AI capabilities, cloud syncing,
      and a whole new level of creative freedom.
    </p>
    <br>
    <br>

    <!-- Toggle -->

     

    



  

  


<div class="container">
  <div class="row ">
      <div class="col-md-4  ">
        <h1>
          Designed for Designers.<br>
          Powered by AI.
        </h1>
        <p >
          Unlock the full potential of your creativity with our AI-powered design assistant.
          Explore new dimensions of design.
        </p>
      </div>

   

     <div class="col-md-8  ">
       <div id="carouselExampleRide" class="carousel slide" data-bs-ride="true">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/download.jpg"  alt="...">
         <img src="images/download (1).jpg"  alt="...">
            <img src="images/images (3).jpg"  alt="...">
    </div>
    <div class="carousel-item">
     <img src="images/images (4).jpg"  alt="...">
         <img src="images/images (5).jpg"  alt="...">
            <img src="images/images (8).jpg"  alt="...">
    </div>
   
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="prev">
    <span1 class="carousel-control-prev-icon" aria-hidden="true"></span1>
    <span1 class="visually-hidden">Previous</span1>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="next">
    <span1 class="carousel-control-next-icon" aria-hidden="true"></span1>
    <span1 class="visually-hidden">Next</span1>
  </button>
</div>
       </div>  
  </div>
</div> 


</section>




<section class="services">
  <div class="service-box">
    <i class="fas fa-bullhorn"></i>
    <h3>Marketing</h3>
    <p>Grow your business with powerful digital marketing strategies.</p>
  </div>

  <div class="service-box">
    <i class="fas fa-paint-brush"></i>
    <h3>Design</h3>
    <p>Creative and modern designs that attract your audience.</p>
  </div>

  <div class="service-box">
    <i class="fas fa-laptop-code"></i>
    <h3>Website</h3>
    <p>Responsive and fast websites built for performance.</p>
  </div>

  <div class="service-box">
    <i class="fas fa-pen-nib"></i>
    <h3>Content Writing</h3>
    <p>SEO-friendly content that converts visitors into customers.</p>
  </div>
</section>

<section class="hero hero-reverse">

  <!-- IMAGE SIDE -->
  <div class="hero-image">
    <div class="circle"></div>
    <img class="circle-img" src="images/images (9).jpg" alt="Content Writing">
  </div>

  <!-- TEXT SIDE -->
  <div class="hero-content">
    <h1 class="text-black">
      From First Draft to Bestseller:<br>
      We’ve Got You Covered!
    </h1>

    <p class="text-black">
      Vanguard Literary House: Where Award-Winning Marketing
      Meets Publishing Excellence.
    </p>

    <div class="hero-buttons">
      <a href="#" class="cta-btn">Get A Quote</a>
      <a href="#" class="cta-btn">Live Support</a>
    </div>
  </div>

</section>









<section class="bodyss">
  <div class="container">
  <div class="row ">
      <div class="col-md-8">

 <marquee  behavior="" direction="">
  <span1 style="--i:1;"><img src="images/images (2).jpg"></span1>
  <span1 style="--i:2;"><img src="images/images (9).jpg"></span1>
  <span1 style="--i:3;"><img src="images/images (10).jpg"></span1>
  <span1 style="--i:4;"><img src="images/images.jpg"></span1>
  <span1 style="--i:5;"><img src="images/images (13).jpg"></span1>
</div>
</marquee>

 <marquee  behavior="" direction="right">
  <span1 style="--i:1;"><img src="images/images (2).jpg"></span1>
  <span1 style="--i:2;"><img src="images/images (9).jpg"></span1>
  <span1 style="--i:3;"><img src="images/images (10).jpg"></span1>
  <span1 style="--i:4;"><img src="images/images.jpg"></span1>
  <span1 style="--i:5;"><img src="images/images (13).jpg"></span1>
</div>
</marquee>

<marquee  behavior="" direction="">
  <span1 style="--i:1;"><img src="images/images (2).jpg"></span1>
  <span1 style="--i:2;"><img src="images/images (9).jpg"></span1>
  <span1 style="--i:3;"><img src="images/images (10).jpg"></span1>
  <span1 style="--i:4;"><img src="images/images.jpg"></span1>
  <span1 style="--i:5;"><img src="images/images (13).jpg"></span1>
</div>
</marquee>

</div>

 <div class="col-md-4">

    <div class="banner-content">
    <h1>We Build Powerful Digital Experiences</h1>
    <p>
      We create modern websites, creative designs, marketing strategies,
      and high-quality content to grow your business online.
    </p>
    <a href="#" class="btn btn-outline-dark text-white">Get Started</a>
  </div>

 </div>
  
</section>

<section class="split-banner">
  
  <!-- Image Side -->
     <div class="banner-content">
    <h1>We Build Powerful Digital Experiences</h1>
    <p>
      We create modern websites, creative designs, marketing strategies,
      and high-quality content to grow your business online.
    </p>
    <a href="#" class="btn btn-outline-dark text-white">Get Started</a>
  </div>
 

  <!-- Text Side -->
 <div class="banner-image"></div>
</section>






<?php
require __DIR__ . '/includes/footer.php';
ob_end_flush();
?>