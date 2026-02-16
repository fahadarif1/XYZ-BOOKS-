<div class="col-md-4" data-aos="fade-left" data-aos-duration="1200">
    <!-- <div class="form-layer">

        <div class="form-wraper">
            <div class="text">
                <div class="form-head">
                    <h4>
                        Take your journey to new heights
                    </h4>
                    <h5>
                        Get Started
                        <span>with</span>
                    </h5>
                    <h6>Global Wireless LLC</h6>
                </div>
                <form action="./sendmail.php" method="post" class="banner-form">
                    <input type="hidden" value="<?php echo $_SERVER['REQUEST_URI']; ?>" name="page_url">
                    <input type="text" class="required form-control" required name="Name" placeholder="Full Name *">
                    <input type="email" class="required form-control" required name="Email" placeholder="Email Address *">
                    <input type="tel" class="required  form-control ftpn" required name="Number" minlength="7" maxlength="14" placeholder="Phone No. *">
                    <textarea autocomplete="nope" name="Message" class="required form-control" required placeholder="Enter a brief description about your book"></textarea>
                    <button type="submit" class="btn btn-orange">Submit Now</button>

                </form>
            
            </div>
        </div>
    </div> -->

  
  <div class="dark-form">
    <form>

      <div class="row">
        <div class="col-6">
          <input type="text" placeholder="Name" required>
        </div>
        <div class="col-6">
          <input type="email" placeholder="Email" required>
        </div>
      </div>

      <input type="text" placeholder="Phone">

      <textarea placeholder="Message"></textarea>

      <div class="form-check">
        <input type="checkbox" id="agree" required>
        <label for="agree">
          I agree to receive texts from Global Wireless LLC’s about my inquiry.
          Reply STOP to opt-out or HELP for info. Message frequency varies.
          Message and data rates may apply.
          <a href="#">Compliant privacy policy</a>.
        </label>
      </div>

      <button type="submit" class="form-btn">
        Let’s Talk
      </button>

    </form>
  </div>
</div>

</div>