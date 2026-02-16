<?php
ob_start();
require __DIR__ . '/includes/header.php';
$pg = ob_get_contents();
$pageTitle = 'Home | XYZ BOOKS';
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






<section class="bas">
<div class="container">
  <div class="row ">
      <div class="col-md-6  ">
        <h1 class="toppp text-white" >
        <span> Designed</span>
        <span> for</span>
        <span>  Designers.</span>
         <br>
          Powered by <span>AI.</span>
        </h1>
        <p class="subtitle text-white fs-5">
          Unlock the full potential of your creativity with our AI-powered design assistant.
          Explore new dimensions of design.
        </p>

        <button type="button" class="btn btn-outline-dark">Primary</button>
        <button type="button" class="btn btn-outline-dark">Primary</button>
      </div>

      <div class="col-md-6 ">
        
      </div>
    </div>
</div>


</section>


<section class="rrr">
<div class="container">
  <div class="row ">
      <div class="col-md-8 PTX ">

    <marquee  class="fs-2 tss " behavior="" direction="">
        <img src="images/brand-logo-1.png" alt="">
        <img src="images/brand-logo-2.png" alt="">
        <img src="images/brand-logo-3.png" alt="">
        <img src="images/brand-logo-4.png" alt="">
        <img src="images/brand-logo-5.png" alt="">
        <img src="images/brand-logo-6.png" alt="">
        <img src="images/brand-logo-7.png" alt="">
        </marquee>
       </div>

     
       
        
  </div>
</div> 
    


</section>








<section class="ai-section">
  <div class="container">

    <!-- TOP STATS -->
   

    <!-- MAIN CONTENT -->
    <div class="row align-items-center mt-5">

    <div class="col-md-6 text-center">

     <div class="ai-shape"></div>
       
      </div>
      <div class="col-md-6">
        <h1 class="main-title">
          Designed for Designers.<br>
          Powered by <span>AI.</span>
        </h1>
        <p class="subtitle">
          Unlock the full potential of your creativity with our AI-powered design assistant.
          Explore new dimensions of design.
        </p>
      </div>

      
    </div>
    <br>
    <br>
    <br>

<!-- <section class="ook"> -->
     <div class="row align-items-center mt-5">

   
      <div class="col-md-6">
        <h1 class="main-title">
          Designed for Designers.<br>
          Powered by <span>AI.</span>
        </h1>
        <p class="subtitle">
          Unlock the full potential of your creativity with our AI-powered design assistant.
          Explore new dimensions of design.
        </p>
      </div>

       <div class="col-md-6 text-center">
           <img src="images/images (2).jpg" alt="">
      </div>

      <br>
      <br>
      <br>

       <div class="col-md-6 text-center">
         <img src="images/images (2).jpg" alt="">
      </div>
      <div class="col-md-6">
        <h1 class="main-title">
          Designed for Designers.<br>
          Powered by <span>AI.</span>
        </h1>
        <p class="subtitle">
          Unlock the full potential of your creativity with our AI-powered design assistant.
          Explore new dimensions of design.
        </p>
      </div>

      
    </div>
<!-- </section> -->

    <!-- FEATURE CARDS -->
   <div class="container">
  <div class="row mt-5 g-4">

    

   

  </div>
</div>


</div>


  </div>
</section>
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

<section class="faq-section">
  <div class="container">
    <h2 class="faq-title text-center">Frequently Asked Questions</h2>


    <p class="text-center">
      Giving you access to essential features and over 1,000 creative tools. <br>
      Upgrade to the Pro plan to unlock powerful AI capabilities, cloud syncing, br
      and a whole new level of creative freedom.
    </p>
    <br>
    <br>
    
    <div class="accordion accordion-flush" id="accordionFlushExample">
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button text-white bg-dark " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
        Accordion Item #1
      </button>
    </h2>
    <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body text-white bg-dark">Placeholder content for this accordion, which is intended to demonstrate the class. This is the first item’s accordion body.</div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed  text-white bg-dark " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
        Accordion Item #2
      </button>
    </h2>
    <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body text-white bg-dark">Placeholder content for this accordion, which is intended to demonstrate the  class. This is the second item’s accordion body. Let’s imagine this being filled with some actual content.</div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed text-white bg-dark " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
        Accordion Item #3
      </button>
    </h2>
    <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body text-white bg-dark">Placeholder content for this accordion, which is intended to demonstrate the  class. This is the third item’s accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at first glance, a bit more representative of how this would look in a real-world application.</div>
    </div>
  </div>
   <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed text-white bg-dark " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
        Accordion Item #4
      </button>
    </h2>
    <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body text-white bg-dark">Placeholder content for this accordion, which is intended to demonstrate the  class. This is the third item’s accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at first glance, a bit more representative of how this would look in a real-world application.</div>
    </div>
  </div>
   <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed text-white bg-dark " type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
        Accordion Item #5
      </button>
    </h2>
    <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body text-white bg-dark">Placeholder content for this accordion, which is intended to demonstrate the  class. This is the third item’s accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at first glance, a bit more representative of how this would look in a real-world application.</div>
    </div>
  </div>
