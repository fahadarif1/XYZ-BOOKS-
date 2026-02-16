<?php
ob_start();
require __DIR__ . '/includes/header.php';
$pg = ob_get_contents();
$pageTitle = 'Web Desgining & Development | My Website';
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

<section class="loga">
 <div class="container">
    <div class="row">
       <div class="col-md-4">
        <h3 class="text-white">Services</h3>
        <br>
        <h1 class="text-white">Web Desgining & Development</h1>
        <br>
        <p class="text-white">Book publishing company, Book writing services, sell your Books & eBooks easily and become the next Bestseller. We will publish your story into your LEGACY 24/7</p>


       </div>

       <div class="col-md-8">

       <div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/abcd.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="images/download (3).jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="images/download (4).jpg" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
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
    <img class="iij" src="images/Web-designer-1.webp" alt="Content Writing">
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
      <a href="#" class="btn btn-outline-dark">Get A Quote</a>
      <a href="#" class="btn btn-outline-dark">Live Support</a>
    </div>
  </div>

</section>









<section class="bodyss">

<div class="slider">
  <span style="--i:1;"><img src="images/abcd.png"></span>
  <span style="--i:2;"><img src="images/download (3).jpg"></span>
  <span style="--i:3;"><img src="images/download (4).jpg"></span>
  <span style="--i:4;"><img src="images/download (1).jpg"></span>
  <span style="--i:5;"><img src="images/download.jpg"></span>
  <span style="--i:6;"><img src="images/images.jpg"></span>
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