<?php
ob_start();
require __DIR__ . '/includes/header.php';
$pg = ob_get_contents();
$pageTitle = 'Blogs | My Website';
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




<section class="ux-blog-sec">
  <div class="ux-blog-wrap">

    <!-- Blog Card 1 -->
    <div class="ux-blog-card">
      <div class="ux-blog-img">
        <img src="https://picsum.photos/600/400?blog1" alt="">
      </div>
      <div class="ux-blog-content">
        <span class="ux-blog-date">Jan 12, 2026</span>
        <h3>Modern Web Design Trends</h3>
        <p>
          Explore the latest UI/UX and web design trends that are shaping modern websites.
        </p>
        <a href="#">Read More →</a>
      </div>
    </div>

    <!-- Blog Card 2 -->
    <div class="ux-blog-card">
      <div class="ux-blog-img">
        <img src="https://picsum.photos/600/400?blog2" alt="">
      </div>
      <div class="ux-blog-content">
        <span class="ux-blog-date">Feb 05, 2026</span>
        <h3>Why UX Matters</h3>
        <p>
          Learn why user experience plays a key role in conversions and brand trust.
        </p>
        <a href="#">Read More →</a>
      </div>
    </div>

    <!-- Blog Card 3 -->
    <div class="ux-blog-card">
      <div class="ux-blog-img">
        <img src="https://picsum.photos/600/400?blog3" alt="">
      </div>
      <div class="ux-blog-content">
        <span class="ux-blog-date">Mar 20, 2026</span>
        <h3>Boost Your Website Speed</h3>
        <p>
          Simple and effective tips to improve website performance and loading speed.
        </p>
        <a href="#">Read More →</a>
      </div>
    </div>

  </div>
</section>


<?php
require __DIR__ . '/includes/footer.php';
ob_end_flush();
?>