</div>
    
  </div>
</section>

<section class="bs-section">
    <h1 class="bs-title">Discover Your Next Favorite Book</h1>
    <p class="bs-subtitle">Explore bestsellers, timeless classics, and hidden gems curated for passionate readers.</p>

    <div class="bs-card-container">
        <div class="bs-card">
            <h3>📖 Curated Collections</h3>
            <p>Handpicked fiction, non-fiction, academic, and self-growth books.</p>
        </div>
        <div class="bs-card">
            <h3>🚚 Fast Delivery</h3>
            <p>Quick shipping with secure packaging across the country.</p>
        </div>
        <div class="bs-card">
            <h3>💳 Secure Checkout</h3>
            <p>Safe payments with multiple options for your convenience.</p>
        </div>
        <div class="bs-card">
            <h3>⭐ Reader Reviews</h3>
            <p>Real ratings and reviews from book lovers.</p>
        </div>
    </div>

    <div class="bs-counter-section">
        <div class="bs-counter">
            <h2>10,000+</h2>
            <p>Books Available</p>
        </div>
        <div class="bs-counter">
            <h2>5,000+</h2>
            <p>Happy Readers</p>
        </div>
        <div class="bs-counter">
            <h2>4.9 ⭐</h2>
            <p>Average Rating</p>
        </div>
        <div class="bs-counter">
            <h2>Nationwide</h2>
            <p>Delivery</p>
        </div>
    </div>

    <div class="bs-cta">
        <a href="#" class="bs-btn bs-btn-primary">🛒 Shop Now</a>
        <a href="#" class="bs-btn bs-btn-outline">📚 Explore Categories</a>
    </div>

</section>

<section class="br-section">

    <div class="br-container">

        <!-- Left Content (4 Column) -->
        <div class="br-left">
            <h2>What Our Readers Say</h2>
            <p>
                Thousands of book lovers trust us for quality books,
                fast delivery, and excellent service. 
                Your reading journey deserves the best experience.
            </p>
        </div>

        <!-- Right Content (8 Column - Sliding Reviews) -->
        <div class="br-right">
            <div class="br-slider">

                <div class="br-slide">
                    <p>"Amazing collection and super fast delivery. Highly recommended!"</p>
                    <h4>— Sarah Khan</h4>
                </div>

                <div class="br-slide">
                    <p>"Packaging was perfect and the book quality exceeded expectations."</p>
                    <h4>— Ahmed Raza</h4>
                </div>

                <div class="br-slide">
                    <p>"Best online bookstore experience I’ve had so far."</p>
                    <h4>— Fatima Ali</h4>
                </div>

                  <div class="br-slide">
                    <p>"Best online bookstore experience I’ve had so far."</p>
                    <h4>— Fatima Ali</h4>
                </div>


            </div>
        </div>

    </div>

</section>





<!-- <section class="reviews">
  <h2>What Our Customers Say</h2>

  <div class="review-container">
    <div class="review-card">
      <p class="review-text">
        “Amazing service! Quality was top-notch and delivery was super fast.”
      </p>
      <div class="stars">★★★★★</div>
      <div class="user">
        <img src="https://i.pravatar.cc/100?img=12" alt="user">
        <div>
          <h4>Rahul Sharma</h4>
          <span1>Verified Buyer</span1>
        </div>
      </div>
    </div>

    <div class="review-card">
      <p class="review-text">
        “Clean design, smooth experience. Totally worth it!”
      </p>
      <div class="stars">★★★★★</div>
      <div class="user">
        <img src="https://i.pravatar.cc/100?img=32" alt="user">
        <div>
          <h4>Anjali Verma</h4>
          <span1>Happy Customer</span1>
        </div>
      </div>
    </div>

    <div class="review-card">
      <p class="review-text">
        “Support team was very helpful. Highly recommended.”
      </p>
      <div class="stars">★★★★☆</div>
      <div class="user">
        <img src="https://i.pravatar.cc/100?img=56" alt="user">
        <div>
          <h4>Aman Khan</h4>
          <span1>Client</span1>
        </div>
      </div>
    </div>
  </div>

</section> -->





<?php
require __DIR__ . '/includes/footer.php';
ob_end_flush();
?>
