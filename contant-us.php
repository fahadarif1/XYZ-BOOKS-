<?php
ob_start();
require __DIR__ . '/includes/header.php';
$pg = ob_get_contents();
$pageTitle = 'contant-us | website';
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


<main class="sub-mg">


    <div class="main-box main-bg ontop">







        <!-- ==================== Start section image ==================== -->

        <div class="back-image states bg-img parallaxie" data-background="assets/imgs/background-13.webp"
            data-overlay-dark="3">
            <div class="container box position-re">

            </div>
        </div>

        <!-- ==================== End section image ==================== -->









    </div>



<section class="our-banner">
     
    <div class="container">
        <div class="row">
            <div class="col-md-8" data-aos="fade-right" data-aos-duration="1200">
                <h1 class="text-white"  style="font-size: 32px;">Contant Us </h1>
                    <h1 class="text-white" >Connect to the Power of Possibility <br> Global Wireless LLC</h1>
                <h2 class="text-white" >
                Let’s Ignite Your Brand Get Started Today!
                </h2>
                <br>
                <br>
                   <p class="text-white" >
                    Global Wireless LLC connects businesses with advanced communication solutions <br>
                     and seamless wireless services. Contact our team to discover innovative <br>
                      technologies that enhance connectivity, improve efficiency, and power your growth
                   </p>                      
                <div class="btn-block">
                      <a href="contact-us.php" class="cta-btn"><span1>Contact-us</span1></a>

                

                </div> 
            </div>
           
 <?php include "./includes/banner-foam.php"; ?>

        </div>
    </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
ob_end_flush();
?>



