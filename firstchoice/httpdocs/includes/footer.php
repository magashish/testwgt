<!-- =====================================================
     SITE FOOTER
===================================================== -->
<footer class="site-footer" role="contentinfo">

  <!-- Footer main -->
  <div class="footer-main">
    <div class="container">
      <div class="row gy-5">

        <!-- Brand column -->
        <div class="col-lg-4">
          <a href="/" class="footer-logo d-inline-block" aria-label="<?= SITE_NAME ?> — Home">
            <img
              src="/assets/img/logo-white.png"
              alt="<?= SITE_NAME ?> logo"
              width="180"
              height="auto"
              onerror="this.style.display='none';this.nextElementSibling.style.display='inline';"
            >
            <span class="logo-text logo-text--light" style="display:none;"><?= SITE_NAME ?></span>
          </a>
          <p class="footer-tagline mt-3">
            Premium residential and commercial painting services. Quality you can see, service you can trust.
          </p>
          <!-- Social links -->
          <div class="footer-social mt-4" aria-label="Social media links">
            <a href="<?= SOCIAL_FACEBOOK ?>" class="social-link" aria-label="Facebook" target="_blank" rel="noopener">
              <i class="bi bi-facebook" aria-hidden="true"></i>
            </a>
            <a href="<?= SOCIAL_INSTAGRAM ?>" class="social-link" aria-label="Instagram" target="_blank" rel="noopener">
              <i class="bi bi-instagram" aria-hidden="true"></i>
            </a>
            <a href="<?= SOCIAL_GOOGLE ?>" class="social-link" aria-label="Google Business" target="_blank" rel="noopener">
              <i class="bi bi-google" aria-hidden="true"></i>
            </a>
            <a href="<?= SOCIAL_YELP ?>" class="social-link" aria-label="Yelp" target="_blank" rel="noopener">
              <i class="bi bi-yelp" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        <!-- Navigation -->
        <div class="col-6 col-lg-2 offset-lg-1">
          <h3 class="footer-heading">Navigation</h3>
          <ul class="footer-links" role="list">
            <li><a href="/">Home</a></li>
            <li><a href="/about.php">About Us</a></li>
            <li><a href="/services.php">Services</a></li>
            <li><a href="/locations.php">Locations</a></li>
            <li><a href="/contact.php">Contact</a></li>
          </ul>
        </div>

        <!-- Services -->
        <div class="col-6 col-lg-2">
          <h3 class="footer-heading">Services</h3>
          <ul class="footer-links" role="list">
            <?php foreach ($services as $svc): ?>
              <li><a href="/services.php#<?= e($svc['slug']) ?>"><?= e($svc['name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Contact -->
        <div class="col-lg-3">
          <h3 class="footer-heading">Get in Touch</h3>
          <ul class="footer-contact" role="list">
            <li>
              <i class="bi bi-telephone-fill" aria-hidden="true"></i>
              <a href="tel:<?= SITE_PHONE_RAW ?>"><?= SITE_PHONE ?></a>
            </li>
            <li>
              <i class="bi bi-envelope-fill" aria-hidden="true"></i>
              <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
            </li>
            <li>
              <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
              <span><?= SITE_ADDRESS ?></span>
            </li>
          </ul>
          <a href="/contact.php" class="btn btn-fcp-primary btn-sm mt-4">
            Request a Free Quote
          </a>
        </div>

      </div>
    </div>
  </div>

  <!-- Footer bottom bar -->
  <div class="footer-bar">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <p class="mb-0">
        &copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.
      </p>
      <p class="mb-0 footer-credit">
        Professional Painting Services
      </p>
    </div>
  </div>

</footer>

<!-- Back to top -->
<button class="back-to-top" id="backToTop" aria-label="Back to top">
  <i class="bi bi-arrow-up" aria-hidden="true"></i>
</button>

<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<!-- Site JS -->
<script src="/assets/js/main.js"></script>
</body>
</html>